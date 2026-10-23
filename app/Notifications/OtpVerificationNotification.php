<?php

namespace App\Notifications;

use App\Mail\OTPVerificationMail;
use Illuminate\Notifications\Notification;

class OtpVerificationNotification extends Notification
{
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
        return (new OTPVerificationMail($this->otp))
            ->mailer('service')
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
