<?php

namespace App\Notifications;

use App\Mail\QuoteFileMail;
use App\Mail\QuoteFileMailAdmin;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class QuoteFileReadyNotification extends Notification
{
    use Queueable;

    public array $details;
    public bool $isAdmin;

    public function __construct(array $details, bool $isAdmin = false)
    {
        $this->details = $details;
        $this->isAdmin = $isAdmin;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mailable = $this->isAdmin
            ? new QuoteFileMailAdmin($this->details)
            : new QuoteFileMail($this->details);

        return $mailable->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
