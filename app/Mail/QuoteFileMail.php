<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class QuoteFileMail extends Mailable
{
    use Queueable, SerializesModels;

    public $quote;
    public $items;
    public $customMessage;
    public $filePaths;
    public $quoteNumber;

    /**
     * Create a new message instance.
     *
     * @param array $details
     * @return void
     */
    public function __construct($details)
    {
        $this->quote = $details['quote'];
        $this->items = $details['items'] ?? [];
        $this->customMessage = $details['message'] ?? '';
        $this->filePaths = $details['file_paths'] ?? [];
        $this->quoteNumber = $details['quote_number'] ?? '';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Your Quote ' . $this->quote->quoteno . ' - ' . $appName;
        $customerName = trim(($this->quote->firstname ?? '') . ' ' . ($this->quote->lastname ?? ''));

        $salutationName = !empty($this->quote->firstname) ? $this->quote->firstname : $customerName;

        $rendered = EmailTemplateService::render('quote_file_customer', [
            'customer_name'  => $salutationName,
            'user_name'      => $customerName,
            'quote_id'       => $this->quote->quoteno,
            'quote_no'       => $this->quote->quoteno,
            'custom_message' => $this->customMessage ?: 'Your quote is attached for review.',
            'app_name'       => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            $email = $this->subject($rendered['subject'])
                          ->view('emails.dynamic', [
                              'subject' => $rendered['subject'],
                              'content' => $rendered['content'],
                          ]);
        } else {
            $email = $this->subject($defaultSubject)
                          ->markdown('emails.quote-file');
        }

        // Attach multiple quote files if they exist
        foreach ($this->filePaths as $index => $filePath) {
            $fullPath = storage_path('app/public/' . $filePath);
            if (file_exists($fullPath)) {
                $fileName = 'Quote_' . $this->quote->quoteno . '_' . ($index + 1) . '.pdf';
                $email->attach($fullPath, [
                    'as' => $fileName,
                    'mime' => 'application/pdf',
                ]);
            }
        }

        return $email;
    }
}
