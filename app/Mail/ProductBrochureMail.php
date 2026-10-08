<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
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
    public $contact_no;
    public $company_name;
    public $lang;
    public $filePath;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\Product  $product
     * @param  string  $name
     * @param  string  $lang
     * @param  string  $filePath
     * @param  string|null  $contact_no
     * @param  string|null  $company_name
     * @return void
     */
    public function __construct($product, $name, $lang, $filePath, $contact_no = null, $company_name = null)
    {
        $this->product = $product;
        $this->name = $name;
        $this->lang = $lang;
        $this->filePath = $filePath;
        $this->contact_no = $contact_no;
        $this->company_name = $company_name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Your Requested Brochure: ' . $this->product->productname . ' - ' . $appName;

        $rendered = EmailTemplateService::render('product_brochure', [
            'customer_name' => $this->name,
            'user_name'     => $this->name,
            'product_name'  => $this->product->productname,
            'language'      => $this->lang == 'en' ? 'English' : 'French',
            'product_url'   => route('productdetail', $this->product->slug),
            'app_name'      => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            $email = $this->subject($rendered['subject'])
                          ->view('emails.dynamic', [
                              'subject' => $rendered['subject'],
                              'content' => $rendered['content'],
                          ]);
        } else {
            $email = $this->subject($defaultSubject)
                          ->markdown('emails.brochure');
        }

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
