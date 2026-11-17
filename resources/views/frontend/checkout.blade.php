@extends('layouts.frontend')

@section('content')
<div class="ps-shopping">

    <!-- HERO -->
    <!-- <section class="hero-banner py-4 text-center"
        style="background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),url({{ URL::asset('frontend/img/slide1.jpg') }});background-size:cover;background-position:center;">
        <div class="container">
            <h1 class="text-white font-weight-bold mb-1">Checkout</h1>
            <p class="text-white-50 mb-0">Review your order &amp; shipping details</p>
        </div>
    </section> -->

    <div class="container py-5">
        <div class="my-2">

            @if(session('alertsuccess'))
                <div class="alert alert-success">{{ session('alertsuccess') }}</div>
            @endif
            @if(session('alerterror'))
                <div class="alert alert-danger">{{ session('alerterror') }}</div>
            @endif

            <form id="checkout-form" method="POST" action="{{ route('checkoutstore') }}"
                  enctype="multipart/form-data">
                @csrf
                {{-- payment_type is always ONLINE here; user picks PO/Online on the next step --}}
                <input type="hidden" name="payment_type" value="ONLINE">
                <input type="hidden" name="acceptance" value="1">
                @auth
                    <input type="hidden" name="email" id="auth-checkout-email" value="{{ auth()->user()->email }}">
                @endauth

                <div class="row">

                    <!-- ============================
                         LEFT COLUMN – Addresses
                    ============================= -->
                    <div class="col-12 col-md-7 col-lg-8 mb-4">

                        <!-- DELIVERY OPTION (MOVED ABOVE BILLING ADDRESS) -->
                        <div class="cart-item-card shadow-sm mb-3">
                            <div class="card-header bg-light border font-weight-bold px-3 py-2">
                                <h6 class="mb-0"><i class="icon-truck mr-2"></i>Delivery Option</h6>
                            </div>
                            <div class="card-body border p-2">
                                <div class="row">
                                    <div class="col-12 col-sm-6 mb-0">
                                        <div class="p-2 border rounded delivery-method-choice" id="choice-shipping" style="cursor:pointer; border-width:1px !important; border-color:#dee2e6; background-color:#fff;">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" id="delivery_method_shipping" name="delivery_method" value="shipping">
                                                <label class="custom-control-label font-weight-bold w-100" for="delivery_method_shipping" style="cursor:pointer; margin-bottom:0;">
                                                    <i class="icon-box mr-1 text-primary"></i> Ship to Address
                                                    <div class="text-muted small" style="margin-top:2px;">Delivery to your address</div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6 mb-0">
                                        <div class="p-2 border rounded delivery-method-choice active-delivery" id="choice-pickup" style="cursor:pointer; border-width:1px !important; border-color:#28a745 !important; background-color:#f4fbf7;">
                                            <div class="custom-control custom-radio">
                                                <input type="radio" class="custom-control-input" id="delivery_method_pickup" name="delivery_method" value="pickup" checked>
                                                <label class="custom-control-label font-weight-bold w-100" for="delivery_method_pickup" style="cursor:pointer; margin-bottom:0;">
                                                    <span class="badge badge-success float-right text-white" style="font-size:11px; padding:3px 6px;">FREE</span>
                                                    <i class="icon-map-pin mr-1 text-success"></i> Local Pickup
                                                    <div class="text-muted small" style="margin-top:2px;">Collect from outlet</div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BILLING ADDRESS -->
                        <div class="cart-item-card shadow-sm mb-4">
                            <div class="card-header bg-light border font-weight-bold px-4 py-2">
                                <h5 class="mb-0"><i class="icon-user mr-2"></i>Billing Address</h5>
                            </div>
                            <div class="card-body border">
                                @auth
                                    @if($billingAddresses->isEmpty())
                                        {{-- No saved addresses: show form directly --}}
                                        <fieldset id="billing-form-fieldset">
                                            @include('frontend.checkout-partials.billing-address-form')
                                        </fieldset>
                                    @else
                                        {{-- Has saved addresses: toggle select / add-new --}}
                                        <div class="mb-3 btn-group-toggle" data-toggle="buttons">
                                            <label class="btn btn-sm rounded-pill mr-2 {{ !$billingAddresses->isEmpty() ? 'btn-primary' : 'btn-outline-primary' }}"
                                                   id="lbl-billing-select">
                                                <input type="radio" name="billing_address_type"
                                                       value="select" {{ !$billingAddresses->isEmpty() ? 'checked' : '' }}>
                                                <i class="icon-check-circle mr-1"></i>Saved Address
                                            </label>
                                            <label class="btn btn-sm rounded-pill btn-outline-primary"
                                                   id="lbl-billing-new">
                                                <input type="radio" name="billing_address_type" value="new">
                                                <i class="icon-plus mr-1"></i>Add New
                                            </label>
                                        </div>

                                        <div id="billing-select-section">
                                            <fieldset>
                                                @include('frontend.checkout-partials.address-list', [
                                                    'addressCollection' => $billingAddresses,
                                                    'fieldName'         => 'billing_address_id',
                                                ])
                                            </fieldset>
                                        </div>

                                        <div id="billing-new-section" style="display:none;">
                                            <fieldset id="billing-form-fieldset">
                                                @include('frontend.checkout-partials.billing-address-form')
                                            </fieldset>
                                        </div>
                                    @endif
                                @else
                                    {{-- Guest: always show form --}}
                                    <fieldset id="billing-form-fieldset">
                                        @include('frontend.checkout-partials.billing-address-form')
                                    </fieldset>
                                @endauth
                            </div>
                        </div>

                        <!-- LOCAL PICKUP OUTLETS SECTION (Default selected) -->
                        <div id="pickup-outlets-card" class="cart-item-card shadow-sm mb-4">
                            <div class="card-header bg-light border font-weight-bold px-4 py-2">
                                <h5 class="mb-0"><i class="icon-map-pin mr-2 text-success"></i>Select Pickup Outlet</h5>
                            </div>
                            <div class="card-body border">
                                @if(isset($pickupOutlets) && $pickupOutlets->count() > 0)
                                    <div class="pickup-outlets-list">
                                        @foreach($pickupOutlets as $outlet)
                                            <div class="border rounded p-3 mb-3 pickup-outlet-box {{ $outlet->is_default || $loop->first ? 'active-outlet border-success' : '' }}"
                                                 style="cursor:pointer; transition: all .2s ease-in-out; {{ $outlet->is_default || $loop->first ? 'background-color:#f4fbf7;' : 'background-color:#fff;' }}">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" class="custom-control-input outlet-radio" id="outlet_{{ $outlet->id }}"
                                                           name="pickup_outlet_id" value="{{ $outlet->id }}"
                                                           {{ $outlet->is_default || $loop->first ? 'checked' : '' }}>
                                                    <label class="custom-control-label w-100" for="outlet_{{ $outlet->id }}" style="cursor:pointer;">
                                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                                            <strong class="text-dark font-size-15">{{ $outlet->name }}</strong>
                                                            @if($outlet->is_default)
                                                                <span class="badge badge-info" style="font-size:11px;">Primary Location</span>
                                                            @endif
                                                        </div>
                                                        <div class="text-muted small mb-1">
                                                            <i class="icon-map-marker mr-1 text-danger"></i>{{ $outlet->full_address }}
                                                        </div>
                                                        <div class="d-flex flex-wrap text-muted small" style="gap:15px;">
                                                            @if(!empty($outlet->phone))
                                                                <div><i class="icon-phone mr-1"></i>{{ $outlet->phone }}</div>
                                                            @endif
                                                            @if(!empty($outlet->operating_hours))
                                                                <div><i class="icon-clock mr-1"></i><strong>Hours:</strong> {{ $outlet->operating_hours }}</div>
                                                            @endif
                                                        </div>
                                                        @if(!empty($outlet->instructions))
                                                            <div class="text-info small mt-2 p-2 rounded bg-light border">
                                                                <i class="icon-info-circle mr-1"></i>{{ $outlet->instructions }}
                                                            </div>
                                                        @endif
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert alert-warning mb-0">
                                        <i class="icon-alert-triangle mr-1"></i>No pickup locations are currently available. Please select standard shipping.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- SHIPPING ADDRESS WRAPPER (Hidden by default when Local Pickup is selected) -->
                        <div id="shipping-address-wrapper" style="display:none;">
                            <!-- SAME AS BILLING -->
                            <div class="custom-control custom-checkbox mb-3" id="same-as-billing-container">
                                <input type="checkbox" class="custom-control-input" id="same-as-billing"
                                       name="same_as_billing" value="1" checked>
                                <label class="custom-control-label" for="same-as-billing">
                                    Shipping address is the same as billing address
                                </label>
                            </div>

                            <!-- SHIPPING ADDRESS -->
                            <div id="shipping-address-card" class="cart-item-card shadow-sm mb-4" style="display:none;">
                                <div class="card-header bg-light border font-weight-bold px-4 py-2">
                                    <h5 class="mb-0"><i class="icon-truck mr-2"></i>Shipping Address</h5>
                                </div>
                                <div class="card-body border">
                                    @auth
                                        @php $shippingAddresses = $addresses->where('address_type','shipping'); @endphp
                                        @if($shippingAddresses->isEmpty())
                                            {{-- No shipping addresses: show form directly --}}
                                            <fieldset id="shipping-form-fieldset">
                                                @include('frontend.checkout-partials.shipping-address-form')
                                            </fieldset>
                                        @else
                                            <div class="mb-3 btn-group-toggle" data-toggle="buttons">
                                                <label class="btn btn-sm rounded-pill mr-2 btn-primary"
                                                       id="lbl-shipping-select">
                                                    <input type="radio" name="shipping_address_type"
                                                           value="select" checked>
                                                    <i class="icon-check-circle mr-1"></i>Saved Address
                                                </label>
                                                <label class="btn btn-sm rounded-pill btn-outline-primary"
                                                       id="lbl-shipping-new">
                                                    <input type="radio" name="shipping_address_type" value="new">
                                                    <i class="icon-plus mr-1"></i>Add New
                                                </label>
                                            </div>

                                            <div id="shipping-select-section">
                                                <fieldset>
                                                    @foreach($shippingAddresses as $addr)
                                                        <label class="custom-control custom-radio d-block mb-2">
                                                            <input type="radio" name="shipping_address_id"
                                                                   value="{{ $addr->id }}"
                                                                   class="custom-control-input"
                                                                   {{ $addr->is_default ? 'checked' : ($loop->first ? 'checked' : '') }}>
                                                            <span class="custom-control-label">
                                                                {{ $addr->address1 }}@if($addr->address2), {{ $addr->address2 }}@endif,
                                                                {{ $addr->city }}
                                                                @if($addr->province), {{ $addr->province->title }}@endif,
                                                                {{ $addr->zipcode }}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </fieldset>
                                            </div>

                                            <div id="shipping-new-section" style="display:none;">
                                                <fieldset id="shipping-form-fieldset">
                                                    @include('frontend.checkout-partials.shipping-address-form')
                                                </fieldset>
                                            </div>
                                        @endif
                                    @else
                                        <fieldset id="shipping-form-fieldset">
                                            @include('frontend.checkout-partials.shipping-address-form')
                                        </fieldset>
                                    @endauth
                                </div>
                            </div>
                        </div>

                        <!-- ADDITIONAL INFORMATION -->
                        <div class="cart-item-card shadow-sm mb-4">
                            <div class="card-header bg-light border font-weight-bold px-4 py-2">
                                <h5 class="mb-0"><i class="icon-comment mr-2"></i>Additional Information</h5>
                            </div>
                            <div class="card-body border">
                                <textarea class="form-control" name="ordernotes" rows="3"
                                          placeholder="Order notes (optional)"></textarea>
                            </div>
                        </div>

                    </div><!-- /left column -->

                    <!-- ============================
                         RIGHT COLUMN – Order Summary
                    ============================= -->
                    <div class="col-12 col-md-5 col-lg-4">
                        <div class="card shadow-sm" style="top:130px; position:sticky;">
                            <div class="card-header bg-primary border font-weight-bold px-4 py-3">
                                <h5 class="mb-0 text-white">
                                    <i class="icon-shopping-cart mr-2"></i>Your Order
                                </h5>
                            </div>
                            <div class="card-body border">

                                {{-- Items --}}
                                @foreach($cartitems as $item)
                                    @php
                                        $qtyPct = (float) ($item->qty_discount_percent_applied ?? 0);
                                    @endphp
                                    <div class="d-flex justify-content-between border-bottom py-2 small">
                                        <div class="min-w-0 pr-2">
                                            <div>{{ $item->product->productname }} × {{ $item->qty }}</div>
                                            @if($item->optionname)
                                                <div class="text-muted small">Option: {{ $item->optionname }}</div>
                                            @endif
                                            @if(!empty($item->accessories_label))
                                                <div class="text-muted small">Accessories: {{ $item->accessories_label }}</div>
                                            @endif
                                            @if($qtyPct > 0)
                                                <div class="small text-success">Volume {{ rtrim(rtrim(number_format($qtyPct, 2, '.', ''), '0'), '.') }}% off</div>
                                            @endif
                                        </div>
                                        <div class="text-right text-nowrap">{{ formatAmount($item->line_subtotal_usd ?? 0) }}</div>
                                    </div>
                                @endforeach

                                {{-- Subtotal --}}
                                <div class="d-flex justify-content-between py-2 border-top">
                                    <div>Subtotal</div>
                                    <div><strong>{{ formatAmount($carttotals['subtotal']) }}</strong></div>
                                </div>

                                {{-- Coupon discount --}}
                                @if(Session::has('coupon') && !empty($carttotals['discount_amount']) && $carttotals['discount_amount'] > 0)
                                    @php
                                        $subtotalAfterDiscount = max(0, (float)$carttotals['subtotal'] - (float)$carttotals['discount_amount']);
                                    @endphp
                                    <div class="d-flex justify-content-between py-2">
                                        <div>
                                            Discount
                                            @if(!empty($carttotals['coupon_name']))
                                                <span class="badge badge-light border ml-1 text-dark" style="font-size:11px;">
                                                    {{ $carttotals['coupon_name'] }}
                                                </span>
                                            @endif
                                            <span class="text-success font-weight-bold ml-1">(-{{ formatAmount($carttotals['discount_amount']) }})</span>
                                        </div>
                                        <div><strong>{{ formatAmount($subtotalAfterDiscount) }}</strong></div>
                                    </div>
                                @endif

                                {{-- Shipping --}}
                                <div class="d-flex justify-content-between py-2">
                                    <div>Shipping</div>
                                    <div id="shipping-amount">
                                        <span class="text-muted small">Enter address</span>
                                    </div>
                                </div>

                                {{-- Shipping rate options --}}
                                <div id="shipping-options" style="display:none;" class="mb-2">
                                    <div id="shipping-rates-list"></div>
                                </div>

                                {{-- Tax --}}
                                <div class="d-flex justify-content-between py-2">
                                    <div>Tax</div>
                                    <div id="tax-amount">
                                        <span class="text-muted small">–</span>
                                    </div>
                                </div>
                                {{-- Tax status note (shown when fallback rate is applied) --}}
                                <div id="tax-info" class="mb-1" style="display:none;">
                                    <small id="tax-info-text" class="text-muted">
                                        <i class="icon-info-circle mr-1"></i>
                                    </small>
                                </div>

                                {{-- Total --}}
                                <div class="d-flex justify-content-between py-2 font-weight-bold border-top mt-1 pt-2">
                                    <div>Total</div>
                                    <div>
                                        <span id="total-amount">
                                            @php
                                                $initialTotal = $carttotals['total_amount'] ?? $carttotals['subtotal'];
                                            @endphp
                                            @if($initialTotal > 0)
                                                {{ formatAmount($initialTotal) }}
                                            @else
                                                <span class="text-muted small">Enter address</span>
                                            @endif
                                        </span>
                                        <small id="total-note" class="text-muted font-weight-normal d-block text-right" style="display:none;font-size:.75rem;"></small>
                                    </div>
                                </div>

                                {{-- Proceed button --}}
                                <button type="submit" id="proceed-btn"
                                        class="btn btn-primary btn-block mt-3 py-2">
                                    <span id="proceed-btn-text">
                                        <i class="icon-arrow-right mr-2"></i>Proceed to Payment
                                    </span>
                                    <span id="proceed-btn-spinner" style="display:none;">
                                        <span class="spinner-border spinner-border-sm mr-2"></span>
                                        Processing…
                                    </span>
                                </button>

                                <p class="text-center text-muted small mt-2 mb-0">
                                    <i class="icon-lock mr-1"></i>Secure checkout
                                </p>

                            </div>
                        </div>
                    </div><!-- /right column -->

                </div><!-- /row -->
            </form>
        </div>
    </div>
</div>

{{-- JS Validator (address fields only, no payment fields) --}}
{!! JsValidator::formRequest('App\Http\Requests\Frontend\CheckoutRequest', '#checkout-form')->ignore(':hidden, [disabled]') !!}

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
<script>
/* ===================================================================
   CHECKOUT STEP 1 – Address & Shipping
=================================================================== */
(function ($) {
    'use strict';

    /* ---- Constants from PHP ---- */
    const SUBTOTAL      = {{ $carttotals['subtotal'] ?? 0 }};
    const DISCOUNT      = {{ $carttotals['discount_amount'] ?? 0 }};
    const AFTER_DISCOUNT = SUBTOTAL - DISCOUNT;   // base for tax calc

    let currentTax      = 0;
    let currentShipping = 0;
    let taxDebounce, shippingDebounce;

    /* ================================================================
       UTILITY
    ================================================================ */
    function fmt(amount) {
        return '$' + parseFloat(amount).toFixed(2);
    }

    function updateTotalDisplay() {
        const total = AFTER_DISCOUNT + currentShipping + currentTax;

        if (currentShipping === 0 && currentTax === 0 && AFTER_DISCOUNT === 0) {
            // Nothing calculated yet — keep the "Enter address" placeholder
            $('#total-amount').html('<span class="text-muted small">Enter address</span>');
            $('#total-note').hide();
        } else {
            $('#total-amount').text(fmt(total));

            // If products are free (100% coupon) but shipping is now known, note it
            if (AFTER_DISCOUNT === 0 && currentShipping > 0) {
                $('#total-note').text('(shipping only – products are free)').show();
            } else {
                $('#total-note').hide();
            }
        }
    }

    /* ================================================================
       ADDRESS READINESS GUARDS
    ================================================================ */
    /** Province iso_code is like CA-ON — TaxJar expects ON, BC, etc. */
    function stateCodeFromProvinceIso(iso) {
        if (!iso) {
            return '';
        }
        const s = String(iso);
        const dash = s.indexOf('-');
        return dash === -1 ? s : s.substr(dash + 1);
    }

    function getBillingAddressPayload() {
        const billingType = $('input[name="billing_address_type"]:checked').val();
        if (billingType !== 'new') {
            const $checked = $('input[name="billing_address_id"]:checked:not(:disabled)');
            if ($checked.length) return { address_id: $checked.val(), ready: true };
        }

        // Form fields
        const country  = $('[name="bcountry_id"]:not(:disabled)').val();
        const postcode = $('[name="bpostcode"]:not(:disabled)').val();
        const city     = $('[name="bcity"]:not(:disabled)').val();
        const street1  = $('[name="bstreetaddress1"]:not(:disabled)').val();

        if (!country || !postcode || !city || !street1) return { ready: false };

        const countryIso = ($('[name="bcountry_id"]:not(:disabled) option:selected').data('iso') || '').toString().trim();
        const provinceIso = ($('[name="bprovince_id"]:not(:disabled) option:selected').data('iso') || '').toString().trim();

        return {
            ready: true,
            to_country:   countryIso,
            to_zip:       postcode,
            to_state:     stateCodeFromProvinceIso(provinceIso),
            to_city:      city,
            to_street:    street1 + ($('[name="bstreetaddress2"]:not(:disabled)').val() ? ' ' + $('[name="bstreetaddress2"]:not(:disabled)').val() : ''),
            countryId:    country,
            provinceId:   $('[name="bprovince_id"]:not(:disabled)').val() || '',
            firstname:    $('[name="bfirstname"]:not(:disabled)').val() || '',
            lastname:     $('[name="blastname"]:not(:disabled)').val() || '',
        };
    }

    function getShippingAddressPayload() {
        const sameAsBilling = $('#same-as-billing').is(':checked');

        if (sameAsBilling) {
            return getBillingAddressPayload();
        }

        const shippingType = $('input[name="shipping_address_type"]:checked').val();
        if (shippingType !== 'new') {
            const $checked = $('input[name="shipping_address_id"]:checked:not(:disabled)');
            if ($checked.length) return { address_id: $checked.val(), ready: true };
        }

        // Shipping form
        const country  = $('[name="scountry_id"]:not(:disabled)').val();
        const postcode = $('[name="spostcode"]:not(:disabled)').val();
        const city     = $('[name="scity"]:not(:disabled)').val();
        const street1  = $('[name="sstreetaddress1"]:not(:disabled)').val();

        if (!country || !postcode || !city || !street1) return { ready: false };

        return {
            ready: true,
            countryId:  country,
            provinceId: $('[name="sprovince_id"]:not(:disabled)').val() || '',
            firstname:  $('[name="sfirstname"]:not(:disabled)').val() || '',
            lastname:   $('[name="slastname"]:not(:disabled)').val() || '',
            street1:    street1,
            street2:    $('[name="sstreetaddress2"]:not(:disabled)').val() || '',
            city:       city,
            postcode:   postcode,
        };
    }

    /* ================================================================
       TAX CALCULATION
    ================================================================ */
    const FALLBACK_TAX_RATE = {{ getSetting("tax_fallback_rate", "float", 0.13) }};

    function calculateTax() {
        const billing = getBillingAddressPayload();
        if (!billing.ready) {
            $('#tax-amount').html('<span class="text-muted small">–</span>');
            currentTax = 0;
            updateTotalDisplay();
            return;
        }

        const payload = {
            _token:   $('meta[name="csrf-token"]').attr('content'),
            amount:   AFTER_DISCOUNT,
            shipping: currentShipping,
        };

        if (billing.address_id) {
            payload.address_id = billing.address_id;
        } else {
            payload.to_country = billing.to_country || '';
            payload.to_zip     = billing.to_zip     || '';
            payload.to_state   = billing.to_state   || '';
            payload.to_city    = billing.to_city    || '';
            payload.to_street  = billing.to_street  || '';
            if (billing.provinceId) {
                payload.province_id = billing.provinceId;
            }
        }

        // Guard: need at least country + zip for non-saved addresses
        if (!payload.address_id && (!payload.to_country || !payload.to_zip)) {
            currentTax = 0;
            $('#tax-amount').html('<span class="text-muted small">–</span>');
            updateTotalDisplay();
            return;
        }

        $.ajax({
            url:    '{{ route("tax.calculate") }}',
            method: 'POST',
            data:   payload,
            success: function (res) {
                const apiTax = Number(res.tax_amount) || 0;
                const source = res.source || '';
                const serverUnavailable = source === 'unavailable';

                if (!serverUnavailable) {
                    currentTax = apiTax;
                    $('#tax-amount').text(fmt(apiTax));
                    if (source === 'fallback' && apiTax > 0) {
                        const pct = res.tax_rate ? Math.round(parseFloat(String(res.tax_rate), 10) * 100) : null;
                        const pctLabel = pct != null ? pct + '%' : 'regional';
                        $('#tax-info-text').html('<i class="icon-info-circle mr-1"></i>Estimated tax (' + pctLabel + ') — no TaxJar nexus match for this address.');
                        $('#tax-info').show();
                    } else {
                        $('#tax-info').hide();
                    }
                } else {
                    currentTax = AFTER_DISCOUNT > 0 ? AFTER_DISCOUNT * FALLBACK_TAX_RATE : 0;
                    $('#tax-amount').text(currentTax > 0 ? fmt(currentTax) : '$0.00');
                    if (AFTER_DISCOUNT > 0 && currentTax > 0) {
                        const pct = Math.round(FALLBACK_TAX_RATE * 100);
                        var hint = (res.message ? (' ' + res.message) : '');
                        $('#tax-info-text').html('<i class="icon-info-circle mr-1"></i>Standard tax rate (' + pct + '%) applied.' + hint);
                        $('#tax-info').show();
                    } else {
                        $('#tax-info').hide();
                    }
                }
                updateTotalDisplay();
            },
            error: function () {
                currentTax = AFTER_DISCOUNT > 0 ? AFTER_DISCOUNT * FALLBACK_TAX_RATE : 0;
                if (AFTER_DISCOUNT > 0 && currentTax > 0) {
                    const pct = Math.round(FALLBACK_TAX_RATE * 100);
                    $('#tax-amount').text(fmt(currentTax));
                    $('#tax-info-text').html('<i class="icon-info-circle mr-1"></i>Could not retrieve live tax rates. Standard tax rate (' + pct + '%) applied.');
                    $('#tax-info').show();
                } else {
                    $('#tax-amount').text('$0.00');
                    $('#tax-info').hide();
                }
                updateTotalDisplay();
            }
        });
    }

    /* ================================================================
       SHIPPING CALCULATION
    ================================================================ */
    function calculateShippingRates() {
        const deliveryMethod = $('input[name="delivery_method"]:checked').val() || 'shipping';
        if (deliveryMethod === 'pickup') {
            $('#shipping-rates-list').html(
                `<input type="hidden" name="shipping_rate" value="0">`
            );
            $('#shipping-options').show();
            currentShipping = 0;
            $('#shipping-amount').html('<span class="text-success font-weight-bold">FREE (Store Pickup)</span>');
            calculateTax();
            return;
        }

        const sameAsBilling = $('#same-as-billing').is(':checked');

        // Determine which address to use
        let addrData;
        if (sameAsBilling) {
            addrData = getBillingAddressPayload();
        } else {
            addrData = getShippingAddressPayload();
        }

        if (!addrData.ready) {
            $('#shipping-amount').html('<span class="text-muted small">Enter address</span>');
            $('#shipping-options').hide();
            currentShipping = 0;
            updateTotalDisplay();
            return;
        }

        const btn = $('#proceed-btn');
        btn.prop('disabled', true);
        $('#proceed-btn-text').hide();
        $('#proceed-btn-spinner').show();
        $('#shipping-amount').html('<span class="text-muted small"><i class="icon-spinner fa-spin mr-1"></i>Calculating…</span>');

        const payload = {
            _token:          $('meta[name="csrf-token"]').attr('content'),
            same_as_billing: sameAsBilling ? 1 : 0,
        };

        if (addrData.address_id) {
            // Saved address — server will look it up
            payload.shipping_address_id = addrData.address_id;
        } else {
            // Always send as s* fields; server reads s* regardless of same_as_billing
            // when no saved address ID is present (see getShippingAddressFromRequest).
            payload.sfirstname      = addrData.firstname  || '';
            payload.slastname       = addrData.lastname   || '';
            payload.sstreetaddress1 = addrData.street1    || $('[name="bstreetaddress1"]').val() || '';
            payload.sstreetaddress2 = addrData.street2    || $('[name="bstreetaddress2"]').val() || '';
            payload.scity           = addrData.city       || $('[name="bcity"]').val()           || '';
            payload.spostcode       = addrData.postcode   || $('[name="bpostcode"]').val()       || '';
            payload.scountry_id     = addrData.countryId  || $('[name="bcountry_id"]').val()     || '';
            payload.sprovince_id    = addrData.provinceId || $('[name="bprovince_id"]').val()    || '';
        }

        $.ajax({
            url:    '{{ route("checkout.shipping-rates") }}',
            method: 'POST',
            data:   payload,
            success: function (res) {
                if (res.success && res.free_shipping) {
                    /* ─── FREE SHIPPING ─── */
                    $('#shipping-rates-list').html(
                        `<div class="alert alert-success py-2 mb-1 small">
                            <i class="icon-gift mr-1"></i>${res.message || 'Free shipping!'}
                         </div>
                         <input type="hidden" name="shipping_rate" value="0">`
                    );
                    $('#shipping-options').show();
                    currentShipping = 0;
                    $('#shipping-amount').html('<span class="text-success font-weight-bold">FREE</span>');
                    calculateTax();

                } else if (res.success && res.rates && res.rates.length > 0) {
                    /* ─── LIVE RATES FROM SHIPENGINE ─── */
                    window._shippingRates = res.rates;
                    let html = '';
                    res.rates.forEach(function (r, idx) {
                        const svc   = r.service_type;
                        const name  = (svc && svc.name) ? svc.name : (typeof svc === 'string' ? svc : 'Standard Shipping');
                        const price = parseFloat(r.shipping_amount.amount);
                        const days  = r.delivery_days ? ` <small class="text-muted">(~${r.delivery_days} days)</small>` : '';
                        html += `<div class="custom-control custom-radio mb-1">
                            <input type="radio" name="shipping_rate" id="srate_${r.rate_id}"
                                   class="custom-control-input" value="rate_${r.rate_id}" ${idx === 0 ? 'checked' : ''}>
                            <label class="custom-control-label" for="srate_${r.rate_id}">
                                <strong>${name}</strong> &ndash; ${fmt(price)}${days}
                            </label>
                        </div>`;
                    });
                    $('#shipping-rates-list').html(html);
                    $('#shipping-options').show();
                    currentShipping = parseFloat(res.rates[0].shipping_amount.amount);
                    $('#shipping-amount').text(fmt(currentShipping));
                    calculateTax();

                } else if (res.fallback_rate !== undefined) {
                    /* ─── FLAT / FALLBACK RATE ─── */
                    const rate = parseFloat(res.fallback_rate);
                    const msg  = res.message || 'Standard shipping rate applied.';
                    $('#shipping-rates-list').html(
                        `<div class="text-muted small mb-1"><i class="icon-info-circle mr-1"></i>${msg}</div>
                         <input type="hidden" name="shipping_rate" value="0">`
                    );
                    $('#shipping-options').show();
                    currentShipping = rate;
                    $('#shipping-amount').text(fmt(rate));
                    calculateTax();

                } else {
                    /* ─── NO RATES (should not normally reach here) ─── */
                    const fbRate = parseFloat('{{ getSetting("shipping_fallback_rate", "float", 15) }}');
                    $('#shipping-rates-list').html(
                        `<div class="text-muted small mb-1">
                            <i class="icon-truck mr-1"></i>Standard shipping rate applied.
                         </div>
                         <input type="hidden" name="shipping_rate" value="0">`
                    );
                    $('#shipping-options').show();
                    currentShipping = fbRate;
                    $('#shipping-amount').text(fmt(fbRate));
                    calculateTax();
                }
            },
            error: function (xhr) {
                /* ─── SERVER / NETWORK ERROR ─── */
                const msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Could not retrieve shipping rates. A standard rate will be applied at checkout.';
                const fbRate = parseFloat('{{ getSetting("shipping_fallback_rate", "float", 15) }}');
                $('#shipping-rates-list').html(
                    `<div class="text-warning small mb-1"><i class="icon-exclamation-triangle mr-1"></i>${msg}</div>
                     <input type="hidden" name="shipping_rate" value="0">`
                );
                $('#shipping-options').show();
                currentShipping = fbRate;
                $('#shipping-amount').text(fmt(fbRate));
                calculateTax();
            },
            complete: function () {
                btn.prop('disabled', false);
                $('#proceed-btn-text').show();
                $('#proceed-btn-spinner').hide();
            }
        });
    }

    /* ================================================================
       SHIPPING RATE SELECTION
    ================================================================ */
    $(document).on('change', 'input[name="shipping_rate"]', function () {
        const rateId = $(this).val().replace('rate_', '');
        if (window._shippingRates) {
            const rate = window._shippingRates.find(r => r.rate_id === rateId);
            if (rate) {
                currentShipping = parseFloat(rate.shipping_amount.amount);
                $('#shipping-amount').text(fmt(currentShipping));
                calculateTax(); // recalculate total
            }
        }
    });

    /* ================================================================
       ADDRESS SELECTION & TOGGLES (Billing & Shipping)
    ================================================================ */
    function updateBillingAddressState(forceType) {
        const hasSaved = $('input[name="billing_address_type"]').length > 0;
        if (!hasSaved) {
            // Guest or user without saved billing addresses: always show and enable form
            $('#billing-select-section').hide();
            $('#billing-new-section').show();
            $('#billing-form-fieldset').prop('disabled', false);
            $('#billing-new-section :input').prop('disabled', false);
            $('[name="billing_address_id"]').prop('disabled', true);
            return;
        }

        // Always re-enable billing address type selector buttons and radios
        $('input[name="billing_address_type"]').prop('disabled', false);
        $('#lbl-billing-select, #lbl-billing-new').removeClass('disabled').prop('disabled', false);

        const type = forceType || $('input[name="billing_address_type"]:checked').val() || 'select';
        if (type === 'select') {
            $('input[name="billing_address_type"][value="select"]').prop('checked', true);
            $('#billing-select-section').show();
            $('#billing-new-section').hide();
            $('[name="billing_address_id"]').prop('disabled', false);
            $('#billing-new-section :input').prop('disabled', true);
            $('#lbl-billing-select').addClass('btn-primary active').removeClass('btn-outline-primary');
            $('#lbl-billing-new').addClass('btn-outline-primary').removeClass('btn-primary active');
        } else {
            $('input[name="billing_address_type"][value="new"]').prop('checked', true);
            $('#billing-select-section').hide();
            $('#billing-new-section').show();
            $('#billing-form-fieldset').prop('disabled', false);
            $('[name="billing_address_id"]').prop('disabled', true);
            $('#billing-new-section :input').prop('disabled', false);
            $('#lbl-billing-new').addClass('btn-primary active').removeClass('btn-outline-primary');
            $('#lbl-billing-select').addClass('btn-outline-primary').removeClass('btn-primary active');
            initPostalCodeMasks();
        }
    }

    function updateShippingAddressState(forceType) {
        const isDeliveryPickup = $('input[name="delivery_method"]:checked').val() === 'pickup';
        if (isDeliveryPickup) {
            $('#shipping-address-wrapper :input').prop('disabled', true);
            return;
        }

        // Delivery is shipping: make sure same-as-billing checkbox itself is enabled
        $('#same-as-billing').prop('disabled', false);

        const sameAsBilling = $('#same-as-billing').is(':checked');
        if (sameAsBilling) {
            $('#shipping-address-card').hide();
            // Disable all shipping address fields when same as billing
            $('#shipping-address-card :input').prop('disabled', true);
        } else {
            $('#shipping-address-card').show();

            const hasSaved = $('input[name="shipping_address_type"]').length > 0;
            if (!hasSaved) {
                // Guest or user with no saved shipping addresses: show and enable shipping form
                $('#shipping-select-section').hide();
                $('#shipping-new-section').show();
                $('#shipping-form-fieldset').prop('disabled', false);
                $('#shipping-address-card :input').prop('disabled', false);
                $('[name="shipping_address_id"]').prop('disabled', true);
                initPostalCodeMasks();
            } else {
                // CRITICAL: Always re-enable the shipping address type radio buttons and labels
                $('input[name="shipping_address_type"]').prop('disabled', false);
                $('#lbl-shipping-select, #lbl-shipping-new').removeClass('disabled').prop('disabled', false);

                const type = forceType || $('input[name="shipping_address_type"]:checked').val() || 'select';
                if (type === 'select') {
                    $('input[name="shipping_address_type"][value="select"]').prop('checked', true);
                    $('#shipping-select-section').show();
                    $('#shipping-new-section').hide();
                    $('[name="shipping_address_id"]').prop('disabled', false);
                    $('#shipping-new-section :input').prop('disabled', true);
                    $('#lbl-shipping-select').addClass('btn-primary active').removeClass('btn-outline-primary');
                    $('#lbl-shipping-new').addClass('btn-outline-primary').removeClass('btn-primary active');
                } else {
                    $('input[name="shipping_address_type"][value="new"]').prop('checked', true);
                    $('#shipping-select-section').hide();
                    $('#shipping-new-section').show();
                    $('#shipping-form-fieldset').prop('disabled', false);
                    $('[name="shipping_address_id"]').prop('disabled', true);
                    $('#shipping-new-section :input').prop('disabled', false);
                    $('#lbl-shipping-new').addClass('btn-primary active').removeClass('btn-outline-primary');
                    $('#lbl-shipping-select').addClass('btn-outline-primary').removeClass('btn-primary active');
                    initPostalCodeMasks();
                }
            }
        }
    }

    /* Direct click listeners on toggle pill buttons */
    $(document).on('click', '#lbl-billing-select', function (e) {
        e.preventDefault();
        updateBillingAddressState('select');
        resetTaxShipping();
        debounceAll();
    });

    $(document).on('click', '#lbl-billing-new', function (e) {
        e.preventDefault();
        updateBillingAddressState('new');
        resetTaxShipping();
        debounceAll();
    });

    $(document).on('click', '#lbl-shipping-select', function (e) {
        e.preventDefault();
        updateShippingAddressState('select');
        resetTaxShipping();
        debounceAll();
    });

    $(document).on('click', '#lbl-shipping-new', function (e) {
        e.preventDefault();
        updateShippingAddressState('new');
        resetTaxShipping();
        debounceAll();
    });

    /* Address type toggles (billing) */
    $(document).on('change', 'input[name="billing_address_type"]', function () {
        updateBillingAddressState($(this).val());
        resetTaxShipping();
        debounceAll();
    });

    /* Address type toggles (shipping) */
    $(document).on('change', 'input[name="shipping_address_type"]', function () {
        updateShippingAddressState($(this).val());
        resetTaxShipping();
        debounceAll();
    });

    /* Same-as-billing toggle */
    $(document).on('change', '#same-as-billing', function () {
        updateShippingAddressState();
        resetTaxShipping();
        debounceAll();
    });

    /* ================================================================
       DELIVERY METHOD TOGGLES (Shipping vs Local Pickup)
    ================================================================ */
    $('input[name="delivery_method"]').on('change', function () {
        const method = $(this).val();
        if (method === 'pickup') {
            $('#choice-shipping').removeClass('active-delivery').css({ 'border-color': '#dee2e6', 'background-color': '#fff' });
            $('#choice-pickup').addClass('active-delivery').css({ 'border-color': '#28a745', 'background-color': '#f4fbf7' });
            $('#shipping-address-wrapper').slideUp(200);
            $('#pickup-outlets-card').slideDown(200);

            // Disable shipping inputs so client-side validation skips them
            $('#shipping-address-wrapper :input').prop('disabled', true);
            $('#pickup-outlets-card :input').prop('disabled', false);

            currentShipping = 0;
            $('#shipping-rates-list').html(
                `<input type="hidden" name="shipping_rate" value="0">`
            );
            $('#shipping-options').show();
            $('#shipping-amount').html('<span class="text-success font-weight-bold">FREE (Store Pickup)</span>');
            calculateTax();
        } else {
            $('#choice-pickup').removeClass('active-delivery').css({ 'border-color': '#dee2e6', 'background-color': '#fff' });
            $('#choice-shipping').addClass('active-delivery').css({ 'border-color': '#007bff', 'background-color': '#f8faff' });
            $('#pickup-outlets-card').slideUp(200);
            $('#shipping-address-wrapper').slideDown(200);

            $('#pickup-outlets-card :input').prop('disabled', true);
            updateShippingAddressState();

            resetTaxShipping();
            debounceAll();
        }
    });

    $('.delivery-method-choice').on('click', function () {
        $(this).find('input[type="radio"]').prop('checked', true).trigger('change');
    });

    $(document).on('change', 'input[name="pickup_outlet_id"]', function () {
        $('.pickup-outlet-box').removeClass('active-outlet border-success').css('background-color', '#fff');
        $(this).closest('.pickup-outlet-box').addClass('active-outlet border-success').css('background-color', '#f4fbf7');
    });

    $(document).on('click', '.pickup-outlet-box', function (e) {
        if (!$(e.target).is('input[type="radio"]')) {
            $(this).find('input[name="pickup_outlet_id"]').prop('checked', true).trigger('change');
        }
    });

    /* ================================================================
       ADDRESS FIELD CHANGE LISTENERS
    ================================================================ */
    function resetTaxShipping() {
        currentTax = 0;
        currentShipping = 0;
        $('#shipping-options').hide();
        $('#shipping-amount').html('<span class="text-muted small">Enter address</span>');
        $('#tax-amount').html('<span class="text-muted small">–</span>');
        $('#tax-info').hide();
        $('#total-note').hide();
        updateTotalDisplay();
    }

    function debounceTax() {
        clearTimeout(taxDebounce);
        taxDebounce = setTimeout(calculateTax, 600);
    }
    function debounceShipping() {
        clearTimeout(shippingDebounce);
        shippingDebounce = setTimeout(calculateShippingRates, 700);
    }
    function debounceAll() {
        debounceTax();
        debounceShipping();
    }

    // Billing form fields trigger recalc
    $(document).on('change', '[name="bcountry_id"],[name="bprovince_id"]', debounceAll);
    $(document).on('input',  '[name="bpostcode"],[name="bcity"],[name="bstreetaddress1"]', function () {
        if ($(this).val().length >= 3) debounceAll();
    });
    $(document).on('change', 'input[name="billing_address_id"]', debounceAll);

    // Shipping form fields trigger recalc
    $(document).on('change', '[name="scountry_id"],[name="sprovince_id"]', debounceAll);
    $(document).on('input',  '[name="spostcode"],[name="scity"],[name="sstreetaddress1"]', function () {
        if ($(this).val().length >= 3) debounceAll();
    });
    $(document).on('change', 'input[name="shipping_address_id"]', debounceAll);

    /* ================================================================
       FORM SUBMISSION
    ================================================================ */
    $('#checkout-form').on('submit', function (e) {
        e.preventDefault();

        const btn = $('#proceed-btn');
        btn.prop('disabled', true);
        $('#proceed-btn-text').hide();
        $('#proceed-btn-spinner').show();

        const formData = new FormData(this);

        $.ajax({
            url:         '{{ route("checkoutstore") }}',
            type:        'POST',
            data:        formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res.success) {
                    toastr.success(res.message || 'Redirecting…');
                    window.location.href = res.redirect;
                } else {
                    toastr.error(res.message || 'Please check your order and try again.');
                    btn.prop('disabled', false);
                    $('#proceed-btn-text').show();
                    $('#proceed-btn-spinner').hide();
                }
            },
            error: function (xhr) {
                const err = xhr.responseJSON;
                if (err && err.errors) {
                    $.each(err.errors, function (k, v) { toastr.error(v[0]); });
                } else {
                    toastr.error('Something went wrong. Please try again.');
                }
                btn.prop('disabled', false);
                $('#proceed-btn-text').show();
                $('#proceed-btn-spinner').hide();
            }
        });
    });

    /* ================================================================
       POSTAL / ZIP CODE MASKING
    ================================================================ */
    function updatePostalCodeMask($input, $countrySelect) {
        if (!$input || !$input.length) {
            return;
        }

        var $selectedOption = $countrySelect && $countrySelect.length ? $countrySelect.find('option:selected') : null;
        var isoCode = $selectedOption ? ($selectedOption.data('iso') || '').toString().toUpperCase() : '';
        var countryText = $selectedOption ? ($selectedOption.text() || '').trim().toLowerCase() : '';
        var countryVal = $countrySelect && $countrySelect.length ? ($countrySelect.val() || '').toString() : '';

        // Canada if ISO is CA, title is Canada, or ID is 1
        var isCanada = (isoCode === 'CA' || countryText === 'canada' || countryVal === '1');

        // Unmask first before applying new mask
        $input.unmask();

        if (isCanada) {
            $input.mask('A0A 0A0', {
                translation: {
                    'A': { pattern: /[A-Za-z]/ },
                    '0': { pattern: /[0-9]/ }
                },
                onKeyPress: function (val, e, field) {
                    field.val(val.toUpperCase());
                }
            });
            $input.attr('placeholder', 'A1A 2B2');
        } else {
            $input.mask('00000', {
                translation: {
                    '0': { pattern: /[0-9]/ }
                }
            });
            $input.attr('placeholder', '12345');
        }

        if (isCanada && $input.val()) {
            $input.val($input.val().toUpperCase());
        }
    }

    function initPostalCodeMasks() {
        updatePostalCodeMask($('input[name="bpostcode"]'), $('select[name="bcountry_id"]'));
        updatePostalCodeMask($('input[name="spostcode"]'), $('select[name="scountry_id"]'));
    }

    // Dynamic country change listeners
    $(document).on('change', 'select[name="bcountry_id"]', function () {
        updatePostalCodeMask($('input[name="bpostcode"]'), $(this));
    });

    $(document).on('change', 'select[name="scountry_id"]', function () {
        updatePostalCodeMask($('input[name="spostcode"]'), $(this));
    });

    // Ensure uppercase as user types or pastes
    $(document).on('input', 'input[name="bpostcode"], input[name="spostcode"]', function () {
        var isBilling = $(this).attr('name') === 'bpostcode';
        var $countrySelect = isBilling ? $('select[name="bcountry_id"]') : $('select[name="scountry_id"]');
        var isoCode = ($countrySelect.find('option:selected').data('iso') || '').toString().toUpperCase();
        var countryText = ($countrySelect.find('option:selected').text() || '').trim().toLowerCase();
        var countryVal = ($countrySelect.val() || '').toString();

        if (isoCode === 'CA' || countryText === 'canada' || countryVal === '1') {
            var val = $(this).val();
            if (val !== val.toUpperCase()) {
                $(this).val(val.toUpperCase());
            }
        }
    });

    // Re-check masks when user toggles to "Add New" address
    $(document).on('click', '#lbl-billing-new, #lbl-shipping-new', function () {
        setTimeout(initPostalCodeMasks, 50);
    });

    /* ================================================================
       PAGE INIT
    ================================================================ */
    $(document).ready(function () {
        // Initialize billing address state (saved vs new)
        updateBillingAddressState();

        // Initialize shipping address state (same-as-billing vs saved vs new)
        updateShippingAddressState();

        // Initialize delivery method state (Store Pickup default: disable shipping inputs, set FREE pickup summary)
        $('input[name="delivery_method"]:checked').trigger('change');

        // Initialize postal / zip code masks based on selected country
        initPostalCodeMasks();

        // Initialize postal code info tooltip
        $('.postcode-tooltip-trigger').tooltip({
            html: true,
            trigger: 'click hover'
        });

        // Dismiss tooltip on click outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.postcode-tooltip-trigger, .tooltip').length) {
                $('.postcode-tooltip-trigger').tooltip('hide');
            }
        });

        // Initial calculation only if address is already populated (saved address)
        const billingReady = getBillingAddressPayload().ready;
        if (billingReady) {
            setTimeout(debounceAll, 800);
        }
    });

    // Auto-reload checkout page if cart is updated from mini-cart or other tabs
    window.addEventListener('storage', function (e) {
        if (e.key === 'cancard_cart_updated_at') {
            location.reload();
        }
    });

    // Handle browser back/forward cache (bfcache)
    window.addEventListener('pageshow', function (event) {
        if (event.persisted || (window.performance && window.performance.getEntriesByType && window.performance.getEntriesByType('navigation')[0] && window.performance.getEntriesByType('navigation')[0].type === 'back_forward')) {
            window.location.reload();
        }
    });

})(jQuery);
</script>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
<style>
.btn-group-toggle .btn { cursor: pointer; transition: .15s; }
.btn-group-toggle input[type="radio"] { position:absolute; clip:rect(0,0,0,0); }
#proceed-btn { letter-spacing:.02em; }
input[name="bpostcode"], input[name="spostcode"] { text-transform: uppercase; }
.postcode-tooltip-trigger { color: #007bff; transition: color .2s; line-height: 1; vertical-align: middle; }
.postcode-tooltip-trigger:hover, .postcode-tooltip-trigger:focus { color: #0056b3; outline: none; }
.tooltip-inner { max-width: 260px; font-size: 13px; line-height: 1.5; padding: 8px 12px; }
</style>
@endpush
