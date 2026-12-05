<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerWallet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $customer;
    protected $wallet;

    protected function setUp(): void
    {
        parent::setUp();

        DB::statement('PRAGMA foreign_keys = OFF');

        $this->user = User::factory()->create([
            'email' => 'customer@jupi.com',
            'email_verified_at' => now(),
        ]);

        // Satisfy FK: customers.portal_user_id references auth_users.id.
        DB::table('auth_users')->insertOrIgnore([
            'id' => $this->user->id,
            'email' => $this->user->email,
            'password' => bcrypt('secret'),
            'role_type' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->customer = Customer::create([
            'portal_user_id' => $this->user->id,
            'name' => 'Test Customer',
            'email' => 'customer@jupi.com',
            'company_name' => 'Test Customer LLC',
            'onboarding_status' => 'approved',
        ]);

        $this->wallet = CustomerWallet::create([
            'customer_id' => $this->customer->id,
            'balance' => 1000.00,
            'pending' => 0.00,
            'currency' => 'SAR',
        ]);
    }

    /** @test */
    public function test_wallet_index_returns_balance(): void
    {
        $response = $this->actingAs($this->user)->get('/wallet');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_withdrawal_request_creates_pending_record(): void
    {
        $response = $this->actingAs($this->user)->csrfPost('/wallet/withdraw', [
            'amount' => 200.00,
            'bank_name' => 'Test Bank',
            'account_holder' => 'Test Customer',
            'iban' => 'SA1234567890',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('withdrawal_requests', [
            'owner_portal_user_id' => $this->user->id,
            'amount' => 200.00,
            'status' => 'pending',
        ]);
    }

    protected function csrfPost($uri, array $data = [])
    {
        $this->get('/');
        return $this->post($uri, array_merge(['_token' => csrf_token()], $data));
    }
}
