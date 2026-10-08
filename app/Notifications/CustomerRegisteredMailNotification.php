<?php

namespace App\Notifications;

use App\Mail\RegisterMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CustomerRegisteredMailNotification extends Notification
{
    use Queueable;

    public array $details;

    public function __construct(array $details)
    {
        $this->details = $details;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new RegisterMail($this->details))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
