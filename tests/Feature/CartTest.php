<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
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

        // Satisfy FK: suppliers.portal_user_id references auth_users.id.
        DB::table('auth_users')->insertOrIgnore([
            'id' => $this->user->id,
            'email' => $this->user->email,
            'password' => bcrypt('secret'),
            'role_type' => 'customer',
            'created_at' => now(),
            'updated_at' => now(),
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
    public function test_add_item_to_cart_stores_in_session(): void
    {
        $response = $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $cart = session('customer_cart');
        $this->assertArrayHasKey('items', $cart);
        $this->assertCount(1, $cart['items']);
        $this->assertSame(2, $cart['items'][(string) $this->product->id . ':0']['quantity']);
    }

    /** @test */
    public function test_cart_index_shows_line_items(): void
    {
        $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($this->user)->get('/cart');

        $response->assertStatus(200);
    }

    /** @test */
    public function test_update_item_quantity(): void
    {
        $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $cart = session('customer_cart');
        $itemKey = array_key_first($cart['items']);

        $response = $this->actingAs($this->user)->csrfPatch('/cart/item/' . $itemKey, [
            'quantity' => 5,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $updated = session('customer_cart.items.' . $itemKey . '.quantity');
        $this->assertSame(5, $updated);
    }

    /** @test */
    public function test_remove_item_from_cart(): void
    {
        $this->actingAs($this->user)->csrfPost('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 2,
        ]);

        $cart = session('customer_cart');
        $itemKey = array_key_first($cart['items']);

        $response = $this->actingAs($this->user)->csrfDelete('/cart/item/' . $itemKey);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertEmpty(session('customer_cart.items'));
    }

    protected function csrfPost($uri, array $data = [])
    {
        $this->get('/');
        return $this->post($uri, array_merge(['_token' => csrf_token()], $data));
    }

    protected function csrfPatch($uri, array $data = [])
    {
        $this->get('/');
        return $this->patch($uri, array_merge(['_token' => csrf_token()], $data));
    }

    protected function csrfDelete($uri, array $data = [])
    {
        $this->get('/');
        return $this->delete($uri, array_merge(['_token' => csrf_token()], $data));
    }
}
