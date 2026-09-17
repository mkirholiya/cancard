<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderPaymentLinkMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order  $order;
    public string $paymentLink;

    public function __construct(Order $order, string $paymentLink)
    {
        $this->order       = $order;
        $this->paymentLink = $paymentLink;
    }

    public function build(): self
    {
        return $this->subject('Payment Link for Order ' . $this->order->orderno)
            ->markdown('emails.order-payment-link')
            ->with([
                'order'       => $this->order,
                'paymentLink' => $this->paymentLink,
            ]);
    }
}
