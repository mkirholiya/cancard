<?php

namespace App\Notifications;

use App\Mail\NewAccountSetPasswordMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAccountSetPasswordNotification extends Notification
{
    use Queueable;

    public User $user;
    public string $token;

    public function __construct(User $user, string $token)
    {
        $this->user = $user;
        $this->token = $token;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new NewAccountSetPasswordMail($this->user, $this->token))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
