<?php

namespace App\Notifications;

use App\Mail\CustomerWelcomeMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CustomerWelcomeNotification extends Notification
{
    use Queueable;

    public User $user;
    public string $temporaryPassword;
    public int $expiryDays;

    public function __construct(User $user, string $temporaryPassword, int $expiryDays = 30)
    {
        $this->user = $user;
        $this->temporaryPassword = $temporaryPassword;
        $this->expiryDays = $expiryDays;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new CustomerWelcomeMail($this->user, $this->temporaryPassword, $this->expiryDays))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
