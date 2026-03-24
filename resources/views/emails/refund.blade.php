@component('mail::message')

@if($sendToCustomer)
# Refund Processed for Order {{ $order->orderno }}

Dear {{ $order->bfirstname }} {{ $order->blastname }},

We are writing to confirm that a refund has been processed for your order.

@else
# Refund Issued – Order {{ $order->orderno }}

A refund has been processed by the admin panel.
Customer: **{{ $order->bfirstname }} {{ $order->blastname }}** ({{ $order->email }})

@endif

---

## Refund Details

| | |
|---|---|
| **Order Number** | {{ $order->orderno }} |
| **Order Total** | ${{ number_format($order->totalamount, 2) }} {{ $order->currency }} |
| **Refund Amount** | **${{ number_format($refund->amount, 2) }} {{ $order->currency }}** |
| **Refund Type** | {{ \App\Models\Refund::TYPES[$refund->type] ?? ucfirst($refund->type) }} |
| **Status** | {{ ucfirst($refund->status) }} |
| **Date** | {{ $refund->created_at->format('F j, Y') }} |
@if($refund->reason)
| **Reason** | {{ $refund->reason }} |
@endif
@if($refund->stripe_refund_id)
| **Reference** | {{ $refund->stripe_refund_id }} |
@endif

---

@if($sendToCustomer)
### What happens next?

@if($refund->type === 'offline')
Our team will process this refund through your original payment method or as otherwise agreed. Please allow **3–5 business days** for the funds to appear.
@else
The refund will be returned to your original payment method. Please allow **5–10 business days** for the funds to appear on your statement, depending on your bank.
@endif

If you have any questions, please [contact us]({{ url('/contact-us') }}) and reference your order number **{{ $order->orderno }}**.

@else
The customer has been notified at **{{ $order->email }}**.
@endif

Thanks,<br>
{{ config('app.name') }}

@endcomponent
