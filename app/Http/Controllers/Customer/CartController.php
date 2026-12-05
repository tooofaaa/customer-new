<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerMembership;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Services\DiscountService;
use App\Services\TaxService;

class CartController extends Controller
{
    const CART_SESSION_KEY = 'customer_cart';

    /**
     * Show cart contents with full discount pipeline breakdown.
     */
    public function index(Request $request)
    {
        $cart = $this->getCart();

        $customer = Customer::where('portal_user_id', $request->user()->id)->first();
        $membershipDiscountPct = $this->membershipDiscountPct($customer);
        $taxRate = TaxService::getRate();

        $items = array_values($cart['items'] ?? []);
        $subtotal = array_reduce($items, fn ($sum, $item) => $sum + ((float) $item['unit_price'] * (int) $item['quantity']), 0.0);

        $couponDiscountPct = 0.0;
        $couponCode = $cart['coupon_code'] ?? null;
        if ($couponCode) {
            $validation = DiscountService::validateCode($couponCode, $subtotal);
            if ($validation['valid']) {
                $couponDiscountPct = $validation['discount_pct'];
            } else {
                // Coupon no longer valid — drop it.
                $cart['coupon_code'] = null;
                $this->saveCart($cart);
            }
        }

        $pipeline = DiscountService::calculatePipeline(
            $subtotal,
            $membershipDiscountPct,
            $couponDiscountPct,
            $taxRate
        );

        // Min order warning.
        $minOrderSetting = DB::table('system_settings')->where('key', 'min_order_sar')->value('value');
        $minOrder = $minOrderSetting ? (float) $minOrderSetting : 50.0;
        $minOrderWarning = null;
        if ($items && $pipeline['grand_total'] < $minOrder) {
            $minOrderWarning = 'Minimum order value is ' . $minOrder . ' SAR. Add ' .
                number_format($minOrder - $pipeline['grand_total'], 2) . ' SAR more to checkout.';
        }

        $cartData = [
            'items' => array_map(fn ($item) => array_merge($item, [
                'line_total' => (float) $item['unit_price'] * (int) $item['quantity'],
            ]), $items),
            'supplier_groups' => $this->groupBySupplier($items),
            'subtotal' => $subtotal,
            'items_subtotal' => $subtotal,
            'membership_discount' => $pipeline['membership_discount_amount'],
            'membership_discount_pct' => $membershipDiscountPct,
            'coupon_discount' => $pipeline['coupon_discount_amount'],
            'coupon_discount_pct' => $couponDiscountPct,
            'coupon_code' => $couponCode,
            'vat_amount' => $pipeline['tax_amount'],
            'vat_rate' => $taxRate,
            'total' => $pipeline['grand_total'],
            'min_order_warning' => $minOrderWarning,
            'min_order_sar' => $minOrder,
        ];

        return Inertia::render('Cart/Index', [
            'cart' => $cartData,
        ]);
    }

    /**
     * Add an item to the session cart.
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'variant_id' => 'sometimes|integer|exists:product_variants,id',
            'quantity' => 'sometimes|integer|min:1|max:100',
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        $product = Product::where('id', $validated['product_id'])
            ->where('status', 'active')
            ->whereNull('deleted_at')
            ->whereHas('supplier', function ($q) {
                $q->where('onboarding_status', 'approved')->whereNull('deleted_at');
            })
            ->with('supplier')
            ->firstOrFail();

        if ((int) $product->stock_qty < $quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock for '.$product->name_en.'.',
            ], 422);
        }

        $variantId = $validated['variant_id'] ?? 0;
        $priceAdjustment = 0.0;
        if ($variantId) {
            $variant = $product->variants->firstWhere('id', $variantId);
            if ($variant) {
                $priceAdjustment = (float) $variant->price_adjustment;
            }
        }

        $unitPrice = (float) $product->price + $priceAdjustment;
        $itemKey = (string) $product->id.':'.$variantId;

        $cart = $this->getCart();

        if (isset($cart['items'][$itemKey])) {
            $cart['items'][$itemKey]['quantity'] = (int) $cart['items'][$itemKey]['quantity'] + $quantity;
            // Re-check stock after increment.
            if ((int) $product->stock_qty < (int) $cart['items'][$itemKey]['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot add more — insufficient stock.',
                ], 422);
            }
        } else {
            $cart['items'][$itemKey] = [
                'id' => $itemKey,
                'product_id' => (int) $product->id,
                'variant_id' => (int) $variantId,
                'name' => $product->name_en,
                'sku' => $product->sku,
                'supplier_id' => (int) $product->supplier_id,
                'supplier_name' => $product->supplier->supplier_name,
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'image_url' => null,
            ];
        }

        $this->saveCart($cart);

        return response()->json([
            'success' => true,
            'message' => 'Added to cart.',
            'cart_count' => $this->itemCount($cart),
        ]);
    }

    /**
     * Update an item's quantity.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0|max:100',
        ]);

        $cart = $this->getCart();

        if (! isset($cart['items'][$id])) {
            return response()->json(['success' => false, 'message' => 'Item not in cart.'], 404);
        }

        $quantity = (int) $validated['quantity'];

        if ($quantity <= 0) {
            unset($cart['items'][$id]);
        } else {
            $product = Product::where('id', $cart['items'][$id]['product_id'])->first();
            if ($product && (int) $product->stock_qty < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock.',
                ], 422);
            }
            $cart['items'][$id]['quantity'] = $quantity;
        }

        $this->saveCart($cart);

        return response()->json([
            'success' => true,
            'cart_count' => $this->itemCount($cart),
        ]);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove($id)
    {
        $cart = $this->getCart();
        unset($cart['items'][$id]);
        $this->saveCart($cart);

        return response()->json(['success' => true]);
    }

    /**
     * Server-side cart validation: stock, min order per supplier, discount
     * pipeline, coupon re-validation.
     */
    public function validate(Request $request)
    {
        $cart = $this->getCart();
        $items = array_values($cart['items'] ?? []);

        if (empty($items)) {
            return response()->json([
                'valid' => false,
                'message' => 'Cart is empty.',
            ], 422);
        }

        $customer = Customer::where('portal_user_id', $request->user()->id)->first();
        $membershipDiscountPct = $this->membershipDiscountPct($customer);
        $taxRate = TaxService::getRate();

        $subtotal = 0.0;
        $supplierTotals = [];

        foreach ($items as $item) {
            $product = Product::where('id', $item['product_id'])
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->first();

            if (! $product) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Product not found or inactive: '.$item['name'],
                ], 422);
            }

            if ((int) $product->stock_qty < (int) $item['quantity']) {
                return response()->json([
                    'valid' => false,
                    'message' => 'Insufficient stock for '.$item['name'].'.',
                ], 422);
            }

            $lineTotal = (float) $item['unit_price'] * (int) $item['quantity'];
            $subtotal += $lineTotal;

            $sid = (int) $item['supplier_id'];
            $supplierTotals[$sid] = ($supplierTotals[$sid] ?? 0) + $lineTotal;
        }

        // Min order per supplier (each supplier order must meet min_order_sar).
        $minOrderSetting = DB::table('system_settings')->where('key', 'min_order_sar')->value('value');
        $minOrder = $minOrderSetting ? (float) $minOrderSetting : 50.0;

        foreach ($supplierTotals as $sid => $total) {
            if ($total < $minOrder) {
                $supplier = Supplier::where('id', $sid)->value('supplier_name');
                return response()->json([
                    'valid' => false,
                    'message' => 'Minimum order of '.$minOrder.' SAR required per supplier ('.$supplier.').',
                ], 422);
            }
        }

        // Re-validate coupon.
        $couponDiscountPct = 0.0;
        $couponCode = $cart['coupon_code'] ?? null;
        $couponValid = false;
        if ($couponCode) {
            $validation = DiscountService::validateCode($couponCode, $subtotal);
            $couponValid = $validation['valid'];
            if ($couponValid) {
                $couponDiscountPct = $validation['discount_pct'];
            } else {
                return response()->json([
                    'valid' => false,
                    'message' => $validation['message'],
                ], 422);
            }
        }

        $pipeline = DiscountService::calculatePipeline(
            $subtotal,
            $membershipDiscountPct,
            $couponDiscountPct,
            $taxRate
        );

        return response()->json([
            'valid' => true,
            'coupon_valid' => $couponValid,
            'pipeline' => $pipeline,
            'subtotal' => $subtotal,
            'supplier_totals' => $supplierTotals,
            'message' => 'Cart validated.',
        ]);
    }

    /**
     * Get the cart from session.
     */
    protected function getCart(): array
    {
        return session(self::CART_SESSION_KEY, ['items' => [], 'coupon_code' => null]);
    }

    /**
     * Save the cart to session.
     */
    protected function saveCart(array $cart): void
    {
        session([self::CART_SESSION_KEY => $cart]);
    }

    /**
     * Membership discount percentage for the customer.
     */
    protected function membershipDiscountPct(?Customer $customer): float
    {
        if (! $customer) {
            return 0.0;
        }

        $membership = CustomerMembership::where('customer_id', $customer->id)->first();
        if (! $membership) {
            return 0.0;
        }

        return (float) ($membership->level->discount_percentage ?? 0);
    }

    /**
     * Group cart items by supplier.
     */
    protected function groupBySupplier(array $items): array
    {
        $groups = [];
        foreach ($items as $item) {
            $sid = (int) $item['supplier_id'];
            if (! isset($groups[$sid])) {
                $groups[$sid] = [
                    'supplier_id' => $sid,
                    'supplier_name' => $item['supplier_name'],
                    'items' => [],
                    'subtotal' => 0.0,
                ];
            }
            $groups[$sid]['items'][] = $item;
            $groups[$sid]['subtotal'] += (float) $item['unit_price'] * (int) $item['quantity'];
        }

        return array_values($groups);
    }

    /**
     * Total number of line items in cart.
     */
    protected function itemCount(array $cart): int
    {
        return array_reduce(array_values($cart['items'] ?? []), fn ($sum, $i) => $sum + (int) $i['quantity'], 0);
    }
}
