<?php

/*
|--------------------------------------------------------------------------
| Pest Bootstrap — customer-portal test suite
|--------------------------------------------------------------------------
| All test files in Unit/Services that need a Laravel application container
| (DB, facades, etc.) should call uses(TestCase::class) or the helper
| useDb() defined below.
|
| Pure-logic tests (DiscountService, VerificationService) need no TestCase
| and run as plain PHPUnit / Pest tests.
*/

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Bind TestCase + RefreshDatabase for every file under Unit/Services
 * that explicitly opts in via uses().  We do NOT apply globally so that
 * truly pure tests remain fast and dependency-free.
 */

/**
 * Helper: insert a minimal auth_user row and return its id.
 * FK constraints are OFF for all DB tests (see useDb() below), so we
 * still insert a real row to satisfy any raw column checks.
 */
function seedAuthUser(int $id = 1): int
{
    DB::table('auth_users')->insertOrIgnore([
        'id'         => $id,
        'email'      => "test-user-{$id}@example.com",
        'password'   => bcrypt('secret'),
        'role_type'  => 'customer',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return $id;
}
