@extends('layouts.frontend')

@section('title', 'Payment – Order ' . $order->orderno)

@section('content')
<div class="ps-shopping">

    <!-- HERO -->
    <!-- <section class="hero-banner py-4 text-center"
        style="background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),url({{ URL::asset('frontend/img/slide1.jpg') }});background-size:cover;background-position:center;">
        <div class="container">
            <h1 class="text-white font-weight-bold mb-1">Payment</h1>
            <p class="text-white-50 mb-0">Complete your order</p>
        </div>
    </section> -->

    <div class="container py-5">
        <div class="row justify-content-center">

            <!-- ========================
                 LEFT: Payment Methods
            ========================= -->
            <div class="col-12 col-md-7 col-lg-8 mb-4">

                {{-- Flash messages --}}
                @if(session('alerterror'))
                    <div class="alert alert-danger">{{ session('alerterror') }}</div>
                @endif
                @if(session('alertsuccess'))
                    <div class="alert alert-success">{{ session('alertsuccess') }}</div>
                @endif

                <!-- Delivery / Address summary -->
                <div class="card shadow-sm mb-4">
                    @if(($order->delivery_method ?? 'shipping') === 'pickup')
                        <div class="card-header bg-light border py-2 px-4 d-flex justify-content-between align-items-center">
                            <small class="font-weight-bold">
                                <i class="icon-map-pin mr-1 text-success"></i>PICKUP LOCATION
                                <span class="badge badge-success text-white ml-2" style="font-size:10px; padding:3px 6px;">FREE STORE PICKUP</span>
                            </small>
                            <a href="{{ route('checkout') }}" class="small text-primary">Change</a>
                        </div>
                        <div class="card-body py-3 px-4 small">
                            @php
                                $outlet = $order->pickupOutlet;
                                $details = is_array($order->shipping_details) ? $order->shipping_details : json_decode($order->shipping_details, true);
                                $outletName = $outlet->name ?? ($details['outlet_name'] ?? ($order->slastname ?: 'Cancard Pickup Outlet'));
                                $outletAddr = $outlet->full_address ?? ($details['outlet_address'] ?? ($order->sstreetaddress1 . ($order->scity ? ', ' . $order->scity : '') . ($order->scountry ? ', ' . $order->scountry : '')));
                                $outletPhone = $outlet->phone ?? ($details['phone'] ?? null);
                                $outletHours = $outlet->operating_hours ?? ($details['operating_hours'] ?? null);
                                $outletInstructions = $outlet->instructions ?? ($details['instructions'] ?? null);
                            @endphp
                            <div class="font-weight-bold text-dark font-size-14 mb-1">
                                <i class="icon-store mr-1 text-success"></i>{{ $outletName }}
                            </div>
                            <div class="text-muted mb-1">
                                <i class="icon-map-marker mr-1"></i>{{ $outletAddr }}
                            </div>
                            @if($outletPhone || $outletHours)
                                <div class="text-muted mb-1">
                                    @if($outletPhone)
                                        <span class="mr-3"><i class="icon-phone mr-1"></i>{{ $outletPhone }}</span>
                                    @endif
                                    @if($outletHours)
                                        <span><i class="icon-clock mr-1"></i>{{ $outletHours }}</span>
                                    @endif
                                </div>
                            @endif
                            @if($outletInstructions)
                                <div class="alert alert-info py-1 px-2 mb-0 mt-2">
                                    <i class="icon-info-circle mr-1"></i>{{ $outletInstructions }}
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="card-header bg-light border py-2 px-4 d-flex justify-content-between align-items-center">
                            <small class="font-weight-bold"><i class="icon-map-marker mr-1 text-primary"></i>SHIPPING TO</small>
                            <a href="{{ route('checkout') }}" class="small text-primary">Change</a>
                        </div>
                        <div class="card-body py-2 px-4 small">
                            {{ $order->sfirstname ?: $order->bfirstname }} {{ $order->slastname ?: $order->blastname }} &mdash;
                            {{ $order->sstreetaddress1 }}@if($order->sstreetaddress2), {{ $order->sstreetaddress2 }}@endif,
                            {{ $order->scity }}, {{ $order->scountry }}
                            @if($order->spostcode) {{ $order->spostcode }}@endif
                        </div>
                    @endif
                </div>

                <!-- Payment Method Selector -->
                <div class="card shadow-sm mb-0">
                    <div class="card-header bg-light border font-weight-bold px-4 py-2">
                        <h5 class="mb-0 text-white"><i class="icon-credit-card mr-2"></i>Payment Method</h5>
                    </div>
                    <div class="card-body border p-0">

                        <!-- Method tabs -->
                        <div class="d-flex border-bottom w-100" id="payment-method-tabs">
                            @if(!$isCreditApproved)
                                <div id="tab-po"
                                     class="payment-tab-btn disabled-tab py-2 px-4"
                                     style="width:50%; flex:0 0 50%; max-width:50%; border-radius:0; border-right:1px solid #dee2e6; background:#fafbfc; border-top:3px solid transparent;">
                                    <div class="d-flex align-items-center">
                                        <i class="icon-file-invoice mr-2 text-secondary" style="font-size:1.15rem;"></i>
                                        <strong class="text-dark">Purchase Order</strong>
                                        @if(auth()->user()->isCreditPending())
                                            <span class="badge badge-warning text-dark ml-2 px-2 py-1" id="tab-po-badge" style="font-size:10px; font-weight:700; text-transform:uppercase;">Pending Review</span>
                                        @elseif(auth()->user()->isCreditRevoked())
                                            {{--<span class="badge badge-danger ml-2 px-2 py-1" id="tab-po-badge" style="font-size:10px; font-weight:700; text-transform:uppercase;">Disabled</span>--}}
                                        @elseif(auth()->user()->isCreditRejected())
                                            <span class="badge badge-secondary ml-2 px-2 py-1" id="tab-po-badge" style="font-size:10px; font-weight:700; text-transform:uppercase;">Declined</span>
                                        @else
                                            <span class="badge badge-secondary ml-2 px-2 py-1" id="tab-po-badge" style="font-size:10px; font-weight:700; text-transform:uppercase;">Disabled</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted" id="tab-po-subtitle">
                                        @if(auth()->user()->isCreditPending())
                                            Credit approval request sent — pay via card or await approval
                                        @elseif(auth()->user()->isCreditRevoked())
                                            Credit disabled — pay via card
                                        @elseif(auth()->user()->isCreditRejected())
                                            Credit request declined — pay via card
                                        @else
                                            Requires credit approval — pay via card
                                        @endif
                                    </div>
                                    @if(auth()->user()->canRequestCreditApproval())
                                    <div id="tab-po-btn-wrap" class="mt-1">
                                        <button type="button" class="btn btn-sm btn-primary font-weight-bold shadow-sm"
                                                id="btn-trigger-credit-modal"
                                                data-toggle="modal" data-target="#requestCreditApprovalModal"
                                                style="border-radius:5px; font-size:0.75rem; padding:3px 10px; line-height:1.4;">
                                            <i class="icon-paper-plane mr-1" style="font-size:0.7rem;"></i> Request Credit Approval
                                        </button>
                                    </div>
                                    @endif
                                </div>
                            @else
                                <button type="button" id="tab-po"
                                        class="btn payment-tab-btn py-3 px-4"
                                        data-method="po"
                                        style="width:50%; flex:0 0 50%; max-width:50%; border-radius:0; border-right:1px solid #dee2e6;">
                                    <i class="icon-file-invoice mr-2 text-secondary"></i>
                                    <strong>Purchase Order</strong>
                                    <div class="small text-muted mt-1">Upload PO document</div>
                                </button>
                            @endif

                            <button type="button" id="tab-online"
                                    class="btn payment-tab-btn py-3 px-4 {{ $isCreditApproved ? '' : 'active' }}"
                                    data-method="online"
                                    style="width:50%; flex:0 0 50%; max-width:50%; border-radius:0;">
                                <i class="icon-cc-stripe mr-2 text-primary"></i>
                                <strong>Pay Online</strong>
                                <div class="small text-muted mt-1">Credit / Debit Card via Stripe</div>
                            </button>
                        </div>

                        <!-- ONLINE PAYMENT PANEL -->
                        <div id="panel-online" class="p-4" style="display:none;">
                            <div id="stripe-message" class="alert alert-danger d-none mb-3"></div>

                            <div id="payment-element" class="mb-3"
                                 style="min-height:56px; padding:12px; border:1px solid #ced4da; border-radius:6px;">
                                <div class="text-center text-muted small py-2">
                                    <span class="spinner-border spinner-border-sm mr-1"></span>
                                    Loading secure payment form…
                                </div>
                            </div>

                            <!-- Acceptance -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="accept-online">
                                <label class="form-check-label small" for="accept-online">
                                    I have read and agree to the
                                    <a href="{{ route('termsandconditions') }}" target="_blank">Terms &amp; Conditions</a>
                                    and <a href="{{ route('privacypolicy') }}" target="_blank">Privacy Policy</a> *
                                </label>
                            </div>

                            <button id="btn-pay-online" type="button"
                                    class="btn btn-primary btn-block py-3">
                                <span id="btn-pay-text">
                                    <i class="icon-lock mr-2"></i>
                                    Pay {{ number_format($order->totalamount, 2) }} {{ $order->currency }}
                                </span>
                                <span id="btn-pay-spinner" style="display:none;">
                                    <span class="spinner-border spinner-border-sm mr-2"></span>
                                    Processing payment…
                                </span>
                            </button>

                            <p class="text-center text-muted small mt-2 mb-0">
                                <i class="icon-shield-alt mr-1"></i>
                                Secured by Stripe. Your card details are never stored on our servers.
                            </p>
                        </div>

                        <!-- PURCHASE ORDER PANEL -->
                        <div id="panel-po" class="p-4">
                            @if(!$isCreditApproved)
                                {{-- Non-approved: show lock message --}}
                                <div class="text-center py-4">
                                    <div class="mb-3">
                                        <span style="display:inline-flex;align-items:center;justify-content:center;
                                                     width:64px;height:64px;border-radius:50%;
                                                     background:rgba(245,158,11,.12);">
                                            <i class="icon-lock" style="font-size:1.8rem;color:#f59e0b;"></i>
                                        </span>
                                    </div>
                                    <h6 class="font-weight-bold text-dark mb-2">Purchase Order Unavailable</h6>
                                    <div class="alert alert-warning d-inline-block text-left" id="po-alert-box" style="max-width:420px;border-radius:8px;">
                                        <i class="icon-exclamation-triangle mr-2"></i>
                                        @if(auth()->user()->isCreditPending())
                                            <strong>Credit approval - approval awaited</strong>
                                        @elseif(auth()->user()->isCreditRevoked())
                                            <strong>Credit Disabled</strong> – Please Pay via Card
                                        @elseif(auth()->user()->isCreditRejected())
                                            <strong>Credit Request Declined</strong> – Please Pay via Card
                                        @else
                                            <strong>Credit Approval Required</strong> – Please Pay via Card
                                        @endif
                                    </div>
                                    <p class="text-muted small mt-2 mb-3">
                                        Once your credit is approved by our team, Purchase Order payment will be enabled for your account.
                                    </p>
                                    @if(auth()->user()->canRequestCreditApproval())
                                    <div id="panel-po-btn-wrap">
                                        <button type="button" class="btn btn-primary btn-sm font-weight-bold shadow-sm"
                                                id="btn-panel-credit-modal"
                                                data-toggle="modal" data-target="#requestCreditApprovalModal">
                                            <i class="icon-paper-plane mr-1"></i> Request Credit Approval
                                        </button>
                                    </div>
                                    @endif
                                </div>
                            @else
                                {{-- Approved: show normal PO form --}}
                                <form id="po-form" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                                    <div class="form-group">
                                        <label class="font-weight-bold">PO Number</label>
                                        <input type="text" name="purchaseno" class="form-control"
                                               placeholder="Enter your Purchase Order number"
                                               value="{{ $order->purchaseno }}">
                                    </div>

                                    <div class="form-group">
                                        <label class="font-weight-bold">PO Document <small class="text-muted">(PDF, DOC, DOCX – max 5MB)</small></label>
                                        <div class="file-upload-wrapper">
                                            <label for="po-doc-upload" class="file-upload-label p-3 d-block text-center"
                                                   style="border:2px dashed #ced4da; border-radius:8px; cursor:pointer;">
                                                <i class="icon-cloud-upload-alt fa-2x mb-2 text-muted d-block"></i>
                                                <span class="d-block text-muted">Click to choose file or drag here</span>
                                                <span class="d-block small text-muted">PDF, DOC, DOCX</span>
                                            </label>
                                            <input type="file" name="purchasedoc" id="po-doc-upload"
                                                   accept=".pdf,.doc,.docx" style="display:none;">
                                            <div id="po-file-preview"></div>
                                        </div>
                                    </div>

                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="accept-po">
                                        <label class="form-check-label small" for="accept-po">
                                            I have read and agree to the
                                            <a href="{{ route('termsandconditions') }}" target="_blank">Terms &amp; Conditions</a>
                                            and <a href="{{ route('privacypolicy') }}" target="_blank">Privacy Policy</a> *
                                        </label>
                                    </div>

                                    {{-- PO / terms errors --}}
                                    <div id="po-message" class="alert d-none mb-3" role="alert"></div>

                                    <button type="submit" id="btn-submit-po"
                                            class="btn btn-success btn-block py-2">
                                        <span id="btn-po-text">
                                            <i class="icon-check mr-2"></i>Place Order with PO
                                        </span>
                                        <span id="btn-po-spinner" style="display:none;">
                                            <span class="spinner-border spinner-border-sm mr-2"></span>
                                            Submitting…
                                        </span>
                                    </button>
                                </form>
                            @endif
                        </div>

                    </div>
                </div>

            </div><!-- /left -->

            <!-- ========================
                 RIGHT: Order Summary
            ========================= -->
            <div class="col-12 col-md-5 col-lg-4">
                <div class="card shadow-sm" style="position:sticky; top:130px;">
                    <div class="card-header bg-primary border px-4 py-3">
                        <h5 class="mb-0 text-white">
                            <i class="icon-receipt mr-2"></i>Order Summary
                        </h5>
                    </div>
                    <div class="card-body border">

                        {{-- Order number --}}
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Order #</span>
                            <strong>{{ $order->orderno }}</strong>
                        </div>
                        @if(($order->delivery_method ?? 'shipping') === 'pickup')
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Delivery</span>
                            <span class="badge badge-success text-white">
                                Local Pickup
                            </span>
                        </div>
                        @endif
                        <hr class="my-2">

                        {{-- Items --}}
                        @foreach($order->order_items()->with('product')->get() as $item)
                            <div class="d-flex justify-content-between border-bottom py-2 small">
                                <div class="flex-grow-1 pr-2">
                                    {{ $item->productname }}
                                    @if($item->optionname) <span class="text-muted">({{ $item->optionname }})</span>@endif
                                    × {{ $item->qty }}
                                </div>
                                <div class="text-nowrap">{{ formatAmount($item->price * $item->qty, 2) }}</div>
                            </div>
                        @endforeach

                        {{-- Amounts --}}
                        <div class="d-flex justify-content-between py-2 small">
                            <span>Subtotal</span>
                            <span>{{ formatAmount($order->subtotal, 2) }}</span>
                        </div>

                        @if($order->discountamount > 0)
                        @php
                            $subtotalAfterDiscount = max(0, (float)$order->subtotal - (float)$order->discountamount);
                        @endphp
                        <div class="d-flex justify-content-between py-2 small">
                            <span>
                                Discount
                                @if(!empty($order->couponcode))
                                    <span class="badge badge-light border ml-1 text-dark" style="font-size:11px;">
                                        {{ $order->couponcode }}
                                    </span>
                                @endif
                                <span class="text-success font-weight-bold ml-1">(-{{ formatAmount($order->discountamount, 2) }})</span>
                            </span>
                            <span><strong>{{ formatAmount($subtotalAfterDiscount, 2) }}</strong></span>
                        </div>
                        @endif

                        @if($order->tax > 0)
                        <div class="d-flex justify-content-between py-2 small">
                            <span>Tax</span>
                            <span>{{ formatAmount($order->tax, 2) }}</span>
                        </div>
                        @endif

                        @if(($order->delivery_method ?? 'shipping') === 'pickup')
                        <div class="d-flex justify-content-between py-2 small">
                            <span>Delivery</span>
                            <span class="text-success font-weight-bold">FREE (Store Pickup)</span>
                        </div>
                        @elseif($order->shipping > 0)
                        <div class="d-flex justify-content-between py-2 small">
                            <span>Shipping</span>
                            <span>{{ formatAmount($order->shipping, 2) }}</span>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between py-2 border-top font-weight-bold">
                            <span>Total</span>
                            <span class="text-success">{{ formatAmount($order->totalamount, 2) }}</span>
                        </div>

                        <hr class="my-2">
                        <div class="text-center">
                            <a href="{{ route('checkout') }}" class="small text-muted">
                                <i class="icon-arrow-left mr-1"></i>Back to Checkout
                            </a>
                        </div>

                    </div>
                </div>
            </div><!-- /right -->

        </div>
    </div>
</div>

<!-- Credit Approval Request Modal -->
<div class="modal fade" id="requestCreditApprovalModal" tabindex="-1" role="dialog" aria-labelledby="requestCreditApprovalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white py-3 px-4">
                <h5 class="modal-title text-white font-weight-bold" id="requestCreditApprovalModalLabel">
                    <i class="icon-file-invoice mr-2"></i>Request Credit Approval
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-credit-approval">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">

                @php
                    $user = auth()->user();
                    $existingCredit = $user ? $user->creditApproval : null;

                    $defaultCompany = $existingCredit->company_name ?? ($order->companyname ?: ($user->company ?? ''));
                    $defaultEmail   = $existingCredit->email ?? ($order->email ?: ($user->email ?? ''));
                    $defaultPhone   = $existingCredit->phone ?? ($order->phone ?: ($user->phoneno ?? ''));
                    $defaultTitle   = $existingCredit->title ?? ($user->title ?? '');
                    $defaultRole    = $existingCredit->role ?? ($user->role ?? '');

                    if (!empty($existingCredit->billing_address)) {
                        $defaultBillingAddress = $existingCredit->billing_address;
                    } elseif (!empty($order->bstreetaddress1)) {
                        $defaultBillingAddress = implode(', ', array_filter([
                            $order->bstreetaddress1,
                            $order->bstreetaddress2,
                            $order->bcity,
                            $order->bprovince_id,
                            $order->bpostcode,
                            $order->bcountry
                        ]));
                    } else {
                        $defaultBillingAddress = implode(', ', array_filter([
                            $user->bill_address1 ?? null,
                            $user->bill_address2 ?? null,
                            $user->bill_city ?? null,
                            $user->bill_state ?? null,
                            $user->bill_zipcode ?? null,
                            $user->bill_country ?? null,
                        ]));
                    }
                @endphp

                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 px-3 mb-3 small d-flex align-items-center">
                        <i class="icon-info-circle mr-2 text-primary fa-lg"></i>
                        <span>Review and complete your company details below. Clicking <strong>Submit Request</strong> will dispatch your request to <strong>sales@cancard.com</strong> for Purchase Order credit review.</span>
                    </div>

                    <div class="alert alert-light border small text-muted mb-3 py-2 px-3">
                        <i class="icon-shield-alt mr-1 text-secondary"></i>
                        <em>Note: Information entered here is stored exclusively for credit approval and will not change your customer profile.</em>
                    </div>

                    <div id="credit-modal-alert" class="alert d-none mb-3"></div>

                    <div class="row">
                        <!-- Company Name -->
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold small text-secondary mb-1">
                                Company Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="company_name" class="form-control"
                                   value="{{ $defaultCompany }}" placeholder="e.g. Acme Corp" required>
                        </div>

                        <!-- Title -->
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold small text-secondary mb-1">
                                Title
                            </label>
                            <input type="text" name="title" class="form-control"
                                   value="{{ $defaultTitle }}" placeholder="e.g. Purchasing Manager, Director">
                        </div>

                        <!-- Email -->
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold small text-secondary mb-1">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ $defaultEmail }}" placeholder="finance@company.com" required>
                        </div>

                        <!-- Phone -->
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold small text-secondary mb-1">
                                Phone <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="phone" class="form-control"
                                   value="{{ $defaultPhone }}" placeholder="(555) 000-0000" required>
                        </div>

                        <!-- Role -->
                        <div class="col-12 col-md-6 mb-3">
                            <label class="font-weight-bold small text-secondary mb-1">
                                Role
                            </label>
                            <input type="text" name="role" class="form-control"
                                   value="{{ $defaultRole }}" placeholder="e.g. Buyer, AP Specialist, Department Head">
                        </div>

                        <!-- Billing Address -->
                        <div class="col-12 mb-3">
                            <label class="font-weight-bold small text-secondary mb-1">
                                Billing Address <span class="text-danger">*</span>
                            </label>
                            <textarea name="billing_address" class="form-control" rows="2"
                                      placeholder="Street Address, City, Province/State, Postal/Zip Code, Country" required>{{ $defaultBillingAddress }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light d-flex justify-content-end py-3 px-4">
                    <button type="button" class="btn btn-light mr-2 font-weight-bold" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4" id="btn-submit-credit-approval">
                        <span id="credit-submit-text"><i class="icon-paper-plane mr-1"></i> Submit Request</span>
                        <span id="credit-submit-spinner" style="display:none;">
                            <span class="spinner-border spinner-border-sm mr-1"></span> Submitting...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>

{!! JsValidator::formRequest('App\Http\Requests\Frontend\PurchaseOrderRequest', '#po-form') !!}

<script>
(function ($) {
    'use strict';

    const stripePublishableKey = '{{ config("services.stripe.key") }}';
    const stripe   = stripePublishableKey ? Stripe(stripePublishableKey) : null;
    const orderId  = {{ $order->id }};
    let stripeElements;

    /* ================================================================
       TAB SWITCHING
    ================================================================ */
    function activateTab(method) {
        $('.payment-tab-btn').removeClass('active bg-light');
        $('#panel-online, #panel-po').hide();

        if (method === 'online') {
            $('#tab-online').addClass('active bg-light');
            $('#panel-online').show();
            initStripe();
        } else {
            $('#tab-po').addClass('active bg-light');
            $('#panel-po').show();
        }
    }

    $(document).on('click', '.payment-tab-btn', function () {
        activateTab($(this).data('method'));
    });

    /* ================================================================
       STRIPE PAYMENT INTENT
    ================================================================ */
    let stripeInitialised = false;

    // Intent is created lazily – only when the user explicitly switches to the
    // "Pay Online" tab. This prevents incomplete intents accumulating in Stripe
    // for customers who ultimately pay via Purchase Order.
    function initStripe() {
        if (stripeInitialised) return;
        if (!stripe) {
            showStripeMsg('Online payment is not configured. Please use Purchase Order instead.');
            return;
        }
        stripeInitialised = true;

        $.ajax({
            url:    `/checkout/payment/${orderId}/intent`,
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            success: function (res) {
                if (!res.success) {
                    stripeInitialised = false; // allow retry
                    showStripeMsg(res.message || 'Unable to initialise payment.');
                    return;
                }
                stripeElements = stripe.elements({ clientSecret: res.client_secret });
                const el = stripeElements.create('payment');
                el.mount('#payment-element');
            },
            error: function (xhr) {
                stripeInitialised = false; // allow retry after network error
                const msg = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : 'Unable to load payment form. Please try again.';
                showStripeMsg(msg);
            }
        });
    }

    function showStripeMsg(msg, type = 'danger') {
        $('#stripe-message').removeClass('d-none alert-danger alert-success')
            .addClass('alert-' + type).text(msg);
    }

    /* ================================================================
       PAY ONLINE BUTTON
    ================================================================ */
    $('#btn-pay-online').on('click', async function () {
        if (!$('#accept-online').is(':checked')) {
            showStripeMsg('Please accept the terms and conditions.', 'warning');
            return;
        }
        if (!stripeElements) {
            showStripeMsg('Payment form not ready. Please wait a moment.');
            return;
        }

        $('#stripe-message').addClass('d-none');
        $('#btn-pay-online').prop('disabled', true);
        $('#btn-pay-text').hide();
        $('#btn-pay-spinner').show();

        const { error, paymentIntent } = await stripe.confirmPayment({
            elements: stripeElements,
            confirmParams: { return_url: window.location.origin + '/order-success' },
            redirect: 'if_required',
        });

        if (error) {
            showStripeMsg(error.message);
            $('#btn-pay-online').prop('disabled', false);
            $('#btn-pay-text').show();
            $('#btn-pay-spinner').hide();
            return;
        }

        if (paymentIntent && paymentIntent.status === 'succeeded') {
            // Confirm on backend
            const res = await fetch('/checkout/payment/confirm', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                body: JSON.stringify({
                    order_id:          orderId,
                    payment_intent_id: paymentIntent.id,
                }),
            });
            const data = await res.json();
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                showStripeMsg(data.message || 'Payment confirmed but order update failed. Contact support.');
                $('#btn-pay-online').prop('disabled', false);
                $('#btn-pay-text').show();
                $('#btn-pay-spinner').hide();
            }
        } else {
            showStripeMsg('Payment was not completed. Please try again.');
            $('#btn-pay-online').prop('disabled', false);
            $('#btn-pay-text').show();
            $('#btn-pay-spinner').hide();
        }
    });

    /* ================================================================
       PURCHASE ORDER – helpers
    ================================================================ */
    function showPoMsg(msg, type = 'danger') {
        const $el = $('#po-message');
        $el.removeClass('d-none alert-danger alert-success alert-warning')
            .addClass('alert-' + type).text(msg);
        const el = $el[0];
        if (el && typeof el.scrollIntoView === 'function') {
            el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }

    function resetPoBtn() {
        $('#btn-submit-po').prop('disabled', false);
        $('#btn-po-text').show();
        $('#btn-po-spinner').hide();
    }

    function submitPoAjax(form) {
        if (!$('#accept-po').is(':checked')) {
            showPoMsg('Please accept the terms and conditions.', 'warning');
            return;
        }

        $('#btn-submit-po').prop('disabled', true);
        $('#btn-po-text').hide();
        $('#btn-po-spinner').show();

        $.ajax({
            url:         '{{ route("checkout.payment.po") }}',
            type:        'POST',
            data:        new FormData(form),
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message || 'Order placed!');
                    window.location.href = res.redirect;
                } else {
                    showPoMsg(res.message || 'Could not place order.');
                    resetPoBtn();
                }
            },
            error: function (xhr) {
                const err = xhr.responseJSON;
                if (err && err.errors) {
                    $.each(err.errors, function (k, v) { showPoMsg(v[0]); });
                } else {
                    showPoMsg('Submission failed. Please try again.');
                }
                resetPoBtn();
            }
        });
    }

    /* ================================================================
       FILE UPLOAD PREVIEW
    ================================================================ */
    $('#po-doc-upload').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const size = (file.size / 1024).toFixed(1) + ' KB';
        $('#po-file-preview').html(
            `<div class="d-flex align-items-center mt-2 p-2 bg-light rounded small">
                <i class="icon-file mr-2 text-primary"></i>
                <span class="flex-grow-1">${file.name}</span>
                <span class="text-muted mr-2">${size}</span>
                <button type="button" class="btn btn-sm btn-link text-danger p-0" id="remove-po-file">Remove</button>
            </div>`
        );
    });

    $(document).on('click', '#remove-po-file', function () {
        $('#po-doc-upload').val('');
        $('#po-file-preview').html('');
    });

    /* ================================================================
       INIT
    ================================================================ */
    $(document).ready(function () {
        @if($isCreditApproved)
            activateTab('po'); // credit-approved: default to Purchase Order
        @else
            activateTab('online'); // not approved: default to Pay Online
        @endif

        // Wire JsValidator's submitHandler to our AJAX function so the
        // form is never submitted natively; JsValidator still shows
        // all inline field errors before calling this.
        var poValidator = $('#po-form').data('validator');
        if (poValidator) {
            poValidator.settings.submitHandler = function (form) {
                submitPoAjax(form);
            };
        }
    });

    /* ================================================================
       REQUEST CREDIT APPROVAL MODAL & AJAX
    ================================================================ */
    $('#form-credit-approval').on('submit', function (e) {
        e.preventDefault();

        const $btn = $('#btn-submit-credit-approval');
        const $text = $('#credit-submit-text');
        const $spinner = $('#credit-submit-spinner');
        const $alert = $('#credit-modal-alert');

        $btn.prop('disabled', true);
        $text.hide();
        $spinner.show();
        $alert.addClass('d-none').removeClass('alert-danger alert-success');

        $.ajax({
            url: '{{ route("checkout.payment.request-credit-approval") }}',
            type: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                $btn.prop('disabled', false);
                $text.show();
                $spinner.hide();

                if (res.success) {
                    $('#requestCreditApprovalModal').modal('hide');

                    // Update badge and text on disabled PO tab
                    $('#tab-po-badge').removeClass('badge-secondary badge-danger').addClass('badge-warning text-dark').text('Pending Review');
                    $('#tab-po-subtitle').text('Approval request sent — pay via card or await approval');
                    $('#tab-po-btn-wrap').remove();
                    $('#btn-trigger-credit-modal').remove();

                    // Update PO panel alert box and remove panel button
                    $('#po-alert-box').html('<i class="icon-exclamation-triangle mr-2"></i><strong>Credit approval - approval awaited</strong>');
                    $('#panel-po-btn-wrap').remove();
                    $('#btn-panel-credit-modal').remove();

                    // If SweetAlert2 is available
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Request Submitted!',
                            text: res.message || 'Your credit approval request has been sent to sales@cancard.com.',
                            confirmButtonColor: '#0b5cab'
                        });
                    } else if (typeof toastr !== 'undefined') {
                        toastr.success(res.message);
                    } else {
                        alert(res.message);
                    }
                } else {
                    $alert.removeClass('d-none').addClass('alert-danger').text(res.message || 'Unable to submit request.');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false);
                $text.show();
                $spinner.hide();

                let errMsg = 'Failed to submit request. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                    errMsg = xhr.responseJSON.errors[firstKey][0];
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                $alert.removeClass('d-none').addClass('alert-danger').text(errMsg);
            }
        });
    });

})(jQuery);
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
<style>
.payment-tab-btn { transition:.15s; border:none; text-align:left; }
.payment-tab-btn.active { background:#f8f9fa; border-bottom:3px solid var(--blue-600) !important; }
.payment-tab-btn:hover { background:#f1f3f5; }
#payment-method-tabs > div,
#payment-method-tabs > button {
    width: 50% !important;
    flex: 0 0 50% !important;
    max-width: 50% !important;
    box-sizing: border-box !important;
}
#payment-element { min-height:56px; }
</style>
@endpush
