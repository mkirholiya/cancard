<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationOTPMail extends Mailable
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
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Your Account Registration Verification Code - ' . $appName;

        $rendered = EmailTemplateService::render('registration_otp', [
            'otp'           => $this->otp,
            'valid_minutes' => '10',
            'app_name'      => $appName,
        ], $defaultSubject);

        // Use dynamic template only if it's active and has content
        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        // Default to markdown template for better formatting
        return $this->subject($defaultSubject)->markdown('emails.registration-otp');
    }
}
