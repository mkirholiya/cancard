<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProductBrochureAdminMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $product;
    public $name;
    public $email;
    public $contact_no;
    public $company_name;
    public $lang;

    /**
     * Create a new message instance.
     *
     * @param  \App\Models\Product  $product
     * @param  string  $name
     * @param  string  $email
     * @param  string|null  $contact_no
     * @param  string|null  $company_name
     * @param  string  $lang
     * @return void
     */
    public function __construct($product, $name, $email, $contact_no, $company_name, $lang)
    {
        $this->product = $product;
        $this->name = $name;
        $this->email = $email;
        $this->contact_no = $contact_no;
        $this->company_name = $company_name;
        $this->lang = $lang;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'New Brochure Request: ' . $this->product->productname;

        return $this->subject($subject)
                    ->markdown('emails.brochure_admin');
    }
}
