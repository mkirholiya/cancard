<?php

namespace App\Notifications;

use App\Mail\DeviceVerificationOtpMail;
use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DeviceVerificationOtpNotification extends Notification
{
    use Queueable;

    public string $otp;
    public User $user;
    public UserDevice $device;

    public function __construct(string $otp, User $user, UserDevice $device)
    {
        $this->otp = $otp;
        $this->user = $user;
        $this->device = $device;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new DeviceVerificationOtpMail($this->otp, $this->user, $this->device))
            ->to($notifiable->email ?? $notifiable->routes['mail'] ?? null);
    }
}
