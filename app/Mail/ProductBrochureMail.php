<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ProductBrochureMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $product;
    public $name;
    public $lang;
    public $filePath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($product, $name, $lang, $filePath)
    {
        $this->product = $product;
        $this->name = $name;
        $this->lang = $lang;
        $this->filePath = $filePath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Brochure for ' . $this->product->productname;
        
        $email = $this->subject($subject)
                    ->markdown('emails.brochure');

        // Attach the brochure
        if (Storage::disk()->exists($this->filePath)) {
            $fileName = ($this->lang == 'en' ? 'English' : 'French') . '_Brochure_' . $this->product->productname . '.pdf';
            $email->attachFromStorage($this->filePath, $fileName, [
                'mime' => 'application/pdf',
            ]);
        }

        return $email;
    }
}
