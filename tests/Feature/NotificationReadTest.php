<?php

namespace Tests\Feature;


use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationReadTest extends TestCase
{
    use RefreshDatabase;

    public function test_opening_own_notification_marks_it_read_and_returns_current_count(): void
    {
        $user = User::factory()->create();
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(), 'type' => 'test', 'data' => ['type' => 'item_status', 'item_id' => 1],
        ]);
        $this->actingAs($user)->patchJson(route('notifications.read', $notification->id))
            ->assertOk()->assertJson(['unread_count' => 0]);
        $this->assertNotNull($notification->fresh()->read_at);
        $this->patchJson(route('notifications.read', $notification->id))->assertJson(['unread_count' => 0]);
        $other = User::factory()->create();
        $this->actingAs($other)->patchJson(route('notifications.read', $notification->id))->assertNotFound();
    }
}
