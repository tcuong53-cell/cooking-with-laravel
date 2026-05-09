<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_their_own_profile_edit_page()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get("/en/users/edit");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Edit')
            ->where('id', $user->id)
            ->where('isProfile', true)
        );
    }

    public function test_user_can_update_their_own_profile()
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
        ]);

        $response = $this->actingAs($user)
            ->patch("/en/users/edit", [
                'name' => 'New Name',
                'email' => 'new@example.com',
            ]);

        $response->assertRedirect("/en/users/edit");
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }

    public function test_admin_can_view_other_user_edit_page()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $response = $this->actingAs($admin)
            ->get("/en/users/{$user->id}/edit");

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Edit')
            ->where('id', $user->id)
            ->where('isProfile', false)
        );
    }

    public function test_admin_can_update_other_user()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create([
            'name' => 'Old Name',
        ]);

        $response = $this->actingAs($admin)
            ->patch("/en/users/{$user->id}", [
                'name' => 'Admin Updated Name',
                'email' => $user->email,
            ]);

        $response->assertRedirect("/en/users/{$user->id}/edit");
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Admin Updated Name',
        ]);
    }

    public function test_non_admin_cannot_edit_other_user()
    {
        $user1 = User::factory()->create(['is_admin' => false]);
        $user2 = User::factory()->create();

        $response = $this->actingAs($user1)
            ->get("/en/users/{$user2->id}/edit");

        $response->assertStatus(403);
    }
}
