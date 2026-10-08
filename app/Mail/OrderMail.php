<?php

namespace App\Mail;

use App\Services\EmailTemplateService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    /**
     * Create a new message instance.
     *
     * @param array $details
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
        $order = $this->details['order'];
        $orderno = $order->orderno;
        $fullname = trim(($order->bfirstname ?? '') . ' ' . ($order->blastname ?? ''));
        $appName = config('app.name', 'Cancard');
        $totalFormatted = '$' . number_format($order->totalamount ?? 0, 2) . ' ' . strtoupper($order->currency ?? 'CAD');

        $orderitems = $this->details['orderitems'] ?? [];
        $orderpaymentdetail = $this->details['orderpaymentdetail'] ?? null;

        $orderNotesHtml = EmailTemplateService::renderOrderNotes($order);
        $itemsTable = EmailTemplateService::renderOrderItemsTable($orderitems);
        $totalsTable = EmailTemplateService::renderOrderTotalsTable($order, $orderpaymentdetail);
        $addressesTable = EmailTemplateService::renderOrderAddressesTable($order);

        if ($this->details['sendtocustomer'] == 1) {
            $defaultSubject = "Your {$appName} order {$orderno} has been received";

            $rendered = EmailTemplateService::render('order_confirmation', [
                'customer_name'         => $fullname,
                'user_name'             => $fullname,
                'customer_email'        => $order->email ?? '',
                'order_number'          => $orderno,
                'order_no'              => $orderno,
                'order_date'            => $order->order_date ?? now()->toDateString(),
                'order_total'           => $totalFormatted,
                'payment_method'        => $order->payment_type ?? 'Credit Card',
                'order_notes_html'      => $orderNotesHtml,
                'order_items_table'     => $itemsTable,
                'order_totals_table'    => $totalsTable,
                'order_addresses_table' => $addressesTable,
                'order_view_url'        => isset($order->id) ? route('orderdetail', $order->id) : url('/'),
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
                        ->markdown('emails.customerorder')
                        ->with('data', $this->details);
        } else {
            $defaultSubject = 'Order ' . $orderno . ' Request From ' . $fullname;

            $companyLine = !empty($order->companyname) ? '<p style="margin: 0 0 4px 0;"><strong>Company:</strong> ' . htmlspecialchars($order->companyname) . '</p>' : '';

            $rendered = EmailTemplateService::render('admin_order_notification', [
                'customer_name'         => $fullname,
                'user_name'             => $fullname,
                'customer_email'        => $order->email ?? '',
                'customer_phone'        => $order->phone ?? 'N/A',
                'company_line'          => $companyLine,
                'order_number'          => $orderno,
                'order_no'              => $orderno,
                'order_date'            => $order->order_date ?? now()->toDateString(),
                'order_total'           => $totalFormatted,
                'payment_method'        => $order->payment_type ?? 'N/A',
                'po_number'             => $order->purchaseno ?: 'N/A',
                'order_notes_html'      => $orderNotesHtml,
                'order_items_table'     => $itemsTable,
                'order_totals_table'    => $totalsTable,
                'order_addresses_table' => $addressesTable,
                'admin_order_url'       => isset($order->id) ? url('/admin/orderdetail/' . $order->id) : url('/admin/orders'),
                'app_name'              => $appName,
            ], $defaultSubject);

            if ($rendered['is_active'] && !empty($rendered['content'])) {
                $mail = $this->subject($rendered['subject'])
                             ->view('emails.dynamic', [
                                 'subject' => $rendered['subject'],
                                 'content' => $rendered['content'],
                             ]);
            } else {
                $mail = $this->subject($defaultSubject)
                             ->markdown('emails.adminorder')
                             ->with('data', $this->details);
            }

            // Attach purchase order document if exists and payment type is Purchase Order
            if (isset($order->purchasedoc) &&
               $order->purchasedoc != '' &&
               $order->payment_type == 'Purchase Order' &&
               file_exists(public_path('storage/uploads/orders/' . $order->purchasedoc))) {
                $mail->attach(public_path('storage/uploads/orders/' . $order->purchasedoc));
            }

            return $mail;
        }
    }
}
