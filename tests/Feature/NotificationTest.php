<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_poll_notifications(): void
    {
        $this->getJson('/notifications/poll')->assertUnauthorized();
    }

    public function test_authenticated_user_can_poll_notifications(): void
    {
        $response = $this->actingAs($this->user)
                         ->getJson('/notifications/poll?after=0');

        $response->assertOk()
                 ->assertJsonStructure(['items', 'unread_count']);
    }

    public function test_poll_returns_only_own_notifications(): void
    {
        $other = User::factory()->create();

        AppNotification::create(['user_id' => $this->user->id, 'title' => 'Mine',  'body' => 'For me',    'type' => 'info']);
        AppNotification::create(['user_id' => $other->id,      'title' => 'Theirs', 'body' => 'Not mine', 'type' => 'info']);

        $response = $this->actingAs($this->user)
                         ->getJson('/notifications/poll?after=0');

        $items = $response->json('items');
        $this->assertCount(1, $items);
        $this->assertEquals('Mine', $items[0]['title']);
    }

    public function test_poll_returns_only_new_notifications(): void
    {
        $old = AppNotification::create(['user_id' => $this->user->id, 'title' => 'Old', 'body' => 'x', 'type' => 'info']);
        $new = AppNotification::create(['user_id' => $this->user->id, 'title' => 'New', 'body' => 'x', 'type' => 'info']);

        $response = $this->actingAs($this->user)
                         ->getJson("/notifications/poll?after={$old->id}");

        $items = $response->json('items');
        $this->assertCount(1, $items);
        $this->assertEquals('New', $items[0]['title']);
    }

    public function test_mark_all_read(): void
    {
        AppNotification::create(['user_id' => $this->user->id, 'title' => 'A', 'body' => 'x', 'type' => 'info', 'read_at' => null]);
        AppNotification::create(['user_id' => $this->user->id, 'title' => 'B', 'body' => 'x', 'type' => 'info', 'read_at' => null]);

        $this->actingAs($this->user)
             ->postJson('/notifications/mark-read')
             ->assertOk()
             ->assertJson(['ok' => true]);

        $this->assertEquals(0, AppNotification::where('user_id', $this->user->id)->whereNull('read_at')->count());
    }

    public function test_unread_count_decreases_after_mark_read(): void
    {
        AppNotification::create(['user_id' => $this->user->id, 'title' => 'A', 'body' => 'x', 'type' => 'info', 'read_at' => null]);

        $before = $this->actingAs($this->user)->getJson('/notifications/poll?after=0')->json('unread_count');
        $this->assertEquals(1, $before);

        $this->actingAs($this->user)->postJson('/notifications/mark-read');

        $after = $this->actingAs($this->user)->getJson('/notifications/poll?after=0')->json('unread_count');
        $this->assertEquals(0, $after);
    }
}
