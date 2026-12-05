<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class VerificationGateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DB::statement('PRAGMA foreign_keys = OFF');
    }

    protected function createGatedUser(string $onboardingStatus): User
    {
        $user = User::factory()->create([
            'email' => 'customer@jupi.com',
            'email_verified_at' => now(),
        ]);

        // Satisfy FK: customers.portal_user_id references auth_users.id.
        DB::table('auth_users')->insertOrIgnore([
            'id' => $user->id,
            'email' => $user->email,
            'password' => bcrypt('secret'),
            'role_type' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Customer::create([
            'portal_user_id' => $user->id,
            'name' => 'Test Customer',
            'email' => 'customer@jupi.com',
            'onboarding_status' => $onboardingStatus,
        ]);

        return $user;
    }

    /** @test */
    public function test_customer_without_approved_onboarding_cannot_access_cart(): void
    {
        $user = $this->createGatedUser('submitted');

        $response = $this->actingAs($user)->get('/cart');

        $response->assertStatus(302);
    }

    /** @test */
    public function test_customer_with_approved_onboarding_can_access_cart(): void
    {
        $user = $this->createGatedUser('approved');

        $response = $this->actingAs($user)->get('/cart');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_customer_with_incomplete_onboarding_redirected_to_onboarding_wizard(): void
    {
        $user = $this->createGatedUser('incomplete');

        $response = $this->actingAs($user)->get('/cart');

        $response->assertStatus(302);
        $response->assertRedirect(route('onboarding.index'));
    }
}
