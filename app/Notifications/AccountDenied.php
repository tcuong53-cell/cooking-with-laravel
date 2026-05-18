<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class AccountDenied extends Notification
{
    public function __construct(public string $reason) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(Lang::get('auth.emails.account_denied.subject', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.account_denied.line_1', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.account_denied.line_2', ['reason' => $this->reason]))
            ->line(Lang::get('auth.emails.account_denied.line_3'));
    }
}
