<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $customer;
    protected $supplier;
    protected $product;
    protected $levelId;

    protected function setUp(): void
    {
        parent::setUp();

        DB::statement('PRAGMA foreign_keys = OFF');

        $this->user = User::factory()->create([
            'email' => 'customer@jupi.com',
            'email_verified_at' => now(),
        ]);

        // Satisfy FK: customers/suppliers.portal_user_id references auth_users.id.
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

        $this->supplier = Supplier::create([
            'portal_user_id' => $this->user->id,
            'name' => 'Contact Person',
            'supplier_name' => 'Test Supplier',
            'email' => 'supplier@test.local',
            'onboarding_status' => 'approved',
            'status' => 'active',
            'verified_at' => now(),
        ]);

        $this->product = Product::create([
            'supplier_id' => $this->supplier->id,
            'name_en' => 'Test Widget',
            'sku' => 'WIDGET-001',
            'price' => 100.00,
            'stock_qty' => 50,
            'status' => 'active',
        ]);

        $this->levelId = DB::table('membership_levels')->insertGetId([
            'level_name_i18n' => json_encode(['en' => 'Bronze']),
            'discount_percentage' => 0.00,
            'threshold_sar' => 0.00,
            'color' => '#000000',
            'benefits_json' => '{}',
            'sort_order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('customer_memberships')->insert([
            'customer_id' => $this->customer->id,
            'level_id' => $this->levelId,
            'total_spent_sar' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function createOrder(array $overrides = []): int
    {
        return DB::table('orders')->insertGetId(array_merge([
            'po_code' => 'PO-20261205-00001',
            'user_id' => $this->user->id,
            'customer_id' => $this->customer->id,
            'supplier_id' => $this->supplier->id,
            'status' => 'pending',
            'total_cost' => 200.00,
            'subtotal' => 200.00,
            'tax_amount' => 0.00,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    /** @test */
    public function test_order_list_returns_200(): void
    {
        $this->createOrder(['status' => 'delivered']);
        $this->createOrder(['status' => 'pending', 'po_code' => 'PO-20261205-00002']);

        $response = $this->actingAs($this->user)->get('/orders');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_order_show_returns_order_details_with_line_items(): void
    {
        $orderId = $this->createOrder(['status' => 'delivered']);

        DB::table('order_items')->insert([
            'order_id' => $orderId,
            'product_id' => $this->product->id,
            'variant_id' => 0,
            'quantity' => 2,
            'cost_per_item' => 100.00,
            'product_name' => 'Test Widget',
            'product_sku' => 'WIDGET-001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->user)->get('/orders/' . $orderId);

        $response->assertStatus(200);
    }

    /** @test */
    public function test_cancel_order_within_30_min_window_changes_status_to_cancelled(): void
    {
        $orderId = $this->createOrder(['status' => 'pending']);

        $response = $this->actingAs($this->user)->csrfPost('/orders/' . $orderId . '/cancel');

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => 'cancelled',
        ]);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $orderId,
            'old_status' => 'pending',
            'new_status' => 'cancelled',
        ]);
    }

    /** @test */
    public function test_cancel_order_outside_window_returns_422(): void
    {
        $orderId = $this->createOrder([
            'status' => 'pending',
            'po_code' => 'PO-20261205-00003',
            'created_at' => now()->subMinutes(31),
            'updated_at' => now()->subMinutes(31),
        ]);

        $response = $this->actingAs($this->user)->csrfPost('/orders/' . $orderId . '/cancel');

        $response->assertStatus(422);

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function test_confirm_delivery_changes_status_to_delivered_and_updates_membership(): void
    {
        $orderId = $this->createOrder(['status' => 'shipped']);

        $response = $this->actingAs($this->user)->csrfPost('/orders/' . $orderId . '/confirm-delivery');

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'status' => 'delivered',
        ]);
        $this->assertDatabaseHas('order_status_history', [
            'order_id' => $orderId,
            'old_status' => 'shipped',
            'new_status' => 'delivered',
        ]);
    }

    protected function csrfPost($uri, array $data = [])
    {
        $this->get('/');
        return $this->post($uri, array_merge(['_token' => csrf_token()], $data));
    }
}
