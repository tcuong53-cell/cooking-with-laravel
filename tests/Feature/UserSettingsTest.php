<?php
 
namespace Tests\Feature;
 
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
 
class UserSettingsTest extends TestCase
{
    use RefreshDatabase;
 
    public function test_admin_can_view_user_settings()
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();
        $admin = $admin->fresh();

        $user = User::factory()->create();
 
        $response = $this->actingAs($admin)->get("/en/users/{$user->id}/settings");
 
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Settings')
            ->has('user', fn ($page) => $page
                ->where('id', $user->id)
                ->where('name', $user->name)
            )
            ->where('public_url', $user->public_url)
        );
    }
 
    public function test_admin_can_update_user_settings()
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();
        $admin = $admin->fresh();

        $user = User::factory()->create(['public_url' => 'old-url']);
 
        $response = $this->actingAs($admin)->patch("/en/users/{$user->id}/settings", [
            'public_url' => 'new-url',
            'default_language' => 'en',
            'default_visibility' => 'public',
        ]);
 
        $response->assertRedirect("/en/users/{$user->id}/settings");
        $this->assertEquals('new-url', $user->fresh()->public_url);
    }
 
    public function test_non_admin_cannot_view_other_user_settings()
    {
        $user1 = User::factory()->create();
        $user1->is_admin = false;
        $user1->save();
        $user1 = $user1->fresh();

        $user2 = User::factory()->create();
 
        $response = $this->actingAs($user1)->get("/en/users/{$user2->id}/settings");
 
        $response->assertStatus(403);
    }
 
    public function test_user_can_view_their_own_settings()
    {
        $user = User::factory()->create();
 
        $response = $this->actingAs($user)->get("/en/users/settings");
 
        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Settings')
            ->where('user', null)
            ->where('public_url', $user->public_url)
        );
    }
}
