<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());

        Paginator::defaultView('pagination::default');
        Paginator::defaultSimpleView('pagination::simple-default');

        VerifyEmail::createUrlUsing(function ($notifiable) {
            return URL::temporarySignedRoute(
                'verification.verify.'.app()->getLocale(),
                now()->addMinutes(config('auth.verification.expire', 60)),
                [
                    'id' => $notifiable->getKey(),
                    'hash' => sha1($notifiable->getEmailForVerification()),
                    'locale' => app()->getLocale(),
                ]
            );
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            return (new MailMessage)
                ->subject(Lang::get('auth.emails.verify_email.subject'))
                ->line(Lang::get('auth.emails.verify_email.line_1'))
                ->action(Lang::get('auth.emails.verify_email.action'), $url)
                ->line(Lang::get('auth.emails.verify_email.line_2', ['count' => config('auth.verification.expire', 60)]))
                ->line(Lang::get('auth.emails.verify_email.line_3'))
                ->markdown('emails.verify-email', [
                    'url' => $url,
                    'user' => $notifiable,
                ]);
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = route('password.reset.'.app()->getLocale(), [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);

            return (new MailMessage)
                ->subject(Lang::get('auth.emails.reset_password.subject'))
                ->line(Lang::get('auth.emails.reset_password.line_1'))
                ->action(Lang::get('auth.emails.reset_password.action'), $url)
                ->line(Lang::get('auth.emails.reset_password.line_2', ['count' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire')]))
                ->line(Lang::get('auth.emails.reset_password.line_3'));
        });
    }
}
