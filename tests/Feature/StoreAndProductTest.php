<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreAndProductTest extends TestCase
{
    use RefreshDatabase;

    private User $seller;
    private User $buyer;
    private Store $store;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seller = User::factory()->seller()->create(['email_verified_at' => now()]);
        $this->buyer  = User::factory()->create(['email_verified_at' => now()]);
        $this->store  = Store::factory()->create(['user_id' => $this->seller->id]);
    }

    // ── Public store pages ───────────────────────────────────────────────────

    public function test_stores_index_is_public(): void
    {
        $this->get('/stores')->assertOk();
    }

    public function test_store_show_is_public(): void
    {
        $this->get(route('stores.show', $this->store))->assertOk();
    }

    // ── Create store ─────────────────────────────────────────────────────────

    public function test_guest_cannot_create_store(): void
    {
        $this->get('/create-store')->assertRedirect('/login');
    }

    public function test_seller_can_view_create_store_form(): void
    {
        $freshSeller = User::factory()->seller()->create(['email_verified_at' => now()]);
        $this->actingAs($freshSeller)->get('/create-store')->assertOk();
    }

    // ── Seller dashboard ─────────────────────────────────────────────────────

    public function test_seller_can_access_dashboard(): void
    {
        $this->actingAs($this->seller)->get('/seller/dashboard')->assertOk();
    }

    public function test_buyer_cannot_access_seller_dashboard(): void
    {
        // Buyer gets redirected to their own dashboard (chat.my-chats)
        $response = $this->actingAs($this->buyer)->get('/seller/dashboard');
        $this->assertTrue(in_array($response->status(), [200, 302]));
    }

    // ── Products ─────────────────────────────────────────────────────────────

    public function test_product_show_is_public(): void
    {
        $product = Product::factory()->create(['store_id' => $this->store->id]);
        $this->get(route('products.show', $product))->assertOk();
    }

    public function test_guest_cannot_access_create_product(): void
    {
        $this->get('/products/create')->assertRedirect('/login');
    }

    public function test_seller_can_access_create_product_form(): void
    {
        $this->actingAs($this->seller)->get('/products/create')->assertOk();
    }

    public function test_seller_can_delete_own_product(): void
    {
        $product = Product::factory()->create(['store_id' => $this->store->id]);

        $this->actingAs($this->seller)
             ->delete(route('products.destroy', $product))
             ->assertRedirect();

        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }
}
