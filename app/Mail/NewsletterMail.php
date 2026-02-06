<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $email;
    public $fullname;
    public $company;
    public $phoneno;
    public $posttitle;
    public $corporateaddress;

    /**
     * Create a new message instance.
     *
     * @param array $details
     * @return void
     */
    public function __construct($details)
    {
        $this->email = $details['email'] ?? '';
        $this->fullname = $details['fullname'] ?? '';
        $this->company = $details['company'] ?? '';
        $this->phoneno = $details['phoneno'] ?? '';
        $this->posttitle = $details['posttitle'] ?? '';
        $this->corporateaddress = $details['corporateaddress'] ?? '';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('New Newsletter Subscription - ' . config('app.name'))
                    ->markdown('emails.newsletter-notification');
    }
}
