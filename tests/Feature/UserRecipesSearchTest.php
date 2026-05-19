<?php

namespace Tests\Feature;

use App\Enums\RecipeVisibility;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRecipesSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_search_shows_all_recipes_for_authenticated_owner()
    {
        $user = User::factory()->create();

        // Create recipes with different visibilities
        $publicRecipe = Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Public,
        ]);
        $publicRecipe->translations()->create([
            'locale' => 'en',
            'title' => 'Chocolate Recipe',
            'ingredients' => 'chocolate',
            'instructions' => 'Mix',
        ]);

        Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Private,
        ])->translations()->create([
            'locale' => 'en',
            'title' => 'Private Recipe',
            'ingredients' => 'secret',
            'instructions' => 'secret',
        ]);

        Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::DirectLink,
        ])->translations()->create([
            'locale' => 'en',
            'title' => 'Direct Recipe',
            'ingredients' => 'direct',
            'instructions' => 'direct',
        ]);

        $response = $this->actingAs($user)->get("/en/by/{$user->public_url}/search?q=chocolate");

        $response->assertStatus(200);
        // Should show all recipes that match search
        $response->assertSee('Chocolate Recipe');
    }

    public function test_user_search_shows_only_public_recipes_for_non_owner_authenticated_user()
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();

        $publicRecipe = Recipe::factory()->create([
            'user_id' => $owner->id,
            'visibility' => RecipeVisibility::Public,
        ]);
        $publicRecipe->translations()->create([
            'locale' => 'en',
            'title' => 'Public Recipe',
            'ingredients' => 'public ingredients',
            'instructions' => 'public instructions',
        ]);

        Recipe::factory()->create([
            'user_id' => $owner->id,
            'visibility' => RecipeVisibility::Private,
        ])->translations()->create([
            'locale' => 'en',
            'title' => 'Private Recipe',
            'ingredients' => 'private ingredients',
            'instructions' => 'private instructions',
        ]);

        $response = $this->actingAs($viewer)->get("/en/by/{$owner->public_url}/search?q=public");

        $response->assertStatus(200);
        $response->assertSee('Public Recipe');
        $response->assertDontSee('Private Recipe');
    }

    public function test_user_search_shows_only_public_recipes_for_unauthenticated_user()
    {
        $user = User::factory()->create();

        $publicRecipe = Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Public,
        ]);
        $publicRecipe->translations()->create([
            'locale' => 'en',
            'title' => 'Public Recipe',
            'ingredients' => 'public ingredients',
            'instructions' => 'public instructions',
        ]);

        Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Private,
        ])->translations()->create([
            'locale' => 'en',
            'title' => 'Private Recipe',
            'ingredients' => 'private ingredients',
            'instructions' => 'private instructions',
        ]);

        $response = $this->get("/en/by/{$user->public_url}/search?q=public");

        $response->assertStatus(200);
        $response->assertSee('Public Recipe');
        $response->assertDontSee('Private Recipe');
    }

    public function test_user_search_returns_404_for_non_existent_user()
    {
        $response = $this->get('/en/by/non-existent-user/search?q=test');

        $response->assertStatus(404);
    }

    public function test_user_search_supports_dutch_locale_route()
    {
        $user = User::factory()->create();

        Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Public,
        ]);

        $response = $this->get("/nl/van/{$user->public_url}/zoeken?q=recipe");

        $response->assertStatus(200);
    }

    public function test_user_search_functionality_works()
    {
        $user = User::factory()->create();

        $matchingRecipe = Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Public,
        ]);
        // Create translation with searchable content
        $matchingRecipe->translations()->create([
            'locale' => 'en',
            'title' => 'Chocolate Cake',
            'ingredients' => 'chocolate, flour, sugar',
            'instructions' => 'Mix and bake',
        ]);

        $nonMatchingRecipe = Recipe::factory()->create([
            'user_id' => $user->id,
            'visibility' => RecipeVisibility::Public,
        ]);
        $nonMatchingRecipe->translations()->create([
            'locale' => 'en',
            'title' => 'Pasta',
            'ingredients' => 'pasta, tomato',
            'instructions' => 'Cook pasta',
        ]);

        $response = $this->get("/en/by/{$user->public_url}/search?q=chocolate");

        $response->assertStatus(200);
        $response->assertSee('Chocolate Cake');
        $response->assertDontSee('Pasta');
    }
}
