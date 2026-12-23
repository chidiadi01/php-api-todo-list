<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsersAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_all_users(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        User::factory()->count(3)->create();

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/users')
            ->assertOk()
            ->assertJsonCount(4);
    }

    public function test_non_admin_cannot_list_all_users(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/users')
            ->assertForbidden();
    }

    public function test_admin_can_create_user_via_store(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/users')
            ->assertOk();
    }

    public function test_non_admin_cannot_create_user_via_store(): void
    {
        $user = User::factory()->create([
            'is_admin' => false,
        ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/users')
            ->assertForbidden();
    }

    public function test_admin_can_view_any_user(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $target = User::factory()->create(['is_admin' => false]);

        $this->actingAs($admin, 'sanctum')
            ->getJson('/api/v1/users/' . $target->id)
            ->assertOk()
            ->assertJsonPath('id', $target->id);
    }

    public function test_user_can_view_own_profile(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/users/' . $user->id)
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }

    public function test_user_cannot_view_another_profile(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $otherUser = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/users/' . $otherUser->id)
            ->assertForbidden();
    }

    public function test_admin_can_update_any_user(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $target = User::factory()->create([
            'name' => 'Before',
            'is_admin' => false,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->patchJson('/api/v1/users/' . $target->id, [
                'name' => 'After',
                'is_admin' => true,
            ])
            ->assertOk()
            ->assertJsonPath('name', 'After')
            ->assertJsonPath('is_admin', true);
    }

    public function test_user_can_update_own_profile(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'sanctum')
            ->patchJson('/api/v1/users/' . $user->id, [
                'name' => 'My Updated Name',
            ])
            ->assertOk()
            ->assertJsonPath('name', 'My Updated Name');
    }

    public function test_user_cannot_update_another_profile(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $otherUser = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'sanctum')
            ->patchJson('/api/v1/users/' . $otherUser->id, [
                'name' => 'Not Allowed',
            ])
            ->assertForbidden();
    }

    public function test_non_admin_cannot_change_admin_flag(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $target = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'sanctum')
            ->patchJson('/api/v1/users/' . $target->id, [
                'is_admin' => true,
            ])
            ->assertForbidden();
    }
}
