<?php

namespace App\Notifications;

use App\Mail\RegistrationOTPMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class RegistrationOtpNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $otp;

    public function __construct(string $otp)
    {
        $this->otp = $otp;
        $this->connection = 'database';
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new RegistrationOTPMail($this->otp))
            ->mailer('service')
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
