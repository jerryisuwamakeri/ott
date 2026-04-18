<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads(): void
    {
        $this->get('/')->assertStatus(200);
    }

    public function test_stores_index_loads(): void
    {
        $this->get('/stores')->assertStatus(200);
    }

    public function test_pricing_page_loads(): void
    {
        $this->get('/pricing')->assertStatus(200);
    }

    public function test_about_page_loads(): void
    {
        $this->get('/about')->assertStatus(200);
    }

    public function test_faq_page_loads(): void
    {
        $this->get('/faq')->assertStatus(200);
    }

    public function test_contact_page_loads(): void
    {
        $this->get('/contact')->assertStatus(200);
    }

    public function test_terms_page_loads(): void
    {
        $this->get('/terms')->assertStatus(200);
    }

    public function test_privacy_page_loads(): void
    {
        $this->get('/privacy')->assertStatus(200);
    }

    public function test_store_show_page_loads(): void
    {
        $store = Store::factory()->create();
        $this->get(route('stores.show', $store))->assertStatus(200);
    }

    public function test_product_show_page_loads(): void
    {
        $product = Product::factory()->create();
        $this->get(route('products.show', $product))->assertStatus(200);
    }

    public function test_dashboard_redirects_guests(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_routes_redirect_guests(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/admin/revenue')->assertRedirect('/login');
    }
}
