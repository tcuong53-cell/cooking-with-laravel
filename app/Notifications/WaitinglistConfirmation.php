<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class WaitinglistConfirmation extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(Lang::get('auth.emails.waitinglist_confirmation.subject', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.waitinglist_confirmation.line_1', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.waitinglist_confirmation.line_2'))
            ->line(Lang::get('auth.emails.waitinglist_confirmation.line_3'));
    }
}
