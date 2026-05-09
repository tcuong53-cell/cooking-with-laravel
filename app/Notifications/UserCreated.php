<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class UserCreated extends Notification
{
    /**
     * Token to set the password.
     */
    public string $token;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset.'.app()->getLocale(), [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject(Lang::get('auth.emails.user_created.subject', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.user_created.line_1', ['app' => config('app.name')]))
            ->action(Lang::get('auth.emails.user_created.action'), $url)
            ->line(Lang::get('auth.emails.user_created.line_2', ['count' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire')]))
            ->line(Lang::get('auth.emails.user_created.line_3'));
    }
}
