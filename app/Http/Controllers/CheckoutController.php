<?php

namespace App\Http\Controllers;

use App\Events\OrderCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Checkout controller for the customer portal.
 *
 * On store(): creates the order and broadcasts OrderCreated so the supplier
 * and admin portals are notified in realtime.
 */
class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|integer',
            'total'       => 'required|numeric|min:0',
            'items'       => 'sometimes|array',
        ]);

        $customerId = Auth::id();
        $supplierId = (int) $validated['supplier_id'];
        $total = (float) $validated['total'];

        $orderId = DB::table('orders')->insertGetId([
            'customer_id' => $customerId,
            'supplier_id' => $supplierId,
            'status'      => 'pending',
            'total_cost'  => $total,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        event(new OrderCreated($orderId, $supplierId, $customerId, [
            'total' => $total,
            'items' => $validated['items'] ?? [],
        ]));

        return response()->json([
            'order_id' => $orderId,
            'status'   => 'pending',
        ], 201);
    }
}