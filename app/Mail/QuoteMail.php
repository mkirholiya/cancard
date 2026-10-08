<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuoteMail extends Mailable implements ShouldQueue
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
        $quoteno = $this->details['quoteno'];
        $customerName = trim(($this->details['firstname'] ?? '') . ' ' . ($this->details['lastname'] ?? ''));
        $appName = config('app.name', 'Cancard');
        $quoteItemsTable = EmailTemplateService::renderQuoteItemsTable($this->details['quoteitems'] ?? []);
        $commentFormatted = nl2br(e($this->details['comment'] ?? ''));

        if ($this->details['sendtocustomer'] == 1) {
            $defaultSubject = "Quote Request {$quoteno} Received - {$appName}";

            $rendered = EmailTemplateService::render('quote_request', [
                'customer_name'     => $customerName,
                'user_name'         => $customerName,
                'quote_id'          => $quoteno,
                'quote_no'          => $quoteno,
                'company_name'      => $this->details['company_name'] ?? 'N/A',
                'customer_email'    => $this->details['email'] ?? '',
                'phone'             => $this->details['phone'] ?? ($this->details['phoneno'] ?? 'N/A'),
                'customer_message'  => $commentFormatted,
                'quote_items_table' => $quoteItemsTable,
                'quote_date'        => now()->toFormattedDateString(),
                'app_name'          => $appName,
            ], $defaultSubject);

            if ($rendered['is_active'] && !empty($rendered['content'])) {
                return $this->subject($rendered['subject'])
                            ->view('emails.dynamic', [
                                'subject' => $rendered['subject'],
                                'content' => $rendered['content'],
                            ]);
            }

            return $this->subject($defaultSubject)->markdown('emails.customerquoterequest')->with('data', $this->details);
        } else {
            $defaultSubject = "New Quote Request {$quoteno} from {$customerName}";

            $rendered = EmailTemplateService::render('admin_quote_notification', [
                'quote_id'          => $quoteno,
                'quote_no'          => $quoteno,
                'customer_name'     => $customerName,
                'user_name'         => $customerName,
                'company_name'      => $this->details['company_name'] ?? 'N/A',
                'customer_email'    => $this->details['email'] ?? '',
                'phone'             => $this->details['phone'] ?? ($this->details['phoneno'] ?? 'N/A'),
                'customer_message'  => $commentFormatted,
                'quote_items_table' => $quoteItemsTable,
                'admin_quote_url'   => isset($this->details['id']) ? url('/admin/quotedetail/' . $this->details['id']) : url('/admin/myquotes'),
                'app_name'          => $appName,
            ], $defaultSubject);

            if ($rendered['is_active'] && !empty($rendered['content'])) {
                return $this->subject($rendered['subject'])
                            ->view('emails.dynamic', [
                                'subject' => $rendered['subject'],
                                'content' => $rendered['content'],
                            ]);
            }

            return $this->subject($defaultSubject)->markdown('emails.quoterequest')->with('data', $this->details);
        }
    }
}
