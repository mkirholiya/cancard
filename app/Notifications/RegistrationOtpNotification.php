<?php

namespace App\Notifications;

use App\Mail\RegistrationOTPMail;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RegistrationOtpNotification extends Notification
{
    use Queueable;

    public string $otp;

    public function __construct(string $otp)
    {
        $this->otp = $otp;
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
