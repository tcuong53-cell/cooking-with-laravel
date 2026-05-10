<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RedirectIfAuthenticatedTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_are_redirected_from_login_to_my_recipes()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/nl/inloggen');

        $response->assertRedirect(route('users.my-recipes.nl'));
    }

    public function test_authenticated_users_are_redirected_from_register_to_my_recipes()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/en/register');

        $response->assertRedirect(route('users.my-recipes.en'));
    }
}
