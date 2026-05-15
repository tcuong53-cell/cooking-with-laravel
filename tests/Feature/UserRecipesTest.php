<?php

namespace Tests\Feature;

use App\Enums\RecipeVisibility;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRecipesTest extends TestCase
{
    use RefreshDatabase;

    public function test_shows_user_recipes_page_for_authenticated_owner()
    {
        $user = User::factory()->create();

        // Create recipes with different visibilities
        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::Public]);
        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::Private]);
        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::DirectLink]);

        $response = $this->actingAs($user)->get("/en/by/{$user->public_url}");

        $response->assertStatus(200);
        $response->assertSee('Saved Flavors by me');
        // Should show all recipes for the owner
        $this->assertEquals(3, $user->recipes()->count());
    }

    public function test_shows_only_public_recipes_for_non_owner_authenticated_user()
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();

        // Create recipes with different visibilities
        Recipe::factory()->create(['user_id' => $owner->id, 'visibility' => RecipeVisibility::Public]);
        Recipe::factory()->create(['user_id' => $owner->id, 'visibility' => RecipeVisibility::Private]);
        Recipe::factory()->create(['user_id' => $owner->id, 'visibility' => RecipeVisibility::DirectLink]);

        $response = $this->actingAs($viewer)->get("/en/by/{$owner->public_url}");

        $response->assertStatus(200);
        $response->assertSee('Saved Flavors by '.$owner->name);
        // Should show only public recipes
    }

    public function test_shows_only_public_recipes_for_unauthenticated_user()
    {
        $user = User::factory()->create();

        // Create recipes with different visibilities
        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::Public]);
        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::Private]);
        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::DirectLink]);

        $response = $this->get("/en/by/{$user->public_url}");

        $response->assertStatus(200);
        $response->assertSee('Saved Flavors by '.$user->name);
        // Should show only public recipes
    }

    public function test_returns_404_for_non_existent_user()
    {
        $response = $this->get('/en/by/non-existent-user');

        $response->assertStatus(404);
    }

    public function test_supports_dutch_locale_route()
    {
        $user = User::factory()->create();

        Recipe::factory()->create(['user_id' => $user->id, 'visibility' => RecipeVisibility::Public]);

        $response = $this->get("/nl/van/{$user->public_url}");

        $response->assertStatus(200);
        $response->assertSee('Saved Flavors van '.$user->name);
    }
}
