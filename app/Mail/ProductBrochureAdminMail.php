<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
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
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'New Brochure Request: ' . $this->product->productname . ' - ' . $this->name;

        $rendered = EmailTemplateService::render('product_brochure_admin', [
            'customer_name'  => $this->name,
            'user_name'      => $this->name,
            'customer_email' => $this->email,
            'phone'          => $this->contact_no ?? 'N/A',
            'company_name'   => $this->company_name ?? 'N/A',
            'product_name'   => $this->product->productname,
            'language'       => $this->lang == 'en' ? 'English' : 'French',
            'product_url'    => route('productdetail', $this->product->slug),
            'app_name'       => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
                    ->markdown('emails.brochure_admin');
    }
}
