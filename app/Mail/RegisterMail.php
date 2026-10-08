<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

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
        $name = $this->details['name'] ?? 'Customer';
        $appName = config('app.name', 'Cancard');

        if (($this->details['sendtocustomer'] ?? 0) == 1) {
            $defaultSubject = "Your Registration Request Has Been Received - {$appName}";

            $rendered = EmailTemplateService::render('customer_registration', [
                'customer_name'     => $name,
                'user_name'         => $name,
                'customer_id'       => $this->details['customer_id'] ?? 'N/A',
                'customer_email'    => $this->details['email'] ?? '',
                'phone'             => $this->details['phoneno'] ?? 'N/A',
                'company'           => $this->details['company'] ?? 'N/A',
                'post_title'        => $this->details['posttitle'] ?? 'N/A',
                'corporate_address' => $this->details['corporateaddress'] ?? 'N/A',
                'app_name'          => $appName,
            ], $defaultSubject);

            if ($rendered['is_active'] && !empty($rendered['content'])) {
                return $this->subject($rendered['subject'])
                            ->view('emails.dynamic', [
                                'subject' => $rendered['subject'],
                                'content' => $rendered['content'],
                            ]);
            }

            return $this->subject($defaultSubject)->markdown('emails.customerregistration')->with('data', $this->details);
        } else {
            $defaultSubject = 'New Registration Request From ' . $name;

            $rendered = EmailTemplateService::render('admin_new_customer', [
                'customer_name'     => $name,
                'user_name'         => $name,
                'customer_id'       => $this->details['customer_id'] ?? 'N/A',
                'customer_email'    => $this->details['email'] ?? '',
                'phone'             => $this->details['phoneno'] ?? 'N/A',
                'company'           => $this->details['company'] ?? 'N/A',
                'post_title'        => $this->details['posttitle'] ?? 'N/A',
                'corporate_address' => $this->details['corporateaddress'] ?? 'N/A',
                'admin_review_url'  => url('/admin/customer/lists'),
                'app_name'          => $appName,
            ], $defaultSubject);

            if ($rendered['is_active'] && !empty($rendered['content'])) {
                return $this->subject($rendered['subject'])
                            ->view('emails.dynamic', [
                                'subject' => $rendered['subject'],
                                'content' => $rendered['content'],
                            ]);
            }

            return $this->subject($defaultSubject)->markdown('emails.newcustomer')->with('data', $this->details);
        }
    }
}
