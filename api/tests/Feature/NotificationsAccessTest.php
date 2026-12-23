<?php

namespace Tests\Feature;

use App\Models\Notifications;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationsAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_their_notification(): void
    {
        $user = User::factory()->create();
        $notification = Notifications::factory()->create([
            'user_id' => $user->id,
            'todo_list_id' => \App\Models\TodoList::factory()->create(['owner_id' => $user->id])->id,
            'is_read' => false,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/notifications/' . $notification->id)
            ->assertOk()
            ->assertJsonPath('id', $notification->id);
    }

    public function test_non_owner_cannot_view_someone_elses_notification(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $notification = Notifications::factory()->create([
            'user_id' => $owner->id,
            'todo_list_id' => \App\Models\TodoList::factory()->create(['owner_id' => $owner->id])->id,
            'is_read' => false,
        ]);

        $this->actingAs($otherUser, 'sanctum')
            ->getJson('/api/v1/notifications/' . $notification->id)
            ->assertForbidden();
    }

    public function test_owner_can_mark_their_notification_as_read(): void
    {
        $user = User::factory()->create();
        $notification = Notifications::factory()->create([
            'user_id' => $user->id,
            'todo_list_id' => \App\Models\TodoList::factory()->create(['owner_id' => $user->id])->id,
            'is_read' => false,
        ]);

        $this->actingAs($user, 'sanctum')
            ->patchJson('/api/v1/notifications/' . $notification->id . '/read')
            ->assertOk();

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'is_read' => true,
        ]);
    }

    public function test_non_owner_cannot_mark_someone_elses_notification_as_read(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $notification = Notifications::factory()->create([
            'user_id' => $owner->id,
            'todo_list_id' => \App\Models\TodoList::factory()->create(['owner_id' => $owner->id])->id,
            'is_read' => false,
        ]);

        $this->actingAs($otherUser, 'sanctum')
            ->patchJson('/api/v1/notifications/' . $notification->id . '/read')
            ->assertForbidden();
    }
}
