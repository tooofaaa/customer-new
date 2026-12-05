<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerWallet;
use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Services\DiscountService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $customer;
    protected $wallet;
    protected $supplier;
    protected $product;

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

        $this->wallet = CustomerWallet::create([
            'customer_id' => $this->customer->id,
            'balance' => 1000.00,
            'pending' => 0.00,
            'currency' => 'SAR',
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
    }

    /** @test */
    public function test_checkout_page_requires_cart_items(): void
    {
        $response = $this->actingAs($this->user)->get('/checkout');

        $response->assertStatus(302);
        $response->assertRedirect(route('cart.index'));
    }

    /** @test */
    public function test_checkout_store_creates_order_with_po_code(): void
    {
        $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($this->user)->csrfPost('/checkout', []);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('orders', [
            'customer_id' => $this->customer->id,
            'status' => 'Pending',
        ]);

        $order = DB::table('orders')->where('customer_id', $this->customer->id)->latest()->first();

        $this->assertNotNull($order->po_code);
        $this->assertMatchesRegularExpression('/^PO-\d{8}-\d{5}$/', $order->po_code);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);
    }

    /** @test */
    public function test_checkout_debits_wallet_atomically(): void
    {
        $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $this->actingAs($this->user)->csrfPost('/checkout', []);

        $order = DB::table('orders')->where('customer_id', $this->customer->id)->latest()->first();
        $totalCost = (float) $order->total_cost;

        $wallet = DB::table('customer_wallets')->where('customer_id', $this->customer->id)->first();
        $this->assertSame(1000.00 - $totalCost, (float) $wallet->balance);

        $this->assertDatabaseHas('wallet_transactions', [
            'wallet_id' => $wallet->id,
            'type' => 'debit',
            'reference_type' => 'order',
            'reference_id' => $order->id,
        ]);
    }

    /** @test */
    public function test_checkout_rejects_insufficient_wallet_balance(): void
    {
        DB::table('customer_wallets')->where('customer_id', $this->customer->id)->update([
            'balance' => 10.00,
        ]);

        $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->user)->csrfPost('/checkout', []);

        $response->assertStatus(422);
    }

    /** @test */
    public function test_discount_pipeline_calculates_grand_total_correctly(): void
    {
        $subtotal = 100.00;
        $membershipPct = 10.0;
        $couponPct = 0.0;
        $taxRate = 15.0;

        $pipeline = DiscountService::calculatePipeline(
            $subtotal,
            $membershipPct,
            $couponPct,
            $taxRate
        );

        $membershipDiscount = $subtotal * ($membershipPct / 100);
        $afterMembership = $subtotal - $membershipDiscount;
        $couponDiscount = $afterMembership * ($couponPct / 100);
        $afterCoupon = $afterMembership - $couponDiscount;
        $tax = $afterCoupon * ($taxRate / 100);
        $expectedGrandTotal = $afterCoupon + $tax;

        $this->assertSame($membershipDiscount, $pipeline['membership_discount_amount']);
        $this->assertSame($afterMembership, $pipeline['after_membership']);
        $this->assertSame($tax, $pipeline['tax_amount']);
        $this->assertSame($expectedGrandTotal, $pipeline['grand_total']);
        $this->assertSame(103.50, $pipeline['grand_total']);
    }

    protected function csrfPost($uri, array $data = [])
    {
        $this->get('/');
        return $this->post($uri, array_merge(['_token' => csrf_token()], $data));
    }
}
