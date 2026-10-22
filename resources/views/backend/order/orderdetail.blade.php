@extends('admin.adminmaster')
@section('admincontent')

    @php
        $all_status = \App\Models\OrderStatus::optionsForSelect();
    @endphp

    {{-- ─── PAGE-SCOPED STYLES ─────────────────────────────── --}}
    @push('styles')
        <style>
            /* ── Layout ──────────────────────────────────────── */
            .od-sidebar {
                position: sticky;
                top: 80px;
            }

            /* ── Card headers ────────────────────────────────── */
            .od-card-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 14px 20px;
                background: #fff;
                border-bottom: 1px solid rgba(0, 0, 0, .07);
            }

            .od-card-header-title {
                display: flex;
                align-items: center;
                font-size: 13px;
                font-weight: 600;
                color: #343a40;
                letter-spacing: .3px;
                margin: 0;
            }

            .od-card-header-title i {
                font-size: 16px;
                margin-right: 8px;
                color: #556ee6;
                flex-shrink: 0;
            }

            /* ── Meta rows (key / value pairs) ───────────────── */
            .od-meta {
                padding: 8px 0;
                font-size: 13px;
            }

            .od-meta+.od-meta {
                border-top: 1px solid rgba(0, 0, 0, .06);
            }

            .od-meta-label {
                color: #74788d;
                font-weight: 500;
            }

            .od-meta-value {
                font-weight: 600;
                color: #343a40;
            }

            .od-meta-total .od-meta-label,
            .od-meta-total .od-meta-value {
                font-size: 14px;
                font-weight: 700;
            }

            /* ── Address block ───────────────────────────────── */
            .od-address-section+.od-address-section {
                margin-top: 14px;
                padding-top: 14px;
                border-top: 1px solid rgba(0, 0, 0, .07);
            }

            .od-address-label {
                font-size: 10px;
                font-weight: 700;
                letter-spacing: .8px;
                text-transform: uppercase;
                color: #a6b0cf;
                margin-bottom: 6px;
            }

            address {
                font-size: 13px;
                line-height: 1.7;
                color: #495057;
                margin: 0;
            }

            /* ── Items table ─────────────────────────────────── */
            .od-items-table th {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: .5px;
                text-transform: uppercase;
                color: #74788d;
                background: #f8f9fa;
                padding: 10px 12px;
                border-bottom: 2px solid #eff2f7;
                white-space: nowrap;
            }

            .od-items-table td {
                font-size: 13px;
                vertical-align: middle;
                padding: 10px 12px;
                border-color: #eff2f7;
                color: #495057;
            }

            .od-items-table tbody tr:hover {
                background: #f8f9fe;
            }

            .od-product-img {
                width: 44px;
                height: 44px;
                object-fit: cover;
                border-radius: 6px;
                border: 1px solid #eff2f7;
            }

            /* ── Status badge ────────────────────────────────── */
            .od-status-badge {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 5px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: .3px;
            }

            /* ── Form labels ─────────────────────────────────── */
            .od-label {
                font-size: 12px;
                font-weight: 600;
                color: #74788d;
                margin-bottom: 4px;
                display: block;
                letter-spacing: .2px;
            }

            /* ── Divider ─────────────────────────────────────── */
            .od-divider {
                border-color: #eff2f7;
                margin: 0;
            }

            /* ── Tracking grid ───────────────────────────────── */
            .od-tracking-row {
                margin: 0 -8px;
            }

            .od-tracking-row>[class*="col-"] {
                padding: 0 8px 16px;
            }
        </style>
    @endpush

    <div class="container-fluid">

        {{-- ─── PAGE HEADER ──────────────────────────────────────── --}}
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">

                    <div class="d-flex align-items-center">
                        <div>
                            <h4 class="mb-0 font-size-18">
                                Order&nbsp;<span class="text-primary">{{ $order->orderno }}</span>
                            </h4>
                            <p class="text-muted mb-0 mt-1" style="font-size:12px;">
                                <i class="icon-bx-calendar mr-1"></i>
                                Placed on {{ formatDate($order->created_at) }}
                                &nbsp;&bull;&nbsp;
                                <i class="icon-bx-user mr-1"></i>
                                {{ $order->bfirstname ?? '' }} {{ $order->blastname ?? '' }}
                            </p>
                        </div>
                        <div class="ms-4 d-inline-flex align-items-center">
                            <span class="text-muted font-size-12 me-2">Order Status:</span>
                            <span class="od-status-badge badge-soft-{{ $statusMeta['color'] }}">
                                <i class="bx {{ $statusMeta['icon'] }}"></i>
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="page-title-right d-flex align-items-center" style="gap:8px;">
                        @if (isset($isRefundable) && $isRefundable)
                            <a href="{{ route('admin.refund.show', $order->id) }}"
                                class="btn btn-warning btn-sm waves-effect waves-light">
                                <i class="icon-mdi-cash-refund mr-1"></i>
                                {{ isset($refundInitiated) && $refundInitiated ? 'Manage Refund' : 'Initiate Refund' }}
                            </a>
                        @endif
                        <a href="{{ route('admin.invoice', $order->id) }}" class="btn btn-light btn-sm waves-effect">
                            <i class="icon-bx-printer mr-1"></i> Invoice
                        </a>
                        <a href="{{ route('adminorders') }}" class="btn btn-light btn-sm waves-effect">
                            <i class="icon-bx-arrow-back mr-1"></i> Orders
                        </a>
                    </div>

                </div>
            </div>
        </div>

        {{-- Flash messages --}}
        @if (session('alertsuccess'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="icon-mdi-check-circle mr-2"></i>{{ session('alertsuccess') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif
        @if (session('alerterror'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="icon-mdi-alert-circle mr-2"></i>{{ session('alerterror') }}
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        @endif

        <div class="row">

            {{-- ─────────────────────────────────────────────────────
             LEFT  — Order Items · Tracking · Refund History
        ───────────────────────────────────────────────────── --}}
            <div class="col-xl-8 col-lg-7">

                {{-- ── ORDER ITEMS ── --}}
                <div class="card mb-4">
                    <div class="od-card-header">
                        <h6 class="od-card-header-title">
                            <i class="icon-bx-list-ul"></i> Order Items
                        </h6>
                        <span class="badge badge-soft-primary font-size-11">
                            {{ $orderitems->count() }} {{ $orderitems->count() === 1 ? 'item' : 'items' }}
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table od-items-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width:56px;"></th>
                                    <th>Product</th>
                                    <th>Option</th>
                                    <th class="text-center" style="width:60px;">Qty</th>
                                    <th class="text-right" style="width:110px;">Unit Price</th>
                                    <th class="text-right" style="width:110px;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orderitems as $item)
                                    <tr>
                                        <td>
                                            @if ($item->product && $item->product->productimage)
                                                <img src="{{ Storage::disk()->url('uploads/product/' . $item->product->productimage) }}"
                                                    class="od-product-img" alt="">
                                            @else
                                                <img src="{{ asset('images/no-product-image.png') }}"
                                                    class="od-product-img" alt="">
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->product && $item->product->slug)
                                                <a href="{{ route('productdetail', $item->product->slug) }}"
                                                    target="_blank" class="font-weight-600 text-body">
                                                    {{ $item->product->productname }}
                                                </a>
                                            @else
                                                <span class="text-muted">
                                                    {{ optional($item->product)->productname ?? 'Product not available' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-muted">
                                            <div>{{ $item->optionname ?: '—' }}</div>
                                            @if (!empty($item->accessories_json))
                                                @php $accRows = json_decode($item->accessories_json, true); @endphp
                                                @if (is_array($accRows) && count($accRows) > 0)
                                                    <ul class="list-unstyled mb-0 mt-1 small text-body">
                                                        @foreach ($accRows as $row)
                                                            @if (is_array($row))
                                                                <li>
                                                                    <span
                                                                        class="font-weight-600">{{ $row['group_name'] ?? '' }}</span>:
                                                                    {{ $row['item_name'] ?? '' }}
                                                                    @if (isset($row['price']))
                                                                        <span
                                                                            class="text-muted">(+${{ number_format((float) $row['price'], 2) }})</span>
                                                                    @endif
                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-center font-weight-600">{{ $item->qty }}</td>
                                        <td class="text-right">${{ number_format($item->price, 2) }}</td>
                                        <td class="text-right font-weight-600">
                                            ${{ number_format($item->price * $item->qty, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr style="background:#f8f9fa;">
                                    <td colspan="5" class="text-right font-weight-600 py-3"
                                        style="font-size:13px; color:#74788d; border-top:2px solid #eff2f7;">
                                        Order Total (USD)
                                    </td>
                                    <td class="text-right font-weight-700 py-3 text-primary"
                                        style="font-size:15px; border-top:2px solid #eff2f7;">
                                        ${{ number_format($order->totalamount, 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                {{-- ── ADDRESSES ── --}}
                <div class="card mb-4">
                    <div class="od-card-header d-flex justify-content-between align-items-center">
                        <h6 class="od-card-header-title mb-0">
                            <i class="icon-bx-map-pin"></i>
                            {{ ($order->delivery_method ?? 'shipping') === 'pickup' ? 'Billing & Pickup Location' : 'Addresses' }}
                        </h6>
                        @if (($order->delivery_method ?? 'shipping') === 'pickup')
                            <span class="badge badge-soft-success font-size-12"><i class="icon-bx-store mr-1"></i>Local
                                Pickup</span>
                        @else
                            <span class="badge badge-soft-primary font-size-12"><i class="icon-bx-package mr-1"></i>Standard
                                Shipping</span>
                        @endif
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="od-address-section">
                                    <p class="od-address-label">Billing Address</p>
                                    <address>
                                        <strong>{{ $order->bfirstname ?? '' }} {{ $order->blastname ?? '' }}</strong><br>
                                        {{ $order->bstreetaddress1 ?? '' }}<br>
                                        @if (!empty($order->bstreetaddress2))
                                            {{ $order->bstreetaddress2 }}<br>
                                        @endif
                                        {{ $order->bcity ?? '' }}@if (!empty($order->bpostcode))
                                            , {{ $order->bpostcode }}
                                        @endif
                                        <br>
                                        {{ $order->bcountry ?? '' }}<br>
                                        @if (!empty($order->email))
                                            <a href="mailto:{{ $order->email }}"
                                                class="text-primary">{{ $order->email }}</a>
                                        @endif
                                    </address>
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if (($order->delivery_method ?? 'shipping') === 'pickup')
                                    @php
                                        $outlet = null;
                                        if ($order instanceof \App\Models\Order) {
                                            $outlet = $order->pickupOutlet;
                                        } elseif (!empty($order->pickup_outlet_id)) {
                                            $outlet = \App\Models\PickupOutlet::find($order->pickup_outlet_id);
                                        }
                                        $details = !empty($order->shipping_details)
                                            ? (is_array($order->shipping_details)
                                                ? $order->shipping_details
                                                : json_decode($order->shipping_details, true))
                                            : [];
                                    @endphp
                                    <div class="od-address-section">
                                        <p class="od-address-label text-success">
                                            <i class="icon-bx-store mr-1"></i>Pickup Outlet Location
                                        </p>
                                        @if ($outlet)
                                            <address>
                                                <strong>{{ $outlet->name }}</strong><br>
                                                {{ $outlet->address }}<br>
                                                {{ $outlet->city }}@if ($outlet->state)
                                                    , {{ $outlet->state }}
                                                @endif {{ $outlet->postcode }}<br>
                                                {{ $outlet->country }}<br>
                                                @if ($outlet->phone)
                                                    <span class="text-muted"><i
                                                            class="icon-bx-phone mr-1"></i>{{ $outlet->phone }}</span><br>
                                                @endif
                                                @if ($outlet->operating_hours)
                                                    <span class="text-muted"><i class="icon-bx-time mr-1"></i>Hours:
                                                        {{ $outlet->operating_hours }}</span><br>
                                                @endif
                                                @if ($outlet->instructions)
                                                    <span class="text-info font-size-11"><i
                                                            class="icon-bx-info-circle mr-1"></i>{{ $outlet->instructions }}</span>
                                                @endif
                                            </address>
                                        @elseif(!empty($details['outlet_name']))
                                            <address>
                                                <strong>{{ $details['outlet_name'] }}</strong><br>
                                                {{ $details['outlet_address'] ?? '' }}<br>
                                                @if (!empty($details['phone']))
                                                    <span class="text-muted"><i
                                                            class="icon-bx-phone mr-1"></i>{{ $details['phone'] }}</span><br>
                                                @endif
                                                @if (!empty($details['operating_hours']))
                                                    <span class="text-muted"><i class="icon-bx-time mr-1"></i>Hours:
                                                        {{ $details['operating_hours'] }}</span><br>
                                                @endif
                                                @if (!empty($details['instructions']))
                                                    <span class="text-info font-size-11"><i
                                                            class="icon-bx-info-circle mr-1"></i>{{ $details['instructions'] }}</span>
                                                @endif
                                            </address>
                                        @else
                                            <address>
                                                <strong>{{ $order->sfirstname ?? '' }}
                                                    {{ $order->slastname ?? '' }}</strong><br>
                                                {{ $order->sstreetaddress1 ?? '' }}<br>
                                                @if (!empty($order->sstreetaddress2))
                                                    {{ $order->sstreetaddress2 }}<br>
                                                @endif
                                                {{ $order->scity ?? '' }}@if (!empty($order->spostcode))
                                                    , {{ $order->spostcode }}
                                                @endif
                                                <br>
                                                {{ $order->scountry ?? '' }}
                                            </address>
                                        @endif
                                    </div>
                                @else
                                    <div class="od-address-section">
                                        <p class="od-address-label">Shipping Address</p>
                                        <address>
                                            <strong>{{ $order->sfirstname }} {{ $order->slastname }}</strong><br>
                                            {{ $order->sstreetaddress1 }}<br>
                                            @if ($order->sstreetaddress2)
                                                {{ $order->sstreetaddress2 }}<br>
                                            @endif
                                            {{ $order->scity }}@if ($order->spostcode)
                                                , {{ $order->spostcode }}
                                            @endif
                                            <br>
                                            {{ $order->scountry }}
                                        </address>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ── CUSTOMER ORDER NOTES ── --}}
                <div class="card mb-4" @if (!empty($order->ordernotes)) style="border-left: 4px solid #f1b44c;" @endif>
                    <div class="od-card-header"
                        @if (!empty($order->ordernotes)) style="background: rgba(241, 180, 76, 0.08);" @endif>
                        <h6 class="od-card-header-title" @if (!empty($order->ordernotes)) style="color: #b9770e;" @endif>
                            <i class="icon-bx-comment-detail"
                                @if (!empty($order->ordernotes)) style="color: #f1b44c;" @endif></i> Customer Order Notes
                        </h6>
                        @if (!empty($order->ordernotes))
                            <span class="badge badge-soft-warning font-size-11">Special Instructions</span>
                        @else
                            <span class="badge badge-soft-secondary font-size-11">None</span>
                        @endif
                    </div>
                    <div class="card-body px-4 py-3">
                        @if (!empty($order->ordernotes))
                            <div class="p-3 bg-light text-dark font-size-13"
                                style="white-space: pre-wrap; line-height: 1.6; border: 1px solid #e9ebec;">
                                {{ $order->ordernotes }}</div>
                        @else
                            <p class="text-muted font-size-13 mb-0 fst-italic">No order notes provided by customer.</p>
                        @endif
                    </div>
                </div>

                {{-- ── TRACKING DETAILS ── --}}
                <div class="card mb-4">
                    <div class="od-card-header">
                        <h6 class="od-card-header-title">
                            <i class="icon-bx-map"></i> Tracking Details
                        </h6>
                    </div>
                    <div class="card-body pb-0">
                        <form method="post" action="{{ route('updatetrackingdetails', $order->id) }}"
                            onsubmit="return ValidatForm()">
                            @csrf
                            <div class="row od-tracking-row">
                                <div class="col-md-4">
                                    <label class="od-label">Tracking No</label>
                                    <input type="text" name="trackingno" class="form-control form-control-sm"
                                        value="{{ $order->trackingno }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="od-label">Tracking Link</label>
                                    <input type="text" name="trackingurl" id="trackingurl"
                                        class="form-control form-control-sm" value="{{ $order->trackingurl }}">
                                    <small id="url_error" class="text-danger d-block mt-1"></small>
                                </div>
                                <div class="col-md-4">
                                    <label class="od-label">Tracking Notes</label>
                                    <input type="text" name="trackingdetails" class="form-control form-control-sm"
                                        value="{{ $order->trackingdetails }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="od-label">Ship Via</label>
                                    <input type="text" name="ship_via" class="form-control form-control-sm"
                                        value="{{ $order->ship_via }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="od-label">F.O.B</label>
                                    <input type="text" name="fob" class="form-control form-control-sm"
                                        value="{{ $order->fob }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="od-label">Terms</label>
                                    <input type="text" name="terms" class="form-control form-control-sm"
                                        value="{{ $order->terms }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="od-label">SLS REP</label>
                                    <input type="text" name="sls_rep" class="form-control form-control-sm"
                                        value="{{ $order->sls_rep }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="od-label">U/M</label>
                                    <input type="text" name="um" class="form-control form-control-sm"
                                        value="{{ $order->um }}">
                                </div>
                            </div>
                            <div class="border-top pt-3 pb-3 mt-2">
                                <button class="btn btn-primary btn-sm waves-effect waves-light">
                                    <i class="icon-bx-save mr-1"></i> Save Tracking
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- ── REFUND HISTORY ── --}}
                @if (isset($refunds) && $refunds->isNotEmpty())
                    <div class="card mb-4">
                        <div class="od-card-header">
                            <h6 class="od-card-header-title">
                                <i class="icon-bx-revision" style="color:#f1b44c;"></i> Refund History
                            </h6>
                            <a href="{{ route('admin.refund.show', $order->id) }}"
                                class="btn btn-warning btn-sm waves-effect waves-light">
                                <i class="icon-mdi-plus mr-1"></i> Add / Manage
                            </a>
                        </div>
                        <div class="card-body p-0">
                            <table class="table od-items-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th class="text-right">Amount (USD)</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($refunds as $r)
                                        <tr>
                                            <td class="text-muted">{{ $r->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge badge-soft-secondary">
                                                    {{ \App\Models\Refund::TYPES[$r->type] ?? ucfirst($r->type) }}
                                                </span>
                                            </td>
                                            <td class="text-right font-weight-600">${{ number_format($r->amount, 2) }}
                                            </td>
                                            <td class="text-muted">{{ $r->reason ?: '—' }}</td>
                                            <td>
                                                @php
                                                    $rb =
                                                        $r->status === 'succeeded'
                                                            ? 'success'
                                                            : ($r->status === 'failed'
                                                                ? 'danger'
                                                                : 'warning');
                                                @endphp
                                                <span
                                                    class="badge badge-soft-{{ $rb }}">{{ ucfirst($r->status) }}</span>
                                            </td>
                                            <td class="text-muted">{{ $r->notes ?: '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr style="background:#fff8f5;">
                                        <td colspan="2" class="text-right font-weight-600 py-3"
                                            style="font-size:13px; color:#74788d; border-top:2px solid #eff2f7;">
                                            Total Refunded
                                        </td>
                                        <td class="text-right font-weight-700 py-3 text-danger"
                                            style="font-size:14px; border-top:2px solid #eff2f7;">
                                            ${{ number_format($totalRefunded, 2) }}
                                        </td>
                                        <td colspan="3" style="border-top:2px solid #eff2f7;"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif

            </div>{{-- /col-xl-8 --}}

            {{-- ─────────────────────────────────────────────────────
             RIGHT SIDEBAR — Actions · Summary · Addresses · Invoice
        ───────────────────────────────────────────────────── --}}
            <div class="col-xl-4 col-lg-5">
                <div class="od-sidebar">

                    {{-- ── ORDER ACTIONS ── --}}
                    <div class="card mb-4">
                        <div class="od-card-header">
                            <h6 class="od-card-header-title">
                                <i class="icon-bx-cog"></i> Order Actions
                            </h6>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{ route('adminorderupdate', $order->id) }}">
                                @csrf
                                <input type="hidden" name="purchasedoc" value="{{ $order->purchasedoc }}">
                                <input type="hidden" name="email" value="{{ $order->email }}">
                                <input type="hidden" name="price" value="{{ $order->totalamount }}">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="od-label">Order Status</label>
                                            <select class="form-control form-control-sm" name="status">
                                                @foreach ($all_status as $key => $value)
                                                    <option value="{{ $key }}"
                                                        {{ $order->status == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="od-label">PO Number</label>
                                            <input type="text" name="po_no" class="form-control form-control-sm"
                                                value="{{ $order->purchaseno }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="od-label">Spire Order Number</label>
                                    <input type="text" name="spier_order_number" class="form-control form-control-sm"
                                        value="{{ $order->spier_order_number ?? '' }}">
                                </div>

                                <div class="mb-3">
                                    <label class="od-label">Customer Order Notes</label>
                                    <textarea name="ordernotes" class="form-control form-control-sm" rows="3"
                                        placeholder="Order notes or instructions...">{{ $order->ordernotes }}</textarea>
                                </div>

                                <button class="btn btn-primary btn-sm btn-block waves-effect waves-light">
                                    <i class="icon-bx-check mr-1"></i> Update Order
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- ── STRIPE PAYMENT LINK (PO Orders) ── --}}
                    @if ($order->payment_type === 'Purchase Order' && in_array($order->status, ['pending', 'awaiting_payment']))
                        <div class="card mb-4" style="border: 1px solid #f1b44c;">
                            <div class="od-card-header" style="background: rgba(241, 180, 76, 0.08);">
                                <h6 class="od-card-header-title" style="color: #b9770e;">
                                    <i class="icon-bx-credit-card" style="color: #f1b44c;"></i> Stripe Payment Link
                                </h6>
                                <span class="badge badge-soft-warning font-size-11">PO Pending</span>
                            </div>
                            <div class="card-body px-4 py-3">
                                <p class="text-muted font-size-12 mb-3">
                                    Generate and share a secure Stripe payment link for this purchase order. Anyone with the
                                    link can pay via credit or debit card.
                                </p>

                                <div class="form-group mb-3">
                                    <label class="od-label">Sharable Stripe URL</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" id="stripePaymentLinkInput"
                                            class="form-control form-control-sm"
                                            value="{{ $order->stripe_payment_link ?? '' }}"
                                            placeholder="Click Copy or Send to generate link" readonly>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                id="btnCopyPaymentLink" title="Copy Link to Clipboard">
                                                <i class="icon-bx-copy mr-1"></i> Copy Link
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <button type="button"
                                    class="btn btn-warning btn-sm btn-block waves-effect waves-light font-weight-600"
                                    id="btnSendPaymentLink">
                                    <i class="icon-bx-mail-send mr-1"></i> Send Payment Link to Customer
                                </button>
                                <small class="text-muted d-block text-center mt-2 font-size-11">
                                    <i class="icon-bx-envelope mr-1"></i> Will email to:
                                    <strong>{{ $order->email }}</strong>
                                </small>
                            </div>
                        </div>
                    @endif

                    {{-- ── ORDER SUMMARY ── --}}
                    <div class="card mb-4">
                        <div class="od-card-header">
                            <h6 class="od-card-header-title">
                                <i class="icon-bx-receipt"></i> Order Summary
                            </h6>
                        </div>
                        <div class="card-body px-4 py-3">
                            <div class="od-meta d-flex justify-content-between align-items-center">
                                <span class="od-meta-label">Subtotal</span>
                                <span class="od-meta-value">${{ number_format($order->subtotal, 2) }}</span>
                            </div>

                            @if (!empty($order->discountamount) && $order->discountamount > 0)
                                @php
                                    $subtotalAfterDiscount = max(
                                        0,
                                        (float) $order->subtotal - (float) $order->discountamount,
                                    );
                                @endphp
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">
                                        Discount
                                        @if (!empty($order->couponcode))
                                            <span
                                                class="badge badge-soft-success font-size-10 ml-1">{{ $order->couponcode }}</span>
                                        @endif
                                        <span
                                            class="text-success font-weight-bold ml-1">(-${{ number_format($order->discountamount, 2) }})</span>
                                    </span>
                                    <span class="od-meta-value">${{ number_format($subtotalAfterDiscount, 2) }}</span>
                                </div>
                            @endif

                            @if ($order->tax)
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Tax</span>
                                    <span class="od-meta-value">${{ number_format($order->tax, 2) }}</span>
                                </div>
                            @endif

                            @if (($order->delivery_method ?? 'shipping') === 'pickup')
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Delivery</span>
                                    <span class="badge badge-soft-success font-size-11">FREE (Store Pickup)</span>
                                </div>
                            @elseif($order->shipping)
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Shipping</span>
                                    <span class="od-meta-value">${{ number_format($order->shipping, 2) }}</span>
                                </div>
                            @endif

                            <div class="od-meta od-meta-total d-flex justify-content-between align-items-center
                                    mt-1 pt-2"
                                style="border-top:2px solid #eff2f7;">
                                <span class="od-meta-label">Total <span
                                        class="text-muted font-weight-400">(USD)</span></span>
                                <span class="od-meta-value text-primary" style="font-size:17px;">
                                    ${{ number_format($order->totalamount, 2) }}
                                </span>
                            </div>

                            @if (isset($totalRefunded) && $totalRefunded > 0)
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Refunded</span>
                                    <span
                                        class="od-meta-value text-danger">-${{ number_format($totalRefunded, 2) }}</span>
                                </div>
                            @endif

                            <hr class="od-divider mt-3 mb-3">

                            <div class="od-meta d-flex justify-content-between align-items-center">
                                <span class="od-meta-label">Type</span>
                                <span class="od-meta-value">{{ $order->payment_type }}</span>
                            </div>

                            @php
                                $pmMethod =
                                    optional($orderpaymentdetail)->payment_method ??
                                    ($order->payment_type === 'Online Paid' ? 'Stripe' : null);
                                $pmTxnId = optional($orderpaymentdetail)->txn_id ?? $order->payment_intent_id;
                                $pmStatus = optional($orderpaymentdetail)->stripe_status ?? $order->stripe_status;
                            @endphp

                            @if (!empty($pmMethod))
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Method</span>
                                    <span class="od-meta-value">{{ $pmMethod }}</span>
                                </div>
                            @endif

                            @if (!empty($pmTxnId))
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Transaction</span>
                                    <span class="od-meta-value text-break"
                                        style="font-family: SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', 'Courier New', monospace; font-size: 11.5px;">
                                        {{ $pmTxnId }}
                                        <a href="javascript:void(0);"
                                            onclick="navigator.clipboard.writeText('{{ $pmTxnId }}'); if(typeof toastr !== 'undefined'){ toastr.success('Transaction ID copied!'); }"
                                            class="text-muted ml-1" title="Copy Transaction ID">
                                            <i class="icon-bx-copy"></i>
                                        </a>
                                    </span>
                                </div>
                            @endif

                            @if (!empty($pmStatus))
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">Payment Status</span>
                                    @php
                                        $badgeColor =
                                            $pmStatus === 'succeeded'
                                                ? 'success'
                                                : ($pmStatus === 'failed'
                                                    ? 'danger'
                                                    : 'warning');
                                    @endphp
                                    <span class="badge badge-soft-{{ $badgeColor }} font-size-11">
                                        {{ ucfirst($pmStatus) }}
                                    </span>
                                </div>
                            @endif

                            @if ($order->payment_type === 'Purchase Order' && $order->purchaseno)
                                <div class="od-meta d-flex justify-content-between align-items-center">
                                    <span class="od-meta-label">PO Number</span>
                                    <span class="od-meta-value">{{ $order->purchaseno }}</span>
                                </div>
                            @endif

                            @if ($order->payment_type === 'Purchase Order' && $order->purchasedoc)
                                @php $docExists = Storage::disk()->exists('/uploads/orders/'.$order->purchasedoc); @endphp
                                @if ($docExists)
                                    <div class="od-meta d-flex justify-content-between align-items-center">
                                        <span class="od-meta-label">PO Document</span>
                                        <a href="{{ asset('storage/uploads/orders/' . $order->purchasedoc) }}"
                                            target="_blank" class="font-size-12">
                                            <i class="icon-mdi-download mr-1"></i> Download
                                        </a>
                                    </div>
                                @endif
                            @endif

                        </div>
                        <div class="card-footer bg-transparent border-top" style="padding:12px 20px;">
                            <a href="{{ route('admin.invoice', $order->id) }}"
                                class="btn btn-primary btn-sm btn-block waves-effect">
                                <i class="icon-bx-printer mr-1"></i> View / Print Invoice
                            </a>
                        </div>
                    </div>

                    {{-- ── INVOICE TYPE ── --}}
                    <div class="card mb-4">
                        <div class="od-card-header">
                            <h6 class="od-card-header-title">
                                <i class="icon-bx-file"></i> Invoice Type
                            </h6>
                        </div>
                        <div class="card-body">
                            <form method="post" action="{{ route('adminOrderInvoiceTypeUpdate', $order->id) }}"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="custom-control custom-radio">
                                    <input type="radio" class="custom-control-input" value="1"
                                        name="invoice_type" id="inv_upload"
                                        {{ $order->invoice_type == '1' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="inv_upload" style="font-size:13px;">
                                        Upload Invoice
                                        @if ($order->invoice_type == '1')
                                            <span class="badge badge-soft-success ml-1">Active</span>
                                        @endif
                                    </label>
                                </div>

                                <div class="custom-control custom-radio mb-3">
                                    <input type="radio" class="custom-control-input" value="2"
                                        name="invoice_type" id="inv_generate"
                                        {{ $order->invoice_type == '2' ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="inv_generate" style="font-size:13px;">
                                        Generate Automatically
                                        @if ($order->invoice_type == '2')
                                            <span class="badge badge-soft-success ml-1">Active</span>
                                        @endif
                                    </label>
                                </div>

                                <div class="mb-3">
                                    <input id="invoice_file" accept="application/pdf" name="invoice_file" type="file"
                                        class="form-control-file" style="font-size:13px;"
                                        {{ $order->invoice_type == '1' ? '' : 'disabled' }}>
                                    @error('invoice_file')
                                        <span class="text-danger" style="font-size:12px;">{{ $message }}</span>
                                    @enderror
                                </div>

                                <button class="btn btn-primary btn-sm btn-block waves-effect waves-light">
                                    <i class="icon-bx-upload mr-1"></i> Save Invoice Settings
                                </button>
                            </form>
                        </div>
                    </div>

                </div>{{-- /od-sidebar --}}
            </div>{{-- /col-xl-4 --}}

        </div>{{-- /row --}}
    </div>{{-- /container-fluid --}}

    <script>
        (function() {
            function ValidatForm() {
                var url = document.getElementById('trackingurl').value;
                var err = document.getElementById('url_error');
                if (url && !/^(https?|s?ftp):\/\/.+$/i.test(url)) {
                    err.innerHTML = 'Please enter a valid URL — e.g. https://www.example.com/';
                    return false;
                }
                err.innerHTML = '';
                return true;
            }

            window.ValidatForm = ValidatForm;

            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('input[name="invoice_type"]').forEach(function(el) {
                    el.addEventListener('change', function() {
                        document.getElementById('invoice_file').disabled = (this.value !== '1');
                    });
                });

                // Stripe Payment Link handlers (Admin)
                var btnCopy = document.getElementById('btnCopyPaymentLink');
                var btnSend = document.getElementById('btnSendPaymentLink');
                var inputLink = document.getElementById('stripePaymentLinkInput');

                if (btnCopy) {
                    btnCopy.addEventListener('click', function() {
                        if (inputLink && inputLink.value) {
                            navigator.clipboard.writeText(inputLink.value).then(function() {
                                if (typeof toastr !== 'undefined') {
                                    toastr.success('Stripe payment link copied to clipboard!');
                                } else {
                                    alert('Payment link copied to clipboard!');
                                }
                            }).catch(function() {
                                inputLink.select();
                                document.execCommand('copy');
                                if (typeof toastr !== 'undefined') {
                                    toastr.success('Stripe payment link copied to clipboard!');
                                }
                            });
                        } else {
                            var originalText = btnCopy.innerHTML;
                            btnCopy.disabled = true;
                            btnCopy.innerHTML =
                                '<i class="icon-bx-loader bx-spin mr-1"></i> Generating...';
                            fetch('{{ route('admin.order.get-payment-link', $order->id) }}', {
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest'
                                    }
                                })
                                .then(function(res) {
                                    return res.json();
                                })
                                .then(function(data) {
                                    btnCopy.disabled = false;
                                    btnCopy.innerHTML = originalText;
                                    if (data.success && data.payment_link) {
                                        inputLink.value = data.payment_link;
                                        navigator.clipboard.writeText(data.payment_link);
                                        if (typeof toastr !== 'undefined') {
                                            toastr.success(
                                                'Stripe payment link generated and copied to clipboard!'
                                            );
                                        }
                                    } else {
                                        if (typeof toastr !== 'undefined') {
                                            toastr.error(data.message ||
                                                'Could not generate payment link.');
                                        }
                                    }
                                })
                                .catch(function() {
                                    btnCopy.disabled = false;
                                    btnCopy.innerHTML = originalText;
                                    if (typeof toastr !== 'undefined') {
                                        toastr.error('Error generating payment link.');
                                    }
                                });
                        }
                    });
                }

                if (btnSend) {
                    btnSend.addEventListener('click', function() {
                        var originalText = btnSend.innerHTML;
                        btnSend.disabled = true;
                        btnSend.innerHTML = '<i class="icon-bx-loader bx-spin mr-1"></i> Sending...';

                        fetch('{{ route('admin.order.send-payment-link', $order->id) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(function(res) {
                                return res.json();
                            })
                            .then(function(data) {
                                btnSend.disabled = false;
                                btnSend.innerHTML = originalText;
                                if (data.success) {
                                    if (inputLink && data.payment_link) {
                                        inputLink.value = data.payment_link;
                                    }
                                    if (typeof toastr !== 'undefined') {
                                        toastr.success(data.message ||
                                            'Payment link sent to customer successfully!');
                                    } else {
                                        alert('Payment link sent to customer successfully!');
                                    }
                                } else {
                                    if (typeof toastr !== 'undefined') {
                                        toastr.error(data.message ||
                                            'Failed to send payment link.');
                                    } else {
                                        alert(data.message || 'Failed to send payment link.');
                                    }
                                }
                            })
                            .catch(function() {
                                btnSend.disabled = false;
                                btnSend.innerHTML = originalText;
                                if (typeof toastr !== 'undefined') {
                                    toastr.error('Error sending payment link.');
                                }
                            });
                    });
                }
            });
        })();
    </script>

@endsection
