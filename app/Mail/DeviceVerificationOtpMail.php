<?php

namespace App\Mail;

use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DeviceVerificationOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $user;
    public $device;

    /**
     * Create a new message instance.
     *
     * @param string $otp
     * @param User $user
     * @param UserDevice $device
     * @return void
     */
    public function __construct(string $otp, User $user, UserDevice $device)
    {
        $this->otp = $otp;
        $this->user = $user;
        $this->device = $device;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Action Required: Verification Code for New Device - ' . config('app.name');

        return $this->subject($subject)
            ->markdown('emails.device-otp-verification', [
                'otp' => $this->otp,
                'user' => $this->user,
                'device' => $this->device,
            ]);
    }
}
