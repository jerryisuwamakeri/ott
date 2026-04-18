<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatAndReceiptTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $buyer;
    private User $seller;
    private Store $store;
    private Product $product;
    private Conversation $conversation;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin  = User::factory()->admin()->create();
        $this->buyer  = User::factory()->create();
        $this->seller = User::factory()->seller()->create();
        $this->store  = Store::factory()->create(['user_id' => $this->seller->id]);
        $this->product = Product::factory()->create(['store_id' => $this->store->id]);

        $this->conversation = Conversation::create([
            'participant_a_id' => $this->buyer->id,
            'type'             => 'buyer_admin',
            'reference_code'   => 'TEST-001',
            'product_id'       => $this->product->id,
            'store_id'         => $this->store->id,
            'status'           => 'open',
            'last_message_at'  => now(),
        ]);
    }

    // ── My chats ─────────────────────────────────────────────────────────────

    public function test_guest_cannot_view_my_chats(): void
    {
        $this->get('/my-orders')->assertRedirect('/login');
    }

    public function test_buyer_can_view_my_chats(): void
    {
        $this->actingAs($this->buyer)->get('/my-orders')->assertOk();
    }

    // ── Chat show ────────────────────────────────────────────────────────────

    public function test_buyer_can_view_own_conversation(): void
    {
        $this->actingAs($this->buyer)
             ->get("/chat/{$this->conversation->id}")
             ->assertOk();
    }

    public function test_other_user_cannot_view_conversation(): void
    {
        $other = User::factory()->create();
        $this->actingAs($other)
             ->get("/chat/{$this->conversation->id}")
             ->assertForbidden();
    }

    // Admin chat uses the admin portal (Livewire), not the user chat show view
    public function test_admin_can_access_chat_portal(): void
    {
        $this->actingAs($this->admin)
             ->get('/admin/chat')
             ->assertOk();
    }

    // ── Send message ─────────────────────────────────────────────────────────

    public function test_buyer_can_send_message(): void
    {
        // The send route returns JSON (used by Alpine.js fetch)
        $this->actingAs($this->buyer)
             ->postJson("/chat/{$this->conversation->id}/send", ['body' => 'Hello admin!'])
             ->assertOk()
             ->assertJsonStructure(['success']);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $this->conversation->id,
            'body'            => 'Hello admin!',
        ]);
    }

    public function test_send_message_requires_body(): void
    {
        $this->actingAs($this->buyer)
             ->postJson("/chat/{$this->conversation->id}/send", ['body' => ''])
             ->assertUnprocessable();
    }

    public function test_guest_cannot_send_message(): void
    {
        $this->postJson("/chat/{$this->conversation->id}/send", ['body' => 'Hello'])
             ->assertUnauthorized();
    }

    // ── Cancel order ─────────────────────────────────────────────────────────

    public function test_buyer_can_cancel_open_order(): void
    {
        $this->actingAs($this->buyer)
             ->post("/chat/{$this->conversation->id}/cancel", ['reason' => 'Changed my mind'])
             ->assertRedirect();

        $this->assertEquals('cancelled', $this->conversation->refresh()->status);
    }

    public function test_buyer_cannot_cancel_confirmed_payment(): void
    {
        $this->conversation->update(['status' => 'payment_confirmed']);

        $this->actingAs($this->buyer)
             ->post("/chat/{$this->conversation->id}/cancel", ['reason' => 'Changed my mind'])
             ->assertRedirect();

        $this->assertEquals('payment_confirmed', $this->conversation->refresh()->status);
    }

    // ── Receipts ─────────────────────────────────────────────────────────────

    public function test_receipt_not_available_for_open_orders(): void
    {
        $this->actingAs($this->buyer)
             ->get(route('receipt.show', $this->conversation))
             ->assertNotFound();
    }

    public function test_receipt_available_when_payment_confirmed(): void
    {
        $this->conversation->update(['status' => 'payment_confirmed']);

        $this->actingAs($this->buyer)
             ->get(route('receipt.show', $this->conversation))
             ->assertOk()
             ->assertSee('Receipt')
             ->assertSee('TEST-001');
    }

    public function test_receipt_available_when_completed(): void
    {
        $this->conversation->update(['status' => 'completed']);

        $this->actingAs($this->buyer)
             ->get(route('receipt.show', $this->conversation))
             ->assertOk();
    }

    public function test_other_user_cannot_view_receipt(): void
    {
        $this->conversation->update(['status' => 'payment_confirmed']);
        $other = User::factory()->create();

        $this->actingAs($other)
             ->get(route('receipt.show', $this->conversation))
             ->assertForbidden();
    }

    public function test_admin_can_view_any_receipt(): void
    {
        $this->conversation->update(['status' => 'payment_confirmed']);

        $this->actingAs($this->admin)
             ->get(route('receipt.show', $this->conversation))
             ->assertOk();
    }

    public function test_guest_cannot_view_receipt(): void
    {
        $this->conversation->update(['status' => 'payment_confirmed']);
        $this->get(route('receipt.show', $this->conversation))->assertRedirect('/login');
    }

    // ── Admin send message ────────────────────────────────────────────────────

    public function test_admin_can_send_message_in_conversation(): void
    {
        $this->actingAs($this->admin)
             ->postJson("/admin/chat/{$this->conversation->id}/send", ['body' => 'Hello buyer!'])
             ->assertOk()
             ->assertJsonStructure(['success', 'message']);
    }

    public function test_admin_send_message_requires_body(): void
    {
        $this->actingAs($this->admin)
             ->postJson("/admin/chat/{$this->conversation->id}/send", ['body' => ''])
             ->assertUnprocessable();
    }

    // ── Admin update conversation status ──────────────────────────────────────

    public function test_admin_can_update_conversation_status(): void
    {
        $this->actingAs($this->admin)
             ->patchJson("/admin/chat/{$this->conversation->id}/status", ['status' => 'in_progress'])
             ->assertOk()
             ->assertJson(['success' => true]);

        $this->assertEquals('in_progress', $this->conversation->refresh()->status);
    }
}
