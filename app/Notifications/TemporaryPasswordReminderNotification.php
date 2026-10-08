<?php

namespace App\Notifications;

use App\Mail\TemporaryPasswordReminderMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TemporaryPasswordReminderNotification extends Notification
{
    use Queueable;

    public User $user;
    public int $daysRemaining;

    /**
     * Create a new notification instance.
     *
     * @param  \App\Models\User  $user
     * @param  int  $daysRemaining
     * @return void
     */
    public function __construct(User $user, int $daysRemaining)
    {
        $this->user = $user;
        $this->daysRemaining = $daysRemaining;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \App\Mail\TemporaryPasswordReminderMail
     */
    public function toMail($notifiable)
    {
        return (new TemporaryPasswordReminderMail($this->user ?? $notifiable, $this->daysRemaining))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
