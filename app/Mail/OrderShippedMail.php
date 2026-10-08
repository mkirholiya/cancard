<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderShippedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $appName = config('app.name', 'Cancard');
        $defaultSubject = 'Your Order #' . $this->order->orderno . ' Has Been Shipped - ' . $appName;

        $customerName = trim(($this->order->bfirstname ?? '') . ' ' . ($this->order->blastname ?? ''));
        $shippingName = trim(($this->order->sfirstname ?? '') . ' ' . ($this->order->slastname ?? ''));
        if (empty($shippingName)) {
            $shippingName = $customerName;
        }

        $shippingLines = array_filter([
            $shippingName,
            $this->order->sstreetaddress1 ?? '',
            $this->order->sstreetaddress2 ?? '',
            trim(($this->order->scity ? $this->order->scity . ', ' : '') . ($this->order->spostcode ?? '')),
            $this->order->scountry ?? '',
        ]);
        $shippingAddressHtml = implode('<br>', array_map('htmlspecialchars', $shippingLines));

        $trackingInfoHtml = '';
        if (!empty($this->order->trackingno)) {
            $trackingInfoHtml = '<div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e2e8f0;"><strong>Tracking Information:</strong><ul style="margin: 4px 0 0 18px; padding: 0; line-height: 1.6;"><li><strong>Tracking Number:</strong> ' . htmlspecialchars($this->order->trackingno) . '</li><li><strong>Ship Via:</strong> ' . htmlspecialchars($this->order->ship_via ?? 'Standard Shipping') . '</li></ul></div>';
        }

        $totalFormatted = '$' . number_format($this->order->totalamount ?? 0, 2) . ' ' . strtoupper($this->order->currency ?? 'CAD');

        $rendered = EmailTemplateService::render('order_shipped', [
            'customer_name'         => $customerName,
            'user_name'             => $customerName,
            'order_number'          => $this->order->orderno,
            'order_no'              => $this->order->orderno,
            'tracking_number'       => $this->order->trackingno ?: 'Pending courier scan',
            'carrier_name'          => $this->order->ship_via ?: 'Standard Shipping',
            'order_date'            => $this->order->order_date ?? now()->toDateString(),
            'order_total'           => $totalFormatted,
            'shipping_address'      => implode(', ', $shippingLines),
            'shipping_address_html' => $shippingAddressHtml,
            'tracking_info_html'    => $trackingInfoHtml,
            'order_view_url'        => isset($this->order->id) ? route('orderdetail', $this->order->id) : url('/'),
            'app_name'              => $appName,
        ], $defaultSubject);

        if ($rendered['is_active'] && !empty($rendered['content'])) {
            return $this->subject($rendered['subject'])
                        ->view('emails.dynamic', [
                            'subject' => $rendered['subject'],
                            'content' => $rendered['content'],
                        ]);
        }

        return $this->subject($defaultSubject)
                    ->markdown('emails.order-shipped')
                    ->with('order', $this->order);
    }
}
