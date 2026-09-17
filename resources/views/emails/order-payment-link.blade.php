@component('mail::message')
# Payment Request for Order {{ $order->orderno }}

Dear {{ $order->bfirstname }} {{ $order->blastname }},

Thank you for your order with {{ config('app.name') }}.

Your order was placed using **Purchase Order** (PO #{{ $order->purchaseno ?: 'N/A' }}). You can complete payment securely online using a credit or debit card via Stripe.

---

## Order Details

| | |
|---|---|
| **Order Number** | {{ $order->orderno }} |
| **PO Number** | {{ $order->purchaseno ?: 'N/A' }} |
| **Order Date** | {{ $order->order_date }} |
| **Total Amount** | **${{ number_format($order->totalamount, 2) }} {{ strtoupper($order->currency ?? 'CAD') }}** |
| **Status** | Pending Payment |

---

@component('mail::button', ['url' => $paymentLink, 'color' => 'success'])
Pay Now via Stripe
@endcomponent

If the button above does not work, copy and paste this link into your web browser:
<{{ $paymentLink }}>

This link is secure and can be forwarded to your accounts payable department if needed.

If you have any questions regarding this order, please don't hesitate to [contact us]({{ url('/contact-us') }}).

Thanks,<br>
{{ config('app.name') }}
@endcomponent
