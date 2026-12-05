<?php

/*
|--------------------------------------------------------------------------
| WalletServiceTest — credit / debit atomicity with wallet_transactions
|--------------------------------------------------------------------------
| WalletService uses a dynamic table name pattern: "{type}_wallets"
| We use the existing customer_wallets table (type = 'customer').
|
| Wallet "pending" column semantics (as implemented)
| ──────────────────────────────────────────────────
|  credit() : balance ↑  pending ↓ (clamps at 0)
|  debit()  : balance ↓  pending ↑ (reserves the debited amount)
|  available = balance - pending  (checked before debit)
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\DB;
use SpWms\Core\Services\WalletService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    // SQLite :memory: enforces FKs at runtime despite DB_FOREIGN_KEYS=false.
    DB::statement('PRAGMA foreign_keys = OFF');

    // Minimal auth_users row required for wallet_transactions.created_by FK
    // and customers row required by customer_wallets.customer_id FK.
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
});

/** Create a customer_wallets row and return its id. */
function makeWallet(float $balance = 1000.00, float $pending = 0.00): int
{
    return DB::table('customer_wallets')->insertGetId([
        'customer_id' => 1,
        'balance'     => $balance,
        'pending'     => $pending,
        'currency'    => 'SAR',
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);
}

// ── 1. credit(): balance increases, pending decreases ────────────────────

test('credit: balance increases by the credited amount', function () {
    $walletId = makeWallet(500.00, 0.00);

    WalletService::credit('customer', $walletId, 200.00, 'order', 1, 'Test credit', 1);

    $wallet = DB::table('customer_wallets')->where('id', $walletId)->first();

    expect((float) $wallet->balance)->toBe(700.0);
});

test('credit: pending decreases (down to 0 minimum)', function () {
    $walletId = makeWallet(500.00, 100.00); // 100 pending

    WalletService::credit('customer', $walletId, 60.00, 'order', 1, 'Test credit', 1);

    $wallet = DB::table('customer_wallets')->where('id', $walletId)->first();

    expect((float) $wallet->pending)->toBe(40.0); // 100 - 60
});

test('credit: pending clamps to 0.00 — cannot go negative', function () {
    $walletId = makeWallet(500.00, 20.00); // only 20 pending

    WalletService::credit('customer', $walletId, 100.00, 'order', 1, 'Test credit', 1);

    $wallet = DB::table('customer_wallets')->where('id', $walletId)->first();

    expect((float) $wallet->pending)->toBe(0.0); // clamped, not -80
});

// ── 2. debit(): balance decreases, creates transaction record ─────────────

test('debit: balance decreases by the debited amount', function () {
    $walletId = makeWallet(1000.00, 0.00);

    WalletService::debit('customer', $walletId, 300.00, 'order', 42, 'Order payment', 1);

    $wallet = DB::table('customer_wallets')->where('id', $walletId)->first();

    expect((float) $wallet->balance)->toBe(700.0);
});

// ── 3. debit(): insufficient balance → exception ─────────────────────────

test('debit: throws when available balance is insufficient', function () {
    // balance=100, pending=0 → available=100 — trying to debit 200
    $walletId = makeWallet(100.00, 0.00);

    WalletService::debit('customer', $walletId, 200.00, 'order', 1, 'Overspend', 1);
})->throws(\Exception::class, 'Insufficient wallet balance');

test('debit: throws when pending locks make available < amount', function () {
    // balance=500, pending=400 → available=100 — trying to debit 150
    $walletId = makeWallet(500.00, 400.00);

    WalletService::debit('customer', $walletId, 150.00, 'order', 1, 'Overspend via pending', 1);
})->throws(\Exception::class, 'Insufficient wallet balance');

// ── 4. Atomicity: wallet_transactions record is created on credit ─────────

test('credit: inserts a wallet_transactions row with correct fields', function () {
    $walletId = makeWallet(200.00, 0.00);

    WalletService::credit('customer', $walletId, 50.00, 'order', 7, 'Deposit', 1);

    $tx = DB::table('wallet_transactions')
        ->where('wallet_id', $walletId)
        ->where('type', 'deposit')
        ->first();

    expect($tx)->not->toBeNull()
        ->and($tx->wallet_type)->toBe('customer')
        ->and((float) $tx->amount)->toBe(50.0)
        ->and((float) $tx->balance_before)->toBe(200.0)
        ->and((float) $tx->balance_after)->toBe(250.0)
        ->and($tx->reference_type)->toBe('order')
        ->and((int) $tx->reference_id)->toBe(7);
});

// ── 5. Atomicity: wallet_transactions record is created on debit ──────────

test('debit: inserts a wallet_transactions row with correct fields', function () {
    $walletId = makeWallet(500.00, 0.00);

    WalletService::debit('customer', $walletId, 100.00, 'order', 9, 'Order deduction', 1);

    $tx = DB::table('wallet_transactions')
        ->where('wallet_id', $walletId)
        ->where('type', 'debit')
        ->first();

    expect($tx)->not->toBeNull()
        ->and((float) $tx->amount)->toBe(100.0)
        ->and((float) $tx->balance_before)->toBe(500.0)
        ->and((float) $tx->balance_after)->toBe(400.0)
        ->and($tx->reference_type)->toBe('order')
        ->and((int) $tx->reference_id)->toBe(9);
});

// ── 6. Wallet not found → exception ──────────────────────────────────────

test('credit: throws when wallet id does not exist', function () {
    WalletService::credit('customer', 99999, 50.00, 'order', 1, 'Ghost wallet', 1);
})->throws(\Exception::class, 'Wallet not found: customer:99999');

test('debit: throws when wallet id does not exist', function () {
    WalletService::debit('customer', 99999, 50.00, 'order', 1, 'Ghost wallet', 1);
})->throws(\Exception::class, 'Wallet not found: customer:99999');
