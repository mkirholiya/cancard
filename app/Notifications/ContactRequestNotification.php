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
        $name = $this->details['fullname'] ?? ($this->details['name'] ?? '');
        return (new MailMessage)
            ->subject('New lead from ' . $name)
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
