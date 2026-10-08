@component('mail::message')
    @php
        $order = $data['order'];
        $orderno = $order->orderno;
        $orderpaymentdetail = $data['orderpaymentdetail'] ?? null;
        $fullname = trim(($order->bfirstname ?? '') . ' ' . ($order->blastname ?? ''));
        if (empty($fullname)) {
            $fullname = 'Valued Customer';
        }
        $orderitems = $data['orderitems'] ?? [];
        $orderdate = $order->order_date ?? now()->toFormattedDateString();

        $subtotal = $order->subtotal ?? 0;
        $couponcode = $order->couponcode ?? '';
        $discountamount = $order->discountamount ?? 0;
        $totalamount = $order->totalamount ?? 0;
        $payment_type = $order->payment_type ?? 'N/A';
        $purchasedoc = $order->purchasedoc ?? '';
        $purchaseno = $order->purchaseno ?? '';

        $payment_method = '';
        $txn_id = '';
        if (!empty($orderpaymentdetail)) {
            $payment_method = is_object($orderpaymentdetail)
                ? $orderpaymentdetail->payment_method ?? ''
                : $orderpaymentdetail['payment_method'] ?? '';
            $txn_id = is_object($orderpaymentdetail)
                ? $orderpaymentdetail->txn_id ?? ''
                : $orderpaymentdetail['txn_id'] ?? '';
        }
    @endphp

    <div style="margin-bottom: 24px;">
        <span
            style="display: inline-block; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding: 4px 12px; border-radius: 9999px; margin-bottom: 12px;">
            Order Confirmed &bull; {{ $orderno }}
        </span>
        <h1 style="color: #0f172a; font-size: 24px; font-weight: 700; margin: 0 0 8px 0; line-height: 1.3;">
            Thank You for Your Order, {{ $fullname }}!
        </h1>
        <p style="color: #475569; font-size: 15px; margin: 0; line-height: 1.6;">
            We have received your order <strong>{{ $orderno }}</strong> placed on {{ $orderdate }}. Our operations
            team is preparing your items for fulfillment.
        </p>
    </div>

    <div
        style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #005dab; border-radius: 8px; padding: 20px; margin: 20px 0;">
        <div
            style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 14px; text-transform: uppercase; letter-spacing: 0.5px;">
            Order Information
        </div>
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; width: 140px; font-weight: 500;">Order Number:</td>
                <td style="padding: 8px 0; color: #005dab; font-weight: 700;"><code
                        style="background-color: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 4px; font-size: 13px;">{{ $orderno }}</code>
                </td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Order Date:</td>
                <td style="padding: 8px 0; color: #0f172a;">{{ $orderdate }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #edf2f7;">
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Payment Method:</td>
                <td style="padding: 8px 0; color: #0f172a; font-weight: 600;">{{ $payment_type }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b; font-weight: 500;">Total Amount:</td>
                <td style="padding: 8px 0; color: #005dab; font-weight: 700; font-size: 16px;">
                    {{ formatAmount($totalamount) }}</td>
            </tr>
        </table>
    </div>

    @if (!empty($order->ordernotes))
        <div
            style="background-color: #f8fafc; border-left: 4px solid #005dab; border-radius: 4px; padding: 14px 18px; margin: 20px 0;">
            <div
                style="color: #0f172a; font-size: 13px; font-weight: 700; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                Your Order Instructions
            </div>
            <div style="color: #334155; font-size: 14px; line-height: 1.5;">
                {{ $order->ordernotes }}
            </div>
        </div>
    @endif

    <div style="margin: 24px 0;">
        <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
            Items Ordered
        </h3>
        <table
            style="width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 14px; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Product</th>
                    <th style="padding: 10px 12px; text-align: center; font-weight: 600; color: #1e293b; width: 60px;">Qty
                    </th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b;">Configuration</th>
                    <th style="padding: 10px 12px; text-align: right; font-weight: 600; color: #1e293b; width: 110px;">Price
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orderitems as $orderitem)
                    @php
                        $configCell = \App\Services\ProductAccessoryService::orderItemConfigurationSummary(
                            $orderitem->optionname ?? null,
                            $orderitem->accessories_json ?? null,
                        );
                    @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 10px 12px; vertical-align: top; font-weight: 500; color: #0f172a;">
                            {{ Str::limit($orderitem->productname, 60) }}
                        </td>
                        <td
                            style="padding: 10px 12px; vertical-align: top; text-align: center; font-weight: 600; color: #0f172a;">
                            {{ $orderitem->qty }}
                        </td>
                        <td style="padding: 10px 12px; vertical-align: top; color: #64748b; font-size: 13px;">
                            {{ !empty($configCell) ? Str::limit($configCell, 220) : '—' }}
                        </td>
                        <td
                            style="padding: 10px 12px; vertical-align: top; text-align: right; font-weight: 500; color: #0f172a;">
                            {{ formatAmount($orderitem->price) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin: 24px 0;">
        <h3 style="color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 12px 0;">
            Payment & Pricing
        </h3>
        <table
            style="width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 14px; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
            <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 8px 12px; font-weight: 500; color: #475569;">Subtotal:</td>
                    <td style="padding: 8px 12px; text-align: right; color: #0f172a;">{{ formatAmount($subtotal) }}</td>
                </tr>
                @if (!empty($discountamount) && $discountamount > 0)
                    @php $subtotalAfterDiscount = max(0, (float)$subtotal - (float)$discountamount); @endphp
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 8px 12px; color: #dc2626;">Discount
                            {{ $couponcode ? '(' . $couponcode . ')' : '' }}:</td>
                        <td style="padding: 8px 12px; text-align: right; color: #dc2626;">
                            -{{ formatAmount($discountamount) }}</td>
                    </tr>
                @endif
                @if (isset($order->tax) && $order->tax > 0)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 8px 12px; color: #475569;">Tax:</td>
                        <td style="padding: 8px 12px; text-align: right; color: #0f172a;">{{ formatAmount($order->tax) }}
                        </td>
                    </tr>
                @endif
                @if (isset($order->shipping) && $order->shipping > 0)
                    <tr style="border-bottom: 1px solid #e2e8f0;">
                        <td style="padding: 8px 12px; color: #475569;">Shipping:</td>
                        <td style="padding: 8px 12px; text-align: right; color: #0f172a;">
                            {{ formatAmount($order->shipping) }}</td>
                    </tr>
                @endif
                <tr style="background-color: #f8fafc;">
                    <td style="padding: 10px 12px; font-weight: 700; color: #005dab;">Grand Total:</td>
                    <td style="padding: 10px 12px; text-align: right; font-weight: 700; color: #005dab; font-size: 16px;">
                        {{ formatAmount($totalamount) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="margin: 24px 0;">
        <table
            style="width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 14px; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
            <thead>
                <tr style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b; width: 50%;">Billing
                        Address</th>
                    <th style="padding: 10px 12px; text-align: left; font-weight: 600; color: #1e293b; width: 50%;">Shipping
                        Address</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding: 12px; vertical-align: top; line-height: 1.6; color: #334155;">
                        <strong>{{ $fullname }}</strong><br>
                        @if (!empty($order->bstreetaddress1))
                            {{ $order->bstreetaddress1 }}<br>
                        @endif
                        @if (!empty($order->bstreetaddress2))
                            {{ $order->bstreetaddress2 }}<br>
                        @endif
                        @if (!empty($order->bcity))
                            {{ $order->bcity }},
                        @endif
                        @if (!empty($order->bpostcode))
                            {{ $order->bpostcode }}<br>
                        @endif
                        @if (!empty($order->bcountry))
                            {{ $order->bcountry }}<br>
                        @endif
                    </td>
                    <td style="padding: 12px; vertical-align: top; line-height: 1.6; color: #334155;">
                        @php
                            $sFullname = trim(($order->sfirstname ?? '') . ' ' . ($order->slastname ?? ''));
                            if (empty($sFullname)) {
                                $sFullname = $fullname;
                            }
                        @endphp
                        <strong>{{ $sFullname }}</strong><br>
                        @if (!empty($order->sstreetaddress1))
                            {{ $order->sstreetaddress1 }}<br>
                        @endif
                        @if (!empty($order->sstreetaddress2))
                            {{ $order->sstreetaddress2 }}<br>
                        @endif
                        @if (!empty($order->scity))
                            {{ $order->scity }},
                        @endif
                        @if (!empty($order->spostcode))
                            {{ $order->spostcode }}<br>
                        @endif
                        @if (!empty($order->scountry))
                            {{ $order->scountry }}<br>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <p style="text-align: center; margin: 28px 0 16px 0;">
        <a href="{{ isset($order->id) ? route('orderdetail', $order->id) : url('/') }}"
            style="background-color: #005dab; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 2px 4px rgba(0, 93, 171, 0.2);">
            View Order Status & Track &rarr;
        </a>
    </p>

    <p style="margin-top: 24px; color: #334155; font-size: 14px;">
        Best regards,<br>
        <strong>{{ config('app.name', 'Cancard') }}</strong>
    </p>
@endcomponent
