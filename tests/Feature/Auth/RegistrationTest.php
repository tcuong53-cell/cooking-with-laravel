<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\Admin\NewWaitinglistSignup;
use App\Notifications\WaitinglistConfirmation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered()
    {
        $response = $this->get('/en/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_for_waitinglist()
    {
        Notification::fake();

        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->post('/en/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect('/en/register');
        $response->assertSessionHas('status', __('auth.waitinglist_registration_successful'));

        $user = User::where('email', 'test@example.com')->first();

        Notification::assertSentTo($user, WaitinglistConfirmation::class);
        Notification::assertSentTo($admin, NewWaitinglistSignup::class, function ($notification) use ($user) {
            return $notification->user->id === $user->id;
        });
    }
}
