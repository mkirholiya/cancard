<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ServiceOTPVerificationMail extends Mailable
{
    use SerializesModels;

    public $otp;

    /**
     * Create a new message instance.
     *
     * @param string $otp
     * @return void
     */
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $fromAddress = config('mail.service_email', config('mail.mailers.service.from.address', config('mail.from.address')));
        $fromName = config('mail.mailers.service.from.name', config('mail.from.name'));
        $this->from($fromAddress, $fromName);

        $subject = 'Your OTP for Cancard Service Portal Verification';
        return $this->subject($subject)->markdown('emails.service-otp')->with('otp', $this->otp);
    }
}
