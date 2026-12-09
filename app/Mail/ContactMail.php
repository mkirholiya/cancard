<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use SerializesModels;

    public $details;

    /**
     * Create a new message instance.
     *
     * @param array $details
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $name = $this->details['fullname'] ?? ($this->details['name'] ?? 'Visitor');
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'We received your message - ' . $appName;

        $company = trim((string) ($this->details['company'] ?? ''));

        $rendered = EmailTemplateService::render('contact_request', [
            'customer_name'  => $name,
            'user_name'      => $name,
            'company'        => $company !== '' ? $company : 'N/A',
            'customer_email' => $this->details['email'] ?? '',
            'phone'          => $this->details['phoneno'] ?? 'N/A',
            'message'        => $this->details['comment'] ?? '',
            'app_name'       => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)->view('emails.contactrequest', ['data' => $this->details]);
    }
}
