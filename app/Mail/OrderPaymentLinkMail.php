<?php

namespace App\Mail;

use App\Models\Order;
use App\Services\EmailTemplateService;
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
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Payment Requested for Order #' . $this->order->orderno . ' - ' . $appName;

        $amountDue = '$' . number_format($this->order->totalamount ?? 0, 2) . ' ' . strtoupper($this->order->currency ?? 'CAD');

        $rendered = EmailTemplateService::render('order_payment_link', [
            'customer_name'  => $this->order->bfirstname . ' ' . $this->order->blastname,
            'user_name'      => $this->order->bfirstname . ' ' . $this->order->blastname,
            'order_number'   => $this->order->orderno,
            'order_no'       => $this->order->orderno,
            'po_number'      => $this->order->purchaseno ?: 'N/A',
            'amount_due'     => $amountDue,
            'order_total'    => $amountDue,
            'order_date'     => $this->order->order_date ?? now()->toDateString(),
            'payment_link'   => $this->paymentLink,
            'contact_us_url' => url('/contact-us'),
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
            ->markdown('emails.order-payment-link')
            ->with([
                'order'       => $this->order,
                'paymentLink' => $this->paymentLink,
            ]);
    }
}
