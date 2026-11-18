<?php

namespace App\Notifications;

use App\Mail\QuoteMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class QuoteSubmittedMailNotification extends Notification implements ShouldQueue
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
        return (new QuoteMail($this->details))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
