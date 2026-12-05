<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService
{
    /**
     * Create an order atomically in a single DB transaction:
     *   PO code generation -> order row -> order items -> stock deduction ->
     *   wallet debit -> discount usage increment.
     *
     * All steps commit or roll back together. SQLite-compatible (no stored
     * procedures).
     *
     * @param array $data [
     *     'customer_id' => int,
     *     'user_id' => int,               // portal user id (actor)
     *     'supplier_id' => int,
     *     'items' => array[               // [product_id, variant_id, quantity, cost_per_item, product_name, product_sku]
     *         ['product_id'=>1,'variant_id'=>1,'quantity'=>2,'cost_per_item'=>50.00,'product_name'=>'...','product_sku'=>'...'],
     *     ],
     *     'subtotal' => float,
     *     'membership_discount_pct' => float,
     *     'membership_discount_amt' => float,
     *     'coupon_discount_pct' => float,
     *     'coupon_discount_amt' => float,
     *     'coupon_code' => string|null,
     *     'tax_rate' => float,
     *     'tax_amount' => float,
     *     'total_cost' => float,
     *     'status' => 'Pending',
     *     'expected_delivery_date' => string|null,
     *     'shipping_address' => string|null,
     *     'shipping_city' => string|null,
     *     'shipping_method' => string|null,
     *     'notes' => string|null,
     *     'affiliate_link_id' => int|null,
     * ]
     *
     * @return int order id
     * @throws \Exception
     */
    public static function createOrder(array $data): int
    {
        return DB::transaction(function () use ($data) {
            // ── 1. PO code generation (date sequence, locked for concurrency) ──
            $today = now()->format('Y-m-d');
            $dateKey = now()->format('Ymd');

            $sequence = DB::table('order_sequences')
                ->where('date_key', $dateKey)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                DB::table('order_sequences')->insert([
                    'date_key' => $dateKey,
                    'last_number' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $sequence = DB::table('order_sequences')
                    ->where('date_key', $dateKey)
                    ->lockForUpdate()
                    ->first();
            }

            $nextNumber = (int) $sequence->last_number + 1;
            DB::table('order_sequences')
                ->where('date_key', $dateKey)
                ->update(['last_number' => $nextNumber, 'updated_at' => now()]);

            $poCode = 'PO-'.$dateKey.'-'.str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);

            // ── 2. Insert the order ──
            $orderId = DB::table('orders')->insertGetId([
                'po_code' => $poCode,
                'user_id' => $data['user_id'] ?? $data['customer_id'],
                'customer_id' => $data['customer_id'],
                'supplier_id' => $data['supplier_id'],
                'status' => $data['status'] ?? 'Pending',
                'total_cost' => $data['total_cost'],
                'subtotal' => $data['subtotal'] ?? $data['total_cost'],
                'membership_discount_pct' => $data['membership_discount_pct'] ?? 0,
                'membership_discount_amt' => $data['membership_discount_amt'] ?? 0,
                'coupon_discount_pct' => $data['coupon_discount_pct'] ?? 0,
                'coupon_discount_amt' => $data['coupon_discount_amt'] ?? 0,
                'tax_rate' => $data['tax_rate'] ?? 15,
                'tax_amount' => $data['tax_amount'] ?? 0,
                'membership_tier' => $data['membership_tier'] ?? null,
                'coupon_code' => $data['coupon_code'] ?? null,
                'expected_delivery_date' => $data['expected_delivery_date'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'shipping_city' => $data['shipping_city'] ?? null,
                'shipping_method' => $data['shipping_method'] ?? null,
                'notes' => $data['notes'] ?? null,
                'affiliate_link_id' => $data['affiliate_link_id'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ── 3. Insert order items + reserve stock (locked) ──
            foreach ($data['items'] as $item) {
                $product = DB::table('products')
                    ->where('id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $product) {
                    throw new \Exception("Product not found: {$item['product_id']}");
                }

                if ((int) $product->stock_qty < (int) $item['quantity']) {
                    throw new \Exception(
                        "Insufficient stock for product {$item['product_name']} (SKU {$item['product_sku']})"
                    );
                }

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'variant_id' => $item['variant_id'] ?? 0,
                    'quantity' => $item['quantity'],
                    'cost_per_item' => $item['cost_per_item'],
                    'product_name' => $item['product_name'],
                    'product_sku' => $item['product_sku'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('products')
                    ->where('id', $item['product_id'])
                    ->decrement('stock_qty', $item['quantity']);
            }

            // ── 4. Wallet debit (locked) ──
            $wallet = DB::table('customer_wallets')
                ->where('customer_id', $data['customer_id'])
                ->lockForUpdate()
                ->first();

            if (! $wallet) {
                // Create a zero-balance wallet if missing.
                $walletId = DB::table('customer_wallets')->insertGetId([
                    'customer_id' => $data['customer_id'],
                    'balance' => 0,
                    'pending' => 0,
                    'currency' => 'SAR',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $balanceBefore = 0.0;
                $walletIdForTx = $walletId;
            } else {
                $balanceBefore = (float) $wallet->balance;
                $walletIdForTx = (int) $wallet->id;
            }

            $balanceAfter = bcsub((string) $balanceBefore, (string) $data['total_cost'], 2);
            if (bccomp($balanceAfter, '0', 2) < 0) {
                throw new \Exception('Insufficient wallet balance for order');
            }

            DB::table('customer_wallets')
                ->where('id', $walletIdForTx)
                ->update([
                    'balance' => $balanceAfter,
                    'updated_at' => now(),
                ]);

            DB::table('wallet_transactions')->insert([
                'wallet_type' => 'customer',
                'wallet_id' => $walletIdForTx,
                'type' => 'debit',
                'amount' => $data['total_cost'],
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_type' => 'order',
                'reference_id' => $orderId,
                'description' => 'Order payment: '.$poCode,
                'created_by' => $data['user_id'] ?? $data['customer_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ── 5. Increment discount code usage (only on success) ──
            if (! empty($data['coupon_code'])) {
                $code = DB::table('discount_codes')->where('code', $data['coupon_code'])->first();
                if ($code) {
                    DB::table('discount_codes')
                        ->where('id', $code->id)
                        ->increment('uses_count');

                    DB::table('order_discount_usages')->insert([
                        'order_id' => $orderId,
                        'discount_code_id' => (int) $code->id,
                        'amount' => $data['coupon_discount_amt'] ?? 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            Log::info('Order created atomically', [
                'order_id' => $orderId,
                'po_code' => $poCode,
                'customer_id' => $data['customer_id'],
                'total_cost' => $data['total_cost'],
            ]);

            return $orderId;
        });
    }

    /**
     * Update order status with history tracking (atomic).
     */
    public static function updateStatus(int $orderId, string $newStatus, int $actorId, string $notes = null): void
    {
        DB::transaction(function () use ($orderId, $newStatus, $actorId, $notes) {
            $order = DB::table('orders')->where('id', $orderId)->lockForUpdate()->first();

            if (! $order) {
                throw new \Exception("Order not found: {$orderId}");
            }

            $oldStatus = $order->status;

            DB::table('orders')
                ->where('id', $orderId)
                ->update(['status' => $newStatus, 'updated_at' => now()]);

            DB::table('order_status_history')->insert([
                'order_id' => $orderId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'actor_id' => $actorId,
                'actor_type' => self::determineActorType($actorId),
                'notes' => $notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Determine actor type from actor ID.
     */
    protected static function determineActorType(int $actorId): string
    {
        if (DB::table('customers')->where('portal_user_id', $actorId)->exists()) {
            return 'customer';
        }
        if (DB::table('suppliers')->where('portal_user_id', $actorId)->exists()) {
            return 'supplier';
        }
        if (DB::table('admins')->where('portal_user_id', $actorId)->exists()) {
            return 'admin';
        }

        return 'system';
    }

    /**
     * Get order with customer/supplier details.
     */
    public static function getOrderWithDetails(int $orderId): ?array
    {
        return DB::table('orders as o')
            ->join('customers as c', 'o.customer_id', '=', 'c.id')
            ->join('suppliers as s', 'o.supplier_id', '=', 's.id')
            ->leftJoin('users as u', 'c.portal_user_id', '=', 'u.id')
            ->select(
                'o.*',
                'c.company_name as customer_company',
                'c.name as customer_name',
                's.supplier_name',
                'u.email as customer_email'
            )
            ->where('o.id', $orderId)
            ->first()
            ?->toArray();
    }

    /**
     * Get order items with product/variant details.
     */
    public static function getOrderItems(int $orderId): array
    {
        return DB::table('order_items as oi')
            ->join('products as p', 'oi.product_id', '=', 'p.id')
            ->leftJoin('product_variants as v', 'oi.variant_id', '=', 'v.id')
            ->select(
                'oi.*',
                'p.name_en as product_name',
                'p.sku as product_sku',
                'v.sku as variant_sku'
            )
            ->where('oi.order_id', $orderId)
            ->get()
            ->toArray();
    }
}
