<?php

/*
|--------------------------------------------------------------------------
| CapacityServiceTest — optimistic-locking CAS on warehouse_zones
|--------------------------------------------------------------------------
| Tests CapacityService::adjustCapacity() (the method is named adjustCapacity,
| NOT adjustZoneCapacity).
|
| CAS retry behaviour note
| ─────────────────────────
| In a single-threaded SQLite test, lockForUpdate() is a no-op and the CAS
| WHERE clause always matches on the first attempt.  The 3-retry path can
| only be exercised via a concurrent process or a DB mock.  Test 5 uses
| Mockery to simulate exhausted retries without real concurrency.
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Facades\DB;
use SpWms\Core\Services\CapacityService;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    // FK constraints are off at connection level (DB_FOREIGN_KEYS=false in phpunit.xml)
    // No data setup needed here — each test creates its own zone via makeZone()
});

/** Insert a warehouse_zones row and return its id. */
function makeZone(array $overrides = []): int
{
    return DB::table('warehouse_zones')->insertGetId(array_merge([
        'name'                   => 'Zone A',
        'location'               => 'Block 1',
        'total_capacity_m2'      => 100,
        'available_capacity_m2'  => 100,
        'rate_per_m2_day'        => 5.00,
        'min_size_m2'            => 10,
        'is_active'              => true,
        'created_at'             => now(),
        'updated_at'             => now(),
    ], $overrides));
}

// ── 1. Successful adjustment (booking: negative delta) ────────────────────

test('adjustCapacity: booking 50 m² reduces available capacity by 50', function () {
    $zoneId = makeZone(['total_capacity_m2' => 100, 'available_capacity_m2' => 100]);

    $result = CapacityService::adjustCapacity($zoneId, -50.0);

    $zone = DB::table('warehouse_zones')->where('id', $zoneId)->first();

    expect($result)->toBeTrue()
        ->and((float) $zone->available_capacity_m2)->toBe(50.0);
});

// ── 2. Cancellation / release: positive delta restores capacity ───────────

test('adjustCapacity: releasing 30 m² increases available capacity', function () {
    $zoneId = makeZone(['total_capacity_m2' => 100, 'available_capacity_m2' => 50]);

    $result = CapacityService::adjustCapacity($zoneId, 30.0);

    $zone = DB::table('warehouse_zones')->where('id', $zoneId)->first();

    expect($result)->toBeTrue()
        ->and((float) $zone->available_capacity_m2)->toBe(80.0);
});

// ── 3. Insufficient capacity → returns false (no overbooking) ─────────────

test('adjustCapacity: booking more than available returns false (zone unchanged)', function () {
    // Zone has 30 available; we try to book 150 (more than available)
    $zoneId = makeZone(['total_capacity_m2' => 100, 'available_capacity_m2' => 30]);

    $result = CapacityService::adjustCapacity($zoneId, -150.0);

    $zone = DB::table('warehouse_zones')->where('id', $zoneId)->first();

    expect($result)->toBeFalse()
        ->and((float) $zone->available_capacity_m2)->toBe(30.0);
});

// ── 4. Clamp: available can never exceed total_capacity ──────────────────

test('adjustCapacity: releasing more than total clamps to total_capacity', function () {
    $zoneId = makeZone(['total_capacity_m2' => 100, 'available_capacity_m2' => 90]);

    $result = CapacityService::adjustCapacity($zoneId, 50.0); // would put it to 140

    $zone = DB::table('warehouse_zones')->where('id', $zoneId)->first();

    expect($result)->toBeTrue()
        ->and((float) $zone->available_capacity_m2)->toBe(100.0);
});

// ── 5. Zone not found → exception ────────────────────────────────────────

test('adjustCapacity throws when zone id does not exist', function () {
    CapacityService::adjustCapacity(99999, -10.0);
})->throws(\Exception::class, 'Warehouse zone not found: 99999');

// ── 6. CAS exhausted → returns false (simulated via Mockery partial mock) ─

test('adjustCapacity returns false after 3 failed CAS attempts', function () {
    // We mock the query builder so the update always returns 0 rows affected,
    // simulating concurrent modifications on every attempt.
    $zoneId = makeZone();

    // Fake zone row that "read" returns
    $fakeZone = (object) [
        'id'                     => $zoneId,
        'available_capacity_m2'  => '100.00',
        'total_capacity_m2'      => '100.00',
    ];

    // Builder mock: select returns the fake zone; update always returns 0.
    $builderMock = Mockery::mock('Illuminate\Database\Query\Builder');
    $builderMock->shouldReceive('where')->andReturnSelf();
    $builderMock->shouldReceive('lockForUpdate')->andReturnSelf();
    $builderMock->shouldReceive('first')->andReturn($fakeZone);
    $builderMock->shouldReceive('update')->andReturn(0); // CAS always fails

    DB::shouldReceive('table')
        ->with('warehouse_zones')
        ->andReturn($builderMock);

    $result = CapacityService::adjustCapacity($zoneId, -10.0);

    expect($result)->toBeFalse();

    Mockery::close();
});
