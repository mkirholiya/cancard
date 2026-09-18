@php
    $isPO = ($order['payment_type'] ?? '') === 'Purchase Order' || !empty($order['purchaseno']) || !empty($order['purchasedoc']);
    $isStripePaid = (!empty($order['stripe_status']) && strtolower($order['stripe_status']) === 'succeeded') || !empty($order['payment_id']);
    $isPendingPO = $isPO && !$isStripePaid;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ !$isPO ? ('Invoice ' . ($order['invoice_no'] ?? $order['orderno'])) : ('Order ' . $order['orderno']) }} – Cancard</title>

<style>
/* ── Reset & Base ─────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --ink:       #1a1a2e;
    --muted:     #6b7280;
    --border:    #e5e7eb;
    --accent:    #1a3c6e;
    --accent-lt: #eef2f9;
    --red:       #dc2626;
    --green:     #16a34a;
    --page-bg:   #f3f4f6;
    --white:     #ffffff;
    --radius:    6px;
    --font:      'Segoe UI', system-ui, -apple-system, Arial, sans-serif;
}

html { font-size: 14px; }

body {
    font-family: var(--font);
    color: var(--ink);
    background: var(--page-bg);
    line-height: 1.5;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
}

/* ── Screen wrapper ───────────────────────────────── */
.page-wrap {
    max-width: 860px;
    margin: 32px auto;
    background: var(--white);
    border-radius: var(--radius);
    box-shadow: 0 4px 24px rgba(0,0,0,.10);
    overflow: hidden;
}

/* ── Action bar (screen only) ─────────────────────── */
.action-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 24px;
    background: var(--accent);
    gap: 8px;
}

.action-bar span {
    color: rgba(255,255,255,.75);
    font-size: 13px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 16px;
    border-radius: 4px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    text-decoration: none;
    line-height: 1;
    transition: opacity .15s;
}
.btn:hover { opacity: .88; }
.btn-back    { background: rgba(255,255,255,.15); color: #fff; }
.btn-print   { background: #fff; color: var(--accent); }

/* ── Invoice body ─────────────────────────────────── */
.invoice-body { padding: 40px 48px 48px; }

/* ── Header: logo / title ─────────────────────────── */
.inv-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 36px;
    gap: 24px;
}

.inv-logo img {
    max-width: 200px;
    height: auto;
    display: block;
    margin-bottom: 14px;
}

.inv-company-info {
    font-size: 12.5px;
    color: var(--muted);
    line-height: 1.7;
}
.inv-company-info strong {
    color: var(--ink);
    font-size: 13px;
}

.inv-title-block { text-align: right; flex-shrink: 0; }

.inv-title {
    font-size: 36px;
    font-weight: 700;
    color: var(--accent);
    letter-spacing: -1px;
    line-height: 1;
    margin-bottom: 16px;
    text-transform: uppercase;
}

.inv-meta-grid {
    display: grid;
    grid-template-columns: auto auto;
    gap: 3px 20px;
    text-align: right;
}
.inv-meta-grid .meta-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: var(--muted);
    text-align: left;
}
.inv-meta-grid .meta-value {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
}

.inv-badge {
    display: inline-block;
    margin-top: 12px;
    padding: 3px 10px;
    background: var(--accent-lt);
    color: var(--accent);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .8px;
    text-transform: uppercase;
    border-radius: 20px;
}

/* ── Address section ──────────────────────────────── */
.inv-addresses {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 28px;
}

.inv-address-box {
    background: var(--accent-lt);
    border-radius: var(--radius);
    padding: 16px 20px;
}

.inv-address-box .addr-label {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.inv-address-box address {
    font-style: normal;
    font-size: 13px;
    line-height: 1.7;
    color: var(--ink);
}

.inv-address-box address strong {
    font-size: 13.5px;
    display: block;
    margin-bottom: 2px;
}

/* ── Customer bar ─────────────────────────────────── */
.inv-customer-bar {
    display: flex;
    align-items: center;
    gap: 24px;
    background: #f9fafb;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 10px 20px;
    margin-bottom: 24px;
    font-size: 12.5px;
}
.inv-customer-bar .cust-label {
    font-weight: 700;
    color: var(--muted);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-right: 4px;
}
.inv-customer-bar .cust-value { color: var(--ink); font-weight: 500; }

/* ── Order meta table ─────────────────────────────── */
.inv-order-meta {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    border-radius: var(--radius);
    overflow: hidden;
}

.inv-order-meta th {
    background: var(--accent);
    color: rgba(255,255,255,.85);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    padding: 9px 10px;
    text-align: center;
    border-right: 1px solid rgba(255,255,255,.15);
    white-space: nowrap;
}
.inv-order-meta th:last-child { border-right: none; }

.inv-order-meta td {
    background: var(--accent-lt);
    font-size: 12.5px;
    font-weight: 500;
    color: var(--ink);
    padding: 9px 10px;
    text-align: center;
    border-right: 1px solid var(--border);
    white-space: nowrap;
}
.inv-order-meta td:last-child { border-right: none; }
.inv-order-meta td.bold { font-weight: 700; }

/* ── Items table ──────────────────────────────────── */
.inv-items {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 8px;
}

.inv-items thead tr {
    background: var(--accent);
}
.inv-items thead th {
    color: rgba(255,255,255,.85);
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    padding: 10px 12px;
    border-right: 1px solid rgba(255,255,255,.15);
    white-space: nowrap;
}
.inv-items thead th:last-child { border-right: none; }

.inv-items tbody tr { border-bottom: 1px solid var(--border); }
.inv-items tbody tr:last-child { border-bottom: 2px solid var(--border); }
.inv-items tbody tr:nth-child(even) { background: #fafafa; }

.inv-items tbody td {
    font-size: 13px;
    padding: 9px 12px;
    color: var(--ink);
    vertical-align: middle;
    border-right: 1px solid var(--border);
}
.inv-items tbody td:last-child { border-right: none; }

.inv-items td.num,
.inv-items th.num { text-align: right; }
.inv-items td.ctr,
.inv-items th.ctr { text-align: center; }

/* ── Notice line ──────────────────────────────────── */
.inv-notice {
    font-size: 11px;
    color: var(--muted);
    text-align: center;
    margin: 12px 0 20px;
    font-style: italic;
}

/* ── Totals ───────────────────────────────────────── */
.inv-footer-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 24px;
    margin-top: 20px;
}

.inv-notes {
    flex: 1;
    font-size: 12px;
    color: var(--muted);
    line-height: 1.7;
    padding-top: 4px;
}
.inv-notes strong { color: var(--ink); display: block; margin-bottom: 4px; font-size: 12.5px; }

.inv-totals {
    min-width: 260px;
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
}

.inv-totals table {
    width: 100%;
    border-collapse: collapse;
}
.inv-totals table tr { border-bottom: 1px solid var(--border); }
.inv-totals table tr:last-child { border-bottom: none; }
.inv-totals table td {
    padding: 8px 16px;
    font-size: 13px;
}
.inv-totals table td:first-child { color: var(--muted); font-weight: 500; }
.inv-totals table td:last-child  { text-align: right; font-weight: 600; color: var(--ink); }

.inv-totals .total-due {
    background: var(--accent);
}
.inv-totals .total-due td {
    padding: 11px 16px;
    font-size: 14px;
    font-weight: 700;
}
.inv-totals .total-due td:first-child { color: rgba(255,255,255,.8); }
.inv-totals .total-due td:last-child  { color: #fff; font-size: 16px; }

.inv-totals .discount-row td:last-child { color: var(--green); }

/* ── Signature / stamp area ───────────────────────── */
.inv-sign-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 20px;
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid var(--border);
}

.inv-sign-box { font-size: 12px; color: var(--muted); }
.inv-sign-box .sign-line {
    border-bottom: 1px solid var(--border);
    margin-bottom: 6px;
    height: 36px;
}
.inv-sign-box .sign-label { font-size: 11px; letter-spacing: .3px; }

/* ── Print styles ─────────────────────────────────── */
@media print {
    html { font-size: 12px; }

    body {
        background: #fff;
        margin: 0;
        padding: 0;
    }

    .action-bar { display: none !important; }

    .page-wrap {
        margin: 0;
        max-width: 100%;
        box-shadow: none;
        border-radius: 0;
    }

    .invoice-body { padding: 20px 24px 24px; }

    @page {
        size: letter;
        margin: 10mm 12mm;
    }

    .inv-items tbody tr { page-break-inside: avoid; }
}

@media (max-width: 640px) {
    .invoice-body { padding: 24px 20px 32px; }
    .inv-header    { flex-direction: column; }
    .inv-title-block { text-align: left; }
    .inv-addresses { grid-template-columns: 1fr; }
    .inv-footer-row { flex-direction: column; }
    .inv-sign-row  { grid-template-columns: 1fr; }
    .inv-order-meta th, .inv-order-meta td { font-size: 10px; padding: 6px 6px; }
}
</style>
</head>

<body>
<div class="page-wrap">

    {{-- ── Action Bar ────────────────────────────────── --}}
    <div class="action-bar">
        <span>
            @if(!$isPO)
                Invoice&nbsp;<strong style="color:#fff;">{{ $order['invoice_no'] ?? $order['orderno'] }}</strong>
            @else
                Order&nbsp;<strong style="color:#fff;">{{ $order['orderno'] }}</strong>
            @endif
        </span>
        <div style="display:flex;gap:8px;">
            <a href="{{ url()->previous() }}" class="btn btn-back">
                ← Back
            </a>
            <button onclick="window.print()" class="btn btn-print">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0
                             0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v8H6z"/>
                </svg>
                Print Invoice
            </button>
        </div>
    </div>

    {{-- ── Invoice Body ──────────────────────────────── --}}
    <div class="invoice-body">

        {{-- ── Header ── --}}
        <div class="inv-header">

            <div class="inv-logo">
                <img src="https://cancard.com/frontend/img/cancard-logo.png" alt="Cancard">
                <div class="inv-company-info">
                    <strong>Cancard</strong><br>
                    90 Nolan Court, Unit 14<br>
                    Markham ON L3R 4L9<br>
                    Tel: 647-910-1110 &nbsp;|&nbsp; Fax: 1-877-966-1110<br>
                    www.cancard.com
                </div>
            </div>

            <div class="inv-title-block">
                <div class="inv-title">Invoice</div>
                <div class="inv-meta-grid">
                    @if(!$isPO)
                    {{--<span class="meta-label">Invoice No</span>
                    <span class="meta-value">{{ $order['invoice_no'] ?? $order['orderno'] }}</span>--}}
                    @endif

                    <span class="meta-label">Order No</span>
                    <span class="meta-value">{{ $order['orderno'] }}</span>

                    <span class="meta-label">Date</span>
                    <span class="meta-value">{{ formatDate($order['order_date']) }}</span>

                    <span class="meta-label">Currency</span>
                    <span class="meta-value">USD</span>
                </div>
                @if($isPendingPO)
                <div style="margin-top: 8px;">
                    <span style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; background: #fef3c7; color: #b45309; border: 1px solid #fde68a; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;">
                        <span style="width: 6px; height: 6px; background: #d97706; border-radius: 50%; display: inline-block;"></span>
                        Payment Pending
                    </span>
                </div>
                @endif
                <div style="margin-top: 10px; font-size: 11px; color: #6b7280; font-style: italic; max-width: 260px; line-height: 1.4; text-align: right;">
                    This is a provisional copy. The final invoice will be mailed separately.
                </div>
            </div>

        </div>

        {{-- ── Addresses ── --}}
        <div class="inv-addresses">

            <div class="inv-address-box">
                <div class="addr-label">
                    <svg width="11" height="11" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    Bill To
                </div>
                <address>
                    <strong>{{ $order['bfirstname'] }} {{ $order['blastname'] }}</strong>
                    {{ $order['bstreetaddress1'] }}<br>
                    @if(!empty($order['bstreetaddress2'])){{ $order['bstreetaddress2'] }}<br>@endif
                    {{ $order['bcity'] }}@if(!empty($order['bpostcode'])), {{ $order['bpostcode'] }}@endif<br>
                    {{ $order['bcountry'] }}
                </address>
            </div>

            <div class="inv-address-box">
                <div class="addr-label">
                    <svg width="11" height="11" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10
                                                     11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    Ship To
                </div>
                <address>
                    <strong>{{ $order['sfirstname'] }} {{ $order['slastname'] }}</strong>
                    {{ $order['sstreetaddress1'] }}<br>
                    @if(!empty($order['sstreetaddress2'])){{ $order['sstreetaddress2'] }}<br>@endif
                    {{ $order['scity'] }}@if(!empty($order['spostcode'])), {{ $order['spostcode'] }}@endif<br>
                    {{ $order['scountry'] }}
                </address>
            </div>

        </div>

        {{-- ── Customer Bar ── --}}
        <div class="inv-customer-bar">
            <div>
                <span class="cust-label">Customer</span>
                <span class="cust-value">{{ $order['name'] }}</span>
            </div>
            <div>
                <span class="cust-label">Email</span>
                <span class="cust-value">{{ $order['email'] }}</span>
            </div>
            @if(!empty($order['payment_type']))
            <div>
                <span class="cust-label">Payment</span>
                <span class="cust-value">
                    {{ $order['payment_type'] }}
                    @if($isPendingPO)
                        <span style="color: #b45309; font-weight: 700; margin-left: 4px;">(Payment Pending)</span>
                    @endif
                </span>
            </div>
            @endif
        </div>

        {{-- ── Order Meta Table ── --}}
        <table class="inv-order-meta">
            <thead>
                <tr>
                    <th>Due Date</th>
                    <th>Ship Via</th>
                    <th>F.O.B</th>
                    <th>Terms</th>
                    <th>P.O. Number</th>
                    <th>Ord. Date</th>
                    <th>SLS REP</th>
                    <th>Ord. No.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="bold">{{ formatDate($order['order_date']) }}</td>
                    <td>{{ $order['ship_via'] ?: '—' }}</td>
                    <td>{{ $order['fob'] ?: '—' }}</td>
                    <td>{{ $order['terms'] ?: '—' }}</td>
                    <td>{{ $order['purchaseno'] ?: '—' }}</td>
                    <td>{{ formatDate($order['order_date']) }}</td>
                    <td>{{ $order['sls_rep'] ?: '—' }}</td>
                    <td class="bold">{{ $order['orderno'] }}</td>
                </tr>
            </tbody>
        </table>

        {{-- ── Line Items ── --}}
        <table class="inv-items">
            <thead>
                <tr>
                    <th style="width:90px;">Part No.</th>
                    <th>Description</th>
                    <th class="ctr" style="width:45px;">U/M</th>
                    <th class="ctr" style="width:45px;">Ord</th>
                    <th class="ctr" style="width:45px;">Ship</th>
                    <th class="ctr" style="width:40px;">B.O.</th>
                    <th class="num" style="width:90px;">Unit Price</th>
                    <th class="num" style="width:95px;">Ext. Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order['order_items'] ?? [] as $item)
                <tr>
                    <td style="font-size:12px; color:#6b7280;">{{ $item['id'] }}</td>
                    <td>
                        <span style="font-weight:500;">{{ strip_tags($item['productname']) }}</span>
                        @if(!empty($item['optionname']))
                            <br><span style="font-size:11.5px; color:#6b7280;">{{ $item['optionname'] }}</span>
                        @endif
                        @if(!empty($item['accessories_json']))
                            @php $accInv = json_decode($item['accessories_json'], true); @endphp
                            @if(is_array($accInv))
                                @foreach($accInv as $arow)
                                    @if(is_array($arow))
                                        <br><span style="font-size:11.5px; color:#6b7280;">{{ $arow['group_name'] ?? '' }}: {{ $arow['item_name'] ?? '' }}@if(isset($arow['price'])) (+${{ number_format((float) $arow['price'], 2) }})@endif</span>
                                    @endif
                                @endforeach
                            @endif
                        @endif
                    </td>
                    <td class="ctr" style="color:#6b7280;">{{ $item['um'] ?? '—' }}</td>
                    <td class="ctr font-weight-bold">{{ $item['qty'] }}</td>
                    <td class="ctr" style="color:#6b7280;">{{ $item['qty'] }}</td>
                    <td class="ctr" style="color:#6b7280;">—</td>
                    <td class="num">${{ number_format($item['price'], 2) }}</td>
                    <td class="num" style="font-weight:600;">
                        ${{ number_format($item['price'] * $item['qty'], 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p class="inv-notice">
            2% service charge will be added per month on overdue accounts. &nbsp;|&nbsp; GST # R1219-09642
        </p>

        {{-- ── Footer: Notes + Totals ── --}}
        <div class="inv-footer-row">

            <div class="inv-notes">
                @if(!empty($order['ordernotes']))
                    <div style="margin-bottom: 14px; padding: 10px 14px; background: #fffdf5; border: 1px solid #fef3c7; border-radius: 6px;">
                        <strong style="color: #92400e; margin-bottom: 4px; display: block; font-size: 12.5px;">Customer Order Notes:</strong>
                        <span style="color: #1f2937; white-space: pre-wrap; font-size: 12px; line-height: 1.5;">{{ $order['ordernotes'] }}</span>
                    </div>
                @endif
                <strong>Notes</strong>
                Thank you for your business with Cancard.<br>
                Please include the invoice number on your payment.<br><br>
                <strong>Bank / Wire Transfer</strong><br>
                Contact us at accounts@cancard.com for wire details.
            </div>

            <div class="inv-totals">
                <table>
                    <tr>
                        <td>Subtotal</td>
                        <td>${{ number_format($order['subtotal'], 2) }}</td>
                    </tr>
                    @if(!empty($order['discountamount']) && $order['discountamount'] > 0)
                    @php
                        $subtotalAfterDiscount = max(0, (float)$order['subtotal'] - (float)$order['discountamount']);
                    @endphp
                    <tr class="discount-row">
                        <td>
                            Discounted Amount <span style="color: var(--green); font-weight: 600;">(-${{ number_format($order['discountamount'], 2) }})</span>
                            @if(!empty($order['couponcode']))
                                <span style="font-size:11px; color:#6b7280;">({{ $order['couponcode'] }})</span>
                            @endif
                        </td>
                        <td style="color: var(--ink); font-weight: 600;">${{ number_format($subtotalAfterDiscount, 2) }}</td>
                    </tr>
                    @endif
                    @if(!empty($order['shipping']) && $order['shipping'] > 0)
                    <tr>
                        <td>Freight</td>
                        <td>${{ number_format($order['shipping'], 2) }}</td>
                    </tr>
                    @endif
                    @if(!empty($order['tax']) && $order['tax'] > 0)
                    <tr>
                        <td>GST / Tax</td>
                        <td>${{ number_format($order['tax'], 2) }}</td>
                    </tr>
                    @endif
                    <tr class="total-due">
                        <td>Total Due (USD)</td>
                        <td>${{ number_format($order['totalamount'], 2) }}</td>
                    </tr>
                    @if($isPendingPO)
                    <tr style="background: #fffbeb; border-top: 2px solid #f59e0b;">
                        <td style="color: #92400e; font-weight: 700; font-size: 12.5px;">Payment Status</td>
                        <td style="color: #b45309; font-weight: 700; font-size: 13px; text-align: right; text-transform: uppercase;">Payment Pending</td>
                    </tr>
                    @endif
                </table>
            </div>

        </div>

        @if($isPendingPO)
        <div style="margin-top: 24px; padding: 12px 18px; background: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid #f59e0b; border-radius: 6px; display: flex; align-items: center; justify-content: space-between; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" fill="#d97706" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                </svg>
                <span style="font-weight: 700; font-size: 13px; color: #92400e; text-transform: uppercase; letter-spacing: .4px;">Payment Pending</span>
            </div>
            <div style="font-size: 12px; color: #b45309;">
                Purchase Order payment has not been received.
            </div>
        </div>
        @endif

        {{-- ── End of Invoice ── --}}
    </div>{{-- /.invoice-body --}}
</div>{{-- /.page-wrap --}}
</body>
</html>
