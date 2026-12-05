<?php

/*
|--------------------------------------------------------------------------
| TaxServiceTest — reads system_settings via DB
|--------------------------------------------------------------------------
| Uses RefreshDatabase (SQLite :memory:) so each test starts with a clean
| schema.
|
| Migration bug note: system_settings.updated_by is declared with
| ->foreignId('updated_by')->constrained('auth_users')->nullable()
| but the nullable() placed AFTER constrained() does not apply in SQLite —
| the column is effectively NOT NULL.  We therefore seed a minimal
| auth_users row in beforeEach and pass updated_by on every insert.
| This is a secondary bug in the migration, documented here.
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\DB;
use SpWms\Core\Services\TaxService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    // Seed a minimal auth_users row to satisfy system_settings.updated_by NOT NULL
    DB::table('auth_users')->insertOrIgnore([
        'id'         => 1,
        'email'      => 'system@test.local',
        'password'   => bcrypt('secret'),
        'role_type'  => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
});

/** Insert a system_settings row with the required updated_by column. */
function insertSetting(string $key, string $value, string $type = 'decimal'): void
{
    DB::table('system_settings')->insert([
        'key'        => $key,
        'value'      => $value,
        'type'       => $type,
        'updated_by' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

// ── 1. getRate() returns value from system_settings ───────────────────────

test('getRate returns the value stored in system_settings', function () {
    insertSetting('default_tax_rate', '15');

    expect(TaxService::getRate())->toBe(15.0);
});

// ── 2. getRate() falls back to 15.0 when no row exists ───────────────────

test('getRate falls back to 15.0 when default_tax_rate row is absent', function () {
    // system_settings is empty after RefreshDatabase
    expect(TaxService::getRate())->toBe(15.0);
});

// ── 3. getRate() respects a non-default configured rate ───────────────────

test('getRate returns configured value when different from default', function () {
    insertSetting('default_tax_rate', '5');

    expect(TaxService::getRate())->toBe(5.0);
});

// ── 4. calculateTax() uses the resolved rate (not null $ratePct) ─────────

test('calculateTax uses resolved rate when ratePct is null', function () {
    insertSetting('default_tax_rate', '15');

    // resolveRate() falls back to getRate() = 15, so 15% of 100 = 15.00
    $result = TaxService::calculateTax(100.0);

    expect((float) $result)->toBe(15.0);
});

// ── 5. calculateTax() works when ratePct is provided explicitly ───────────

test('calculateTax computes correctly when ratePct is explicitly provided', function () {
    $result = TaxService::calculateTax(100.0, 15.0);

    expect((float) $result)->toBe(15.0);
});

// ── 6. calculateWithTax() uses the resolved rate ───────────────────────

test('calculateWithTax returns amount plus tax when ratePct is null', function () {
    insertSetting('default_tax_rate', '15');

    // 100 + 15% tax = 115.00
    $result = TaxService::calculateWithTax(100.0);

    expect((float) $result)->toBe(115.0);
});

// ── 7. calculateWithTax() works when ratePct is explicit ─────────────────

test('calculateWithTax returns amount plus tax when ratePct is explicitly provided', function () {
    $result = TaxService::calculateWithTax(100.0, 15.0);

    expect((float) $result)->toBe(115.0);
});
