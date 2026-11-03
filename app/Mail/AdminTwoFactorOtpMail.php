<?php

namespace App\Mail;

use App\Models\Admin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminTwoFactorOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The 6-digit OTP code.
     *
     * @var string
     */
    public $otp;

    /**
     * The Admin instance.
     *
     * @var \App\Models\Admin|null
     */
    public $admin;

    /**
     * Create a new message instance.
     *
     * @param string $otp
     * @param \App\Models\Admin|null $admin
     * @return void
     */
    public function __construct($otp, $admin = null)
    {
        $this->otp = $otp;
        $this->admin = $admin;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $subject = 'Your Two-Factor Authentication Code - ' . $appName . ' Admin';

        return $this->subject($subject)
                    ->markdown('emails.admin-two-factor-otp', [
                        'otp' => $this->otp,
                        'admin' => $this->admin,
                        'appName' => $appName,
                    ]);
    }
}
