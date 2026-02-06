<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class ServiceMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $details;
    /**
     * Create a new message instance.
     *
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
       // print_r($this->details);exit;
        $subject='Contact Request From '.$this->details['fullname'];

        $mail = $this->subject($subject)->markdown('emails.servicerequest')->with('data',$this->details);

        if (!empty($this->details['product_image_path'])) {
            $mail->attach(storage_path('app/public/'.$this->details['product_image_path']));
        }

        return $mail;
    }
}
