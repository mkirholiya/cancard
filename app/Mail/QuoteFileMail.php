<?php

namespace App\Mail;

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
        $email = $this->subject('Your Quote ' . $this->quote->quoteno . ' - ' . config('app.name'))
                     ->markdown('emails.quote-file');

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
