<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Events\OrderStatusChanged;
use App\Services\MembershipService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Paginated order list for the authenticated customer.
     */
    public function index(Request $request)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $orders = Order::forCustomer($customer->id)
            ->with('supplier')
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn ($o) => [
                'id' => $o->id,
                'po_code' => $o->po_code,
                'supplier_name' => $o->supplier->supplier_name ?? null,
                'status' => $o->status,
                'total_cost' => (float) $o->total_cost,
                'created_at' => $o->created_at,
                'expected_delivery_date' => $o->expected_delivery_date,
            ]);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
        ]);
    }

    /**
     * Order detail (customer perspective).
     */
    public function show(Request $request, $id)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $order = Order::where('id', $id)
            ->where('customer_id', $customer->id)
            ->whereNull('deleted_at')
            ->with('supplier', 'items', 'statusHistory')
            ->firstOrFail();

        return Inertia::render('Orders/Show', [
            'order' => [
                'id' => $order->id,
                'po_code' => $order->po_code,
                'supplier_name' => $order->supplier->supplier_name ?? null,
                'status' => $order->status,
                'total_cost' => (float) $order->total_cost,
                'subtotal' => (float) $order->subtotal,
                'tax_amount' => (float) $order->tax_amount,
                'membership_discount_amt' => (float) $order->membership_discount_amt,
                'coupon_discount_amt' => (float) $order->coupon_discount_amt,
                'coupon_code' => $order->coupon_code,
                'membership_tier' => $order->membership_tier,
                'shipping_address' => $order->shipping_address,
                'shipping_city' => $order->shipping_city,
                'shipping_method' => $order->shipping_method,
                'expected_delivery_date' => $order->expected_delivery_date,
                'notes' => $order->notes,
                'created_at' => $order->created_at,
                'items' => $order->items->map(fn ($i) => [
                    'id' => $i->id,
                    'product_name' => $i->product_name,
                    'product_sku' => $i->product_sku,
                    'quantity' => (int) $i->quantity,
                    'cost_per_item' => (float) $i->cost_per_item,
                    'line_total' => (float) $i->cost_per_item * (int) $i->quantity,
                ]),
                'status_history' => $order->statusHistory->map(fn ($h) => [
                    'old_status' => $h->old_status,
                    'new_status' => $h->new_status,
                    'actor_type' => $h->actor_type,
                    'notes' => $h->notes,
                    'created_at' => $h->created_at,
                ]),
            ],
        ]);
    }

    /**
     * Cancel an order if Pending and within the cancel window.
     */
    public function cancel(Request $request, $id)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $order = Order::where('id', $id)
            ->where('customer_id', $customer->id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        if (! $order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        if ($order->status !== 'Pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only Pending orders can be cancelled.',
            ], 422);
        }

        // Cancel window from system_settings (default 30 minutes).
        $windowMinutes = (int) (DB::table('system_settings')
            ->where('key', 'order_cancel_window_minutes')
            ->value('value') ?? 30);

        $cancelDeadline = $order->created_at->copy()->addMinutes($windowMinutes);

        if (now() > $cancelDeadline) {
            return response()->json([
                'success' => false,
                'message' => 'Cancel window expired ('.$windowMinutes.' minutes after order creation).',
            ], 422);
        }

        OrderService::updateStatus((int) $order->id, 'Cancelled', $request->user()->id, 'Cancelled by customer');

        return response()->json([
            'success' => true,
            'message' => 'Order cancelled.',
        ]);
    }

    /**
     * Confirm delivery: Shipped -> Delivered, then recalc membership tier.
     */
    public function confirmDelivery(Request $request, $id)
    {
        $customer = Customer::where('portal_user_id', $request->user()->id)->firstOrFail();

        $order = Order::where('id', $id)
            ->where('customer_id', $customer->id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        if (! $order) {
            return response()->json(['success' => false, 'message' => 'Order not found.'], 404);
        }

        if ($order->status !== 'Shipped') {
            return response()->json([
                'success' => false,
                'message' => 'Only Shipped orders can be confirmed as delivered.',
            ], 422);
        }

        $oldStatus = $order->status;

        OrderService::updateStatus((int) $order->id, 'Delivered', $request->user()->id, 'Customer confirmed delivery');

        // Fire status-changed event for realtime broadcast.
        event(new OrderStatusChanged(
            orderId: (int) $order->id,
            customerId: $customer->id,
            supplierId: (int) $order->supplier_id,
            oldStatus: $oldStatus,
            newStatus: 'Delivered',
        ));

        // Recalculate customer membership tier based on lifetime spend.
        MembershipService::updateCustomerTier($customer->id);

        return response()->json([
            'success' => true,
            'message' => 'Delivery confirmed.',
        ]);
    }
}
