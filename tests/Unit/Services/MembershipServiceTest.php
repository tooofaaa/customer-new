<?php

/*
|--------------------------------------------------------------------------
| MembershipServiceTest
|--------------------------------------------------------------------------
| deriveTier()          — pure function, no DB needed.
| getLifetimeSpendSar() — reads from orders table, needs DB.
|
| NOTE: MembershipService.php had a parse error (extra `}` on line 84 that
| closed the class early, leaving forceTier() outside the class body).
| The error has been fixed before writing these tests.  The fix note is
| preserved here as a regression anchor.
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\DB;
use SpWms\Core\Services\MembershipService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

// ════════════════════════════════════════════════════════════════════════════
// PART A — deriveTier() is pure: no DB, no TestCase
// ════════════════════════════════════════════════════════════════════════════

test('deriveTier: spend = 0 → Bronze (level 1 / 0% discount)', function () {
    $tier = MembershipService::deriveTier(0.0);

    expect($tier['name'])->toBe('Bronze')
        ->and($tier['discount'])->toBe(0)
        ->and($tier['threshold'])->toBe(0);
});

test('deriveTier: spend = 9999 → Bronze (just below Silver threshold)', function () {
    $tier = MembershipService::deriveTier(9999.99);

    expect($tier['name'])->toBe('Bronze');
});

test('deriveTier: spend = 10000 → Silver (threshold exactly met)', function () {
    $tier = MembershipService::deriveTier(10000.0);

    expect($tier['name'])->toBe('Silver')
        ->and($tier['discount'])->toBe(5);
});

test('deriveTier: spend = 50000 → Gold', function () {
    $tier = MembershipService::deriveTier(50000.0);

    expect($tier['name'])->toBe('Gold')
        ->and($tier['discount'])->toBe(10);
});

test('deriveTier: spend = 150000 → Platinum', function () {
    $tier = MembershipService::deriveTier(150000.0);

    expect($tier['name'])->toBe('Platinum')
        ->and($tier['discount'])->toBe(12);
});

test('deriveTier: spend = 500001 → Diamond (above 500k threshold)', function () {
    $tier = MembershipService::deriveTier(500001.0);

    expect($tier['name'])->toBe('Diamond')
        ->and($tier['discount'])->toBe(15);
});

test('deriveTier: spend = 1000000 → Elite (maximum tier)', function () {
    $tier = MembershipService::deriveTier(1_000_000.0);

    expect($tier['name'])->toBe('Elite')
        ->and($tier['discount'])->toBe(18);
});

test('deriveTier: spend > Elite threshold → still Elite', function () {
    $tier = MembershipService::deriveTier(5_000_000.0);

    expect($tier['name'])->toBe('Elite');
});

// ════════════════════════════════════════════════════════════════════════════
// PART B — getLifetimeSpendSar() needs DB
// ════════════════════════════════════════════════════════════════════════════

uses(TestCase::class, RefreshDatabase::class)->group('db');

beforeEach(function () {
    // SQLite :memory: enforces FKs at runtime despite DB_FOREIGN_KEYS=false;
    // disable for these service unit tests (same as Feature tests do in setUp).
    DB::statement('PRAGMA foreign_keys = OFF');

    // Seed a minimal auth_users row required by orders.user_id / customer_id FKs.
    DB::table('auth_users')->insertOrIgnore([
        'id'         => 1,
        'email'      => 'actor@test.local',
        'password'   => bcrypt('secret'),
        'role_type'  => 'customer',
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

test('getLifetimeSpendSar: sums only non-cancelled statuses', function () {
    // Insert orders for customer id=1 across all statuses
    $rows = [
        ['user_id' => 1, 'customer_id' => 1, 'supplier_id' => 1, 'status' => 'Pending',    'total_cost' => 100.00, 'po_code' => 'PO-001'],
        ['user_id' => 1, 'customer_id' => 1, 'supplier_id' => 1, 'status' => 'Confirmed',   'total_cost' => 200.00, 'po_code' => 'PO-002'],
        ['user_id' => 1, 'customer_id' => 1, 'supplier_id' => 1, 'status' => 'Delivered',   'total_cost' => 300.00, 'po_code' => 'PO-003'],
        ['user_id' => 1, 'customer_id' => 1, 'supplier_id' => 1, 'status' => 'Cancelled',   'total_cost' => 999.00, 'po_code' => 'PO-004'],
        ['user_id' => 1, 'customer_id' => 1, 'supplier_id' => 1, 'status' => 'Returned',    'total_cost' => 888.00, 'po_code' => 'PO-005'],
        ['user_id' => 1, 'customer_id' => 1, 'supplier_id' => 1, 'status' => 'Refunded',    'total_cost' => 777.00, 'po_code' => 'PO-006'],
    ];

    foreach ($rows as $row) {
        DB::table('orders')->insert(array_merge($row, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }

    // 100 + 200 + 300 = 600  (Cancelled / Returned / Refunded excluded)
    expect(MembershipService::getLifetimeSpendSar(1))->toBe(600.0);
});

test('getLifetimeSpendSar: returns 0.0 when customer has no orders', function () {
    expect(MembershipService::getLifetimeSpendSar(999))->toBe(0.0);
});

test('getLifetimeSpendSar: orders from other customers are excluded', function () {
    DB::table('auth_users')->insertOrIgnore([
        'id'         => 2,
        'email'      => 'other@test.local',
        'password'   => bcrypt('secret'),
        'role_type'  => 'customer',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('customers')->insertOrIgnore([
        'id'              => 2,
        'portal_user_id'  => 2,
        'name'            => 'Other Customer',
        'email'           => 'other@test.local',
        'onboarding_status' => 'approved',
        'created_at'      => now(),
        'updated_at'      => now(),
    ]);
    DB::table('orders')->insert([
        'user_id' => 2, 'customer_id' => 2, 'supplier_id' => 1,
        'status' => 'Delivered', 'total_cost' => 500.00, 'po_code' => 'PO-OTHER',
        'created_at' => now(), 'updated_at' => now(),
    ]);

    expect(MembershipService::getLifetimeSpendSar(1))->toBe(0.0);
});
