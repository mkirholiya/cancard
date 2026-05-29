<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected array $details;

    public function __construct(array $details)
    {
        $this->details = $details;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Contact Request From ' . ($this->details['fullname'] ?? ''))
            ->markdown('emails.contactrequest', ['data' => $this->details]);
    }

    public function toArray($notifiable)
    {
        return [
            'fullname' => $this->details['fullname'] ?? null,
            'email' => $this->details['email'] ?? null,
            'phoneno' => $this->details['phoneno'] ?? null,
            'message' => $this->details['comment'] ?? null,
        ];
    }
}
