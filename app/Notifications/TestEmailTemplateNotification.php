<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestEmailTemplateNotification extends Notification
{
    use Queueable;

    public string $subject;
    public string $html;

    public function __construct(string $subject, string $html)
    {
        $this->subject = $subject;
        $this->html = $html;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->view('emails.raw_html', ['html' => $this->html]);
    }
}
