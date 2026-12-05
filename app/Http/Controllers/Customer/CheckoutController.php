<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AffiliateLink;
use App\Models\AffiliateConversion;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\Order;
use App\Services\AffiliateService;
use App\Services\DiscountService;
use App\Services\OrderService;
use App\Services\TaxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class CheckoutController extends Controller
{
    /**
     * Show the checkout review page with the full discount pipeline.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        if ($customer->onboarding_status !== 'approved') {
            return redirect()->route('onboarding.index')
                ->with('warning', 'Complete onboarding before checking out.');
        }

        $cart = session('customer_cart', ['items' => [], 'coupon_code' => null]);
        $items = array_values($cart['items'] ?? []);

        if (empty($items)) {
            return redirect()->route('cart.index')->with('warning', 'Your cart is empty.');
        }

        // Single-supplier check (orders.supplier_id is a single column).
        $supplierIds = array_unique(array_column($items, 'supplier_id'));
        if (count($supplierIds) > 1) {
            return redirect()->route('cart.index')
                ->with('warning', 'Items from multiple suppliers cannot be checked out in one order.');
        }

        $subtotal = array_reduce($items, fn ($sum, $i) => $sum + ((float) $i['unit_price'] * (int) $i['quantity']), 0.0);

        $membershipDiscountPct = $this->membershipDiscountPct($customer);
        $taxRate = TaxService::getRate();

        $couponDiscountPct = 0.0;
        $couponCode = $cart['coupon_code'] ?? null;
        if ($couponCode) {
            $validation = DiscountService::validateCode($couponCode, $subtotal);
            if ($validation['valid']) {
                $couponDiscountPct = $validation['discount_pct'];
            } else {
                $cart['coupon_code'] = null;
                session(['customer_cart' => $cart]);
            }
        }

        $pipeline = DiscountService::calculatePipeline(
            $subtotal,
            $membershipDiscountPct,
            $couponDiscountPct,
            $taxRate
        );

        return Inertia::render('Checkout/Index', [
            'cart' => [
                'items' => array_map(fn ($item) => array_merge($item, [
                    'line_total' => (float) $item['unit_price'] * (int) $item['quantity'],
                ]), $items),
                'subtotal' => $subtotal,
                'membership_discount' => $pipeline['membership_discount_amount'],
                'coupon_discount' => $pipeline['coupon_discount_amount'],
                'coupon_code' => $couponCode,
                'tax_amount' => $pipeline['tax_amount'],
                'tax_rate' => $taxRate,
                'total' => $pipeline['grand_total'],
            ],
            'customer' => $customer,
        ]);
    }

    /**
     * Atomically create the order.
     *
     * Steps:
     *   1. Verify onboarding_status == 'approved'
     *   2. Validate cart (stock + min order per supplier)
     *   3. Re-run DiscountService::calculatePipeline() server-side (authoritative)
     *   4. Re-validate coupon — uses_count incremented ONLY on success
     *   5. VAT 15% from TaxService::getRate() applied to total_cost (tax-inclusive)
     *   6. OrderService::createOrder() — single DB transaction: PO code +
     *      order items + wallet debit
     *   7. Fire OrderCreated event
     *   8. Record affiliate attribution if affiliate_slug provided
     *   9. Clear cart session
     *  10. Redirect to checkout/success
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'affiliate_slug' => 'sometimes|string|max:255',
            'shipping_address' => 'sometimes|string|max:1000',
            'shipping_city' => 'sometimes|string|max:255',
            'shipping_method' => 'sometimes|string|max:255',
            'notes' => 'sometimes|string|max:1000',
            'expected_delivery_date' => 'sometimes|date',
        ]);

        $user = $request->user();
        $customer = Customer::where('portal_user_id', $user->id)->firstOrFail();

        // 1. Onboarding must be approved.
        if ($customer->onboarding_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Onboarding must be approved before placing an order.',
            ], 403);
        }

        $cart = session('customer_cart', ['items' => [], 'coupon_code' => null]);
        $items = array_values($cart['items'] ?? []);

        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.',
            ], 422);
        }

        // 2. Validate cart: stock + single supplier + min order.
        $supplierIds = array_unique(array_column($items, 'supplier_id'));
        if (count($supplierIds) > 1) {
            return response()->json([
                'success' => false,
                'message' => 'Multi-supplier carts must be checked out separately.',
            ], 422);
        }
        $supplierId = (int) $supplierIds[0];

        $subtotal = 0.0;
        $orderItems = [];

        foreach ($items as $item) {
            $product = \App\Models\Product::where('id', $item['product_id'])
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->first();

            if (! $product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product unavailable: '.$item['name'],
                ], 422);
            }

            if ((int) $product->stock_qty < (int) $item['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock for '.$item['name'].'.',
                ], 422);
            }

            $lineTotal = (float) $item['unit_price'] * (int) $item['quantity'];
            $subtotal += $lineTotal;

            $orderItems[] = [
                'product_id' => (int) $product->id,
                'variant_id' => (int) ($item['variant_id'] ?? 0),
                'quantity' => (int) $item['quantity'],
                'cost_per_item' => (float) $item['unit_price'],
                'product_name' => $item['name'],
                'product_sku' => $item['sku'],
            ];
        }

        // Min order per supplier.
        $minOrderSetting = DB::table('system_settings')->where('key', 'min_order_sar')->value('value');
        $minOrder = $minOrderSetting ? (float) $minOrderSetting : 50.0;
        if ($subtotal < $minOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum order value is '.$minOrder.' SAR.',
            ], 422);
        }

        // 3. Authoritative server-side pipeline.
        $membershipDiscountPct = $this->membershipDiscountPct($customer);
        $taxRate = TaxService::getRate();

        // 4. Re-validate coupon.
        $couponDiscountPct = 0.0;
        $couponDiscountAmt = 0.0;
        $couponCode = $cart['coupon_code'] ?? null;
        $couponCodeId = null;
        if ($couponCode) {
            $validation = DiscountService::validateCode($couponCode, $subtotal);
            if (! $validation['valid']) {
                return response()->json([
                    'success' => false,
                    'message' => $validation['message'],
                ], 422);
            }
            $couponDiscountPct = $validation['discount_pct'];
            $couponDiscountAmt = $validation['discount_amount'] ?? 0.0;
            $couponCodeId = $validation['id'] ?? null;
        }

        $pipeline = DiscountService::calculatePipeline(
            $subtotal,
            $membershipDiscountPct,
            $couponDiscountPct,
            $taxRate
        );

        $membershipDiscountAmt = $pipeline['membership_discount_amount'];
        $taxAmount = $pipeline['tax_amount'];
        $totalCost = $pipeline['grand_total']; // tax-inclusive

        // Membership tier for the order record.
        $membershipTier = null;
        $membership = \App\Models\CustomerMembership::where('customer_id', $customer->id)->first();
        if ($membership && $membership->level) {
            $membershipTier = $membership->level->name;
        }

        // 6. Atomic order creation (PO code + items + wallet debit in one transaction).
        try {
            $orderId = OrderService::createOrder([
                'customer_id' => $customer->id,
                'user_id' => $user->id,
                'supplier_id' => $supplierId,
                'items' => $orderItems,
                'subtotal' => $subtotal,
                'membership_discount_pct' => $membershipDiscountPct,
                'membership_discount_amt' => $membershipDiscountAmt,
                'coupon_discount_pct' => $couponDiscountPct,
                'coupon_discount_amt' => $couponDiscountAmt,
                'coupon_code' => $couponCode,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total_cost' => $totalCost,
                'status' => 'Pending',
                'membership_tier' => $membershipTier,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'shipping_city' => $validated['shipping_city'] ?? null,
                'shipping_method' => $validated['shipping_method'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
                'affiliate_link_id' => null, // set below if affiliate
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }

        // 7. Fire OrderCreated event (for realtime broadcast).
        $order = Order::find($orderId);
        event(new \App\Events\OrderCreated(
            orderId: $orderId,
            supplierId: $supplierId,
            customerId: $customer->id,
            data: [
                'po_code' => $order->po_code,
                'total_cost' => (float) $order->total_cost,
                'status' => $order->status,
            ],
        ));

        // 8. Record affiliate attribution if affiliate_slug provided.
        AffiliateService::recordOrderAffiliation($orderId, $validated['affiliate_slug'] ?? null);

        Log::info('Checkout completed', [
            'order_id' => $orderId,
            'customer_id' => $customer->id,
            'total_cost' => $totalCost,
        ]);

        // 9. Clear cart session.
        session()->forget('customer_cart');

        // 10. Return success → frontend redirects to checkout/success.
        return response()->json([
            'success' => true,
            'order_id' => $orderId,
            'po_code' => $order->po_code,
            'total_cost' => $totalCost,
            'redirect' => route('checkout.success', ['order' => $orderId]),
        ]);
    }

    /**
     * Checkout success page.
     */
    public function success(Request $request)
    {
        $orderId = $request->query('order');
        $order = null;

        if ($orderId) {
            $order = Order::where('id', $orderId)->first();
        }

        return Inertia::render('Checkout/Success', [
            'order' => $order ? [
                'id' => $order->id,
                'po_code' => $order->po_code,
                'status' => $order->status,
                'total_cost' => (float) $order->total_cost,
                'created_at' => $order->created_at,
            ] : null,
        ]);
    }

    /**
     * Membership discount percentage for the customer.
     */
    protected function membershipDiscountPct(Customer $customer): float
    {
        $membership = CustomerMembership::where('customer_id', $customer->id)->first();
        if (! $membership || ! $membership->level) {
            return 0.0;
        }

        return (float) $membership->level->discount_percentage;
    }
}
