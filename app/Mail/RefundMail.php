<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Refund;
use App\Services\EmailTemplateService;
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
        $appName = config('app.name', 'Cancard');
        $customerName = trim($this->order->bfirstname . ' ' . $this->order->blastname);
        $orderTotal = '$' . number_format($this->order->totalamount ?? 0, 2) . ' ' . strtoupper($this->order->currency ?? 'CAD');
        $refundAmount = '$' . number_format($this->refund->amount ?? 0, 2) . ' ' . strtoupper($this->order->currency ?? 'CAD');

        $defaultSubject = $this->sendToCustomer
            ? "Refund Processed for Order #{$this->order->orderno} - {$appName}"
            : "Refund Issued – Order #{$this->order->orderno} ({$customerName})";

        $refundReasonRow = !empty($this->refund->reason) ? '<tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Reason</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;">' . htmlspecialchars($this->refund->reason) . '</td></tr>' : '';
        $refundRefRow = !empty($this->refund->stripe_refund_id) ? '<tr><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0; font-weight: 600;">Reference</td><td style="padding: 8px 12px; border-bottom: 1px solid #e2e8f0;"><code>' . htmlspecialchars($this->refund->stripe_refund_id) . '</code></td></tr>' : '';

        $whatHappensNext = ($this->refund->type === 'offline')
            ? 'Our team will process this refund through your original payment method or as otherwise agreed. Please allow <strong>3–5 business days</strong> for the funds to appear.'
            : 'The refund will be returned to your original payment method. Please allow <strong>5–10 business days</strong> for the funds to appear on your statement, depending on your bank.';

        $rendered = EmailTemplateService::render('refund_processed', [
            'customer_name'        => $customerName,
            'user_name'            => $customerName,
            'order_number'         => $this->order->orderno,
            'order_no'             => $this->order->orderno,
            'order_total'          => $orderTotal,
            'refund_amount'        => $refundAmount,
            'refund_type'          => \App\Models\Refund::TYPES[$this->refund->type] ?? ucfirst($this->refund->type ?? 'Credit Card'),
            'refund_status'        => ucfirst($this->refund->status ?? 'Completed'),
            'refund_date'          => $this->refund->created_at ? $this->refund->created_at->format('F j, Y') : now()->format('F j, Y'),
            'refund_reason_row'    => $refundReasonRow,
            'refund_reference_row' => $refundRefRow,
            'what_happens_next'    => $whatHappensNext,
            'contact_us_url'       => url('/contact-us'),
            'app_name'             => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
            ->markdown('emails.refund')
            ->with([
                'order'          => $this->order,
                'refund'         => $this->refund,
                'sendToCustomer' => $this->sendToCustomer,
            ]);
    }
}
