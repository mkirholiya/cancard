<?php

namespace App\Notifications;

use App\Mail\POMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class POOrderNotification extends Notification
{
    use Queueable;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new POMail($this->details))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
