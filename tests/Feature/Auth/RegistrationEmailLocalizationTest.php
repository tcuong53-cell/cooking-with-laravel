<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationEmailLocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dutch_registration_sends_dutch_verification_email()
    {
        Notification::fake();
        $this->app->setLocale('nl');

        $this->post('/nl/registreren', [
            'name' => 'Test User',
            'email' => 'test-nl@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'test-nl@example.com')->first();
        $this->assertNotNull($user);

        Notification::assertSentTo($user, VerifyEmail::class, function ($notification, $channels) use ($user) {
            $mail = $notification->toMail($user);
            $this->assertEquals('Verifieer je e-mailadres', $mail->subject);
            $this->assertStringContainsString('Klik op de knop hieronder om je e-mailadres te verifiëren.', $mail->introLines[0]);
            $this->assertStringContainsString('Deze link voor e-mailverificatie verloopt over', $mail->outroLines[0]);
            $this->assertStringContainsString('Als je geen account hebt aangemaakt, is geen verdere actie vereist.', $mail->outroLines[1]);
            $this->assertEquals('Verifieer je e-mailadres', $mail->actionText);

            return true;
        });
    }

    public function test_english_registration_sends_english_verification_email()
    {
        Notification::fake();
        $this->app->setLocale('en');

        $this->post('/en/register', [
            'name' => 'Test User',
            'email' => 'test-en@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'test-en@example.com')->first();
        $this->assertNotNull($user);

        Notification::assertSentTo($user, VerifyEmail::class, function ($notification, $channels) use ($user) {
            $mail = $notification->toMail($user);
            $this->assertEquals('Verify Email Address', $mail->subject);
            $this->assertStringContainsString('Please click the button below to verify your email address.', $mail->introLines[0]);
            $this->assertStringContainsString('This email verification link will expire in', $mail->outroLines[0]);
            $this->assertStringContainsString('If you did not create an account, no further action is required.', $mail->outroLines[1]);
            $this->assertEquals('Verify Email Address', $mail->actionText);

            return true;
        });
    }
}