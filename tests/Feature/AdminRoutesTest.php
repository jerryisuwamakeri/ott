<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\AdminRevenue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRoutesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $buyer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->buyer = User::factory()->create();
    }

    // ── Access control ──────────────────────────────────────────────────────────

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_buyer_cannot_access_admin_dashboard(): void
    {
        $this->actingAs($this->buyer)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->actingAs($this->admin)->get('/admin')->assertOk();
    }

    // ── Users ───────────────────────────────────────────────────────────────────

    public function test_admin_can_view_users_list(): void
    {
        $this->actingAs($this->admin)->get('/admin/users')->assertOk();
    }

    public function test_admin_can_search_users(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/users?search=test')
             ->assertOk();
    }

    public function test_admin_can_filter_users_by_role(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/users?role=seller')
             ->assertOk();
    }

    public function test_admin_can_view_user_detail(): void
    {
        $this->actingAs($this->admin)
             ->get("/admin/users/{$this->buyer->id}")
             ->assertOk();
    }

    public function test_admin_can_suspend_user(): void
    {
        $this->actingAs($this->admin)
             ->post("/admin/users/{$this->buyer->id}/suspend", ['reason' => 'Violation of terms'])
             ->assertRedirect();

        $this->assertFalse($this->buyer->refresh()->is_active);
    }

    public function test_admin_cannot_suspend_another_admin(): void
    {
        $admin2 = User::factory()->admin()->create();
        $this->actingAs($this->admin)
             ->post("/admin/users/{$admin2->id}/suspend", ['reason' => 'Test'])
             ->assertRedirect();

        $this->assertTrue($admin2->refresh()->is_active);
    }

    public function test_admin_can_activate_suspended_user(): void
    {
        $suspended = User::factory()->suspended()->create();
        $this->actingAs($this->admin)
             ->patch("/admin/users/{$suspended->id}/activate")
             ->assertRedirect();

        $this->assertTrue($suspended->refresh()->is_active);
    }

    public function test_suspend_requires_reason(): void
    {
        $this->actingAs($this->admin)
             ->post("/admin/users/{$this->buyer->id}/suspend", [])
             ->assertSessionHasErrors('reason');
    }

    // ── Users export ────────────────────────────────────────────────────────────

    public function test_admin_can_export_users_csv(): void
    {
        $response = $this->actingAs($this->admin)
                         ->get('/admin/users/export?format=csv');

        $response->assertOk()
                 ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_export_users_pdf(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/users/export?format=pdf')
             ->assertOk();
    }

    public function test_buyer_cannot_export_users(): void
    {
        $this->actingAs($this->buyer)
             ->get('/admin/users/export?format=csv')
             ->assertForbidden();
    }

    // ── Revenue ─────────────────────────────────────────────────────────────────

    public function test_admin_can_view_revenue(): void
    {
        $this->actingAs($this->admin)->get('/admin/revenue')->assertOk();
    }

    public function test_admin_can_filter_revenue_by_period(): void
    {
        foreach (['1month', '3months', '6months', '1year', 'all'] as $period) {
            $this->actingAs($this->admin)
                 ->get("/admin/revenue?period={$period}")
                 ->assertOk();
        }
    }

    public function test_admin_can_export_revenue_csv(): void
    {
        $response = $this->actingAs($this->admin)
                         ->get('/admin/revenue/export?format=csv&period=all');

        $response->assertOk()
                 ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_can_export_revenue_pdf(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/revenue/export?format=pdf&period=all')
             ->assertOk();
    }

    public function test_revenue_csv_contains_correct_headers(): void
    {
        AdminRevenue::create([
            'source'     => 'store_subscription',
            'amount_usd' => 2.50,
            'store_id'   => null,
        ]);

        $response = $this->actingAs($this->admin)
                         ->get('/admin/revenue/export?format=csv&period=all');

        $content = $response->streamedContent();
        $this->assertStringContainsString('Amount (USD)', $content);
        $this->assertStringContainsString('Source', $content);
    }

    // ── Admin chat portal ───────────────────────────────────────────────────────

    public function test_admin_can_access_chat_portal(): void
    {
        $this->actingAs($this->admin)->get('/admin/chat')->assertOk();
    }

    public function test_buyer_cannot_access_admin_chat_portal(): void
    {
        $this->actingAs($this->buyer)->get('/admin/chat')->assertForbidden();
    }

    // ── Verification ─────────────────────────────────────────────────────────────

    public function test_admin_can_view_verification_page(): void
    {
        $this->actingAs($this->admin)->get('/admin/verification')->assertOk();
    }

    // ── Admin profile ────────────────────────────────────────────────────────────

    public function test_admin_can_view_profile(): void
    {
        $this->actingAs($this->admin)->get('/admin/profile')->assertOk();
    }
}
