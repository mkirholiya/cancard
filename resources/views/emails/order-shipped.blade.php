@component('mail::message')
    # Your Order Has Been Shipped! 🚚

    Dear {{ $order->bfirstname }} {{ $order->blastname }},

    Your order #{{ $order->orderno }} has been shipped and is on its way to you.

    ## Order Details
    - **Order Number:** {{ $order->orderno }}
    - **Shipping Address:**
    {{ $order->sfirstname }} {{ $order->slastname }}
    {{ $order->sstreetaddress1 }}
    @if ($order->sstreetaddress2)
        {{ $order->sstreetaddress2 }}
    @endif
    {{ $order->scity }}, {{ $order->spostcode }}
    {{ $order->scountry }}

    @if ($order->trackingno)
        ## Tracking Information
        - **Tracking Number:** {{ $order->trackingno }}
        - **Ship Via:** {{ $order->ship_via ?? 'Standard Shipping' }}
    @endif

    ## Review Your Order
    We'd love to hear about your experience! Please take a moment to review your order:

    @component('mail::button', ['url' => route('orderdetail', $order->id)])
        Review Order
    @endcomponent

    Thank you for choosing CanCard! If you have any questions about your shipment, please don't hesitate to contact our
    customer service team.

    Best regards,
    CanCard

    @component('mail::subcopy')
        If you're having trouble clicking the "Review Order" button, copy and paste the following URL into your web browser:
        {{ route('orderdetail', $order->id) }}
    @endcomponent
@endcomponent
