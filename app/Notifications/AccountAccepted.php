<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class AccountAccepted extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(Lang::get('auth.emails.account_accepted.subject', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.account_accepted.line_1', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.account_accepted.line_2'))
            ->action(Lang::get('auth.emails.account_accepted.action'), route('login.'.app()->getLocale()));
    }
}
