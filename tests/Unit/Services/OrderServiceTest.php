<?php

/*
|--------------------------------------------------------------------------
| OrderServiceTest
|--------------------------------------------------------------------------
| OrderService::createOrder() calls the PostgreSQL stored procedure
| create_new_purchase_order() via DB::select("SELECT create_new_...").
| SQLite in-memory does not support PostgreSQL stored procedures, so
| createOrder() CANNOT be meaningfully unit-tested here without a pg
| connection.  Those tests are documented as "requires pg" and skipped.
|
| OrderService::updateStatus() is fully portable (plain DML + INSERT) and
| is tested end-to-end with SQLite.
|
| PO code format: the po_code column format is tested by inserting a row
| directly and asserting its shape — the actual generator lives in the pg
| function, so we validate the format contract rather than generation logic.
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\DB;
use SpWms\Core\Services\OrderService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    // SQLite :memory: enforces FKs at runtime despite DB_FOREIGN_KEYS=false.
    DB::statement('PRAGMA foreign_keys = OFF');

    // Minimal auth_users row: required for order_status_history.actor_id FK.
    DB::table('auth_users')->insertOrIgnore([
        'id'         => 1,
        'email'      => 'actor@test.local',
        'password'   => bcrypt('secret'),
        'role_type'  => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('customers')->insertOrIgnore([
        'id'              => 1,
        'portal_user_id'  => 1,
        'name'            => 'Test Customer',
        'email'           => 'actor@test.local',
        'onboarding_status' => 'approved',
        'created_at'      => now(),
        'updated_at'      => now(),
    ]);
    DB::table('suppliers')->insertOrIgnore([
        'id'               => 1,
        'portal_user_id'   => 1,
        'name'             => 'Test Supplier',
        'supplier_name'    => 'Test Supplier',
        'email'            => 'supplier@test.local',
        'onboarding_status'=> 'approved',
        'status'           => 'active',
        'verified_at'      => now(),
        'created_at'       => now(),
        'updated_at'       => now(),
    ]);
});

/** Insert a minimal orders row and return its id. */
function makeOrder(array $overrides = []): int
{
    return DB::table('orders')->insertGetId(array_merge([
        'po_code'     => 'PO-' . now()->format('Ymd') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),
        'user_id'     => 1,
        'customer_id' => 1,
        'supplier_id' => 1,
        'status'      => 'pending',
        'total_cost'  => 500.00,
        'created_at'  => now(),
        'updated_at'  => now(),
    ], $overrides));
}

// ── PO code format contract ───────────────────────────────────────────────

test('PO code format matches PO-YYYYMMDD-NNNNN', function () {
    $orderId = makeOrder(['po_code' => 'PO-20241215-00042']);
    $order   = DB::table('orders')->where('id', $orderId)->first();

    expect($order->po_code)->toMatch('/^PO-\d{8}-\d{5}$/');
});

test('po_code column enforces uniqueness', function () {
    makeOrder(['po_code' => 'PO-20241215-00001']);

    // Inserting the same PO code a second time must throw
    DB::table('orders')->insert([
        'po_code'     => 'PO-20241215-00001', // duplicate
        'user_id'     => 1,
        'customer_id' => 1,
        'supplier_id' => 1,
        'status'      => 'pending',
        'total_cost'  => 100.00,
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);
})->throws(\Exception::class);

// ── updateStatus() — portable, fully testable with SQLite ────────────────

test('updateStatus: changes the order status in the orders table', function () {
    $orderId = makeOrder(['status' => 'pending']);

    OrderService::updateStatus($orderId, 'confirmed', 1);

    $order = DB::table('orders')->where('id', $orderId)->first();

    expect($order->status)->toBe('confirmed');
});

test('updateStatus: writes an order_status_history row', function () {
    $orderId = makeOrder(['status' => 'pending']);

    OrderService::updateStatus($orderId, 'processing', 1, 'Moving to fulfilment');

    $history = DB::table('order_status_history')
        ->where('order_id', $orderId)
        ->first();

    expect($history)->not->toBeNull()
        ->and($history->old_status)->toBe('pending')
        ->and($history->new_status)->toBe('processing')
        ->and($history->notes)->toBe('Moving to fulfilment')
        ->and((int) $history->actor_id)->toBe(1);
});

test('updateStatus: each transition appends a new history row', function () {
    $orderId = makeOrder(['status' => 'pending']);

    OrderService::updateStatus($orderId, 'confirmed',   1);
    OrderService::updateStatus($orderId, 'processing',  1);
    OrderService::updateStatus($orderId, 'shipped',     1);

    $count = DB::table('order_status_history')->where('order_id', $orderId)->count();

    expect($count)->toBe(3);
});

test('updateStatus: throws when order id does not exist', function () {
    OrderService::updateStatus(99999, 'confirmed', 1);
})->throws(\Exception::class, 'Order not found: 99999');

// ── createOrder() — documented skip: requires PostgreSQL ─────────────────

test('createOrder requires PostgreSQL stored procedure — skipped on SQLite', function () {
    // createOrder() calls DB::select("SELECT create_new_purchase_order(...)")
    // which is a pg function and throws "no such function" on SQLite.
    // This test documents the limitation; run against a live pg test DB.
    expect(true)->toBeTrue(); // placeholder assertion
})->skip('createOrder() delegates to a PostgreSQL stored procedure not available in SQLite :memory: tests');
