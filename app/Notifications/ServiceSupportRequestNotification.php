<?php

namespace App\Notifications;

use App\Mail\ServiceMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceSupportRequestNotification extends Notification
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
        return (new ServiceMail($this->details))
            ->mailer('service')
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
