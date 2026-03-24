<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Refund;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RefundMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order  $order;
    public Refund $refund;
    public bool   $sendToCustomer;

    public function __construct(Order $order, Refund $refund, bool $sendToCustomer = true)
    {
        $this->order          = $order;
        $this->refund         = $refund;
        $this->sendToCustomer = $sendToCustomer;
    }

    public function build(): self
    {
        $subject = $this->sendToCustomer
            ? 'Refund Processed for Order ' . $this->order->orderno
            : 'Refund Issued – Order ' . $this->order->orderno;

        return $this->subject($subject)
            ->markdown('emails.refund')
            ->with([
                'order'          => $this->order,
                'refund'         => $this->refund,
                'sendToCustomer' => $this->sendToCustomer,
            ]);
    }
}
