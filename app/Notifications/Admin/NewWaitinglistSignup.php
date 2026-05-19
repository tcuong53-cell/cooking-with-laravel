<?php

namespace App\Notifications\Admin;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class NewWaitinglistSignup extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(public User $user)
    {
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
        return (new MailMessage)
            ->subject(Lang::get('auth.emails.admin_waitinglist_signup.subject', ['app' => config('app.name')]))
            ->line(Lang::get('auth.emails.admin_waitinglist_signup.line_1', ['name' => $this->user->name, 'email' => $this->user->email]))
            ->action(Lang::get('auth.emails.admin_waitinglist_signup.action'), route('admin.waitinglist.index.'.app()->getLocale()))
            ->line(Lang::get('auth.emails.admin_waitinglist_signup.line_2'));
    }
}
