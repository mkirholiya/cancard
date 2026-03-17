@extends('layouts.frontend')

@section('content')
    <div class="ps-shopping">

        <!-- HERO -->
        <section class="hero-banner py-5 text-center"
            style="background:linear-gradient(rgba(0,0,0,.55),rgba(0,0,0,.55)),url({{ URL::asset('frontend/img/slide1.jpg') }});background-size:cover;background-position:center;">
            <div class="container">
                <h1 class="text-white font-weight-bold mb-1">Checkout</h1>
                <p class="text-light mb-0">Simply and securely place your order</p>
            </div>
        </section>

        <div class="container py-5">
            <div class="my-4">
                @if (session()->has('alertsuccess'))
                    <div class="col-12">
                        <div class="alert alert-success">
                            {{ session()->get('alertsuccess') }}
                        </div>
                    </div>
                @endif

                @if (session()->has('alerterror'))
                    <div class="col-12">
                        <div class="alert alert-danger">
                            {{ session()->get('alerterror') }}
                        </div>
                    </div>
                @endif

                <form id="checkout-form" method="POST" action="{{ route('checkoutstore') }}"
                    enctype="multipart/form-data" data-stripe-publishable-key="{{ env('STRIPE_KEY') }}">
                    @csrf

                    <div class="row">

                        <!-- LEFT COLUMN -->
                        <div class="col-12 col-md-7 col-lg-8 mb-4">
                            <!-- BILLING ADDRESS -->
                            <div class="cart-item-card shadow-sm">
                                <div class="card-header bg-light border font-weight-bold px-4">
                                    <h5 class="mb-0"><i class="fa fa-user mr-2"></i>Billing Address</h5>
                                </div>
                                <div class="card-body border">

                                    @auth
                                        <div class="mb-3">
                                            <div class="d-inline-block mr-2">
                                                <input type="radio" name="billing_address_type" id="billing_address_type_select" value="select"
                                                    class="d-none" {{ !$billingAddresses->isEmpty() ? 'checked' : '' }} autocomplete="off">
                                                <label class="btn rounded-pill" for="billing_address_type_select">
                                                    Select Address
                                                </label>
                                            </div>
                                            <div class="d-inline-block">
                                                <input type="radio" name="billing_address_type" id="billing_address_type_new" value="new"
                                                    class="d-none" {{ $billingAddresses->isEmpty() ? 'checked' : '' }} autocomplete="off">
                                                <label class="btn rounded-pill" for="billing_address_type_new">
                                                    Add New
                                                </label>
                                            </div>
                                        </div>

                                        <div class="address-content">
                                            <div class="billing-select-content" @if($billingAddresses->isEmpty()) style="display: none;" @endif>
                                                @if ($billingAddresses->isEmpty())
                                                    <div class="alert alert-info">No saved billing addresses.</div>
                                                @else
                                                    <div class="row">
                                                        <fieldset id="billing-list-fieldset">
                                                            @include(
                                                                'frontend.checkout-partials.address-list',
                                                                [
                                                                    'addressCollection' => $billingAddresses,
                                                                    'fieldName' => 'billing_address_id',
                                                                ]
                                                            )
                                                        </fieldset>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="billing-new-content" @if(!$billingAddresses->isEmpty()) style="display: none;" @endif>
                                                <fieldset id="billing-form-fieldset">
                                                    @include('frontend.checkout-partials.billing-address-form')
                                                </fieldset>
                                            </div>
                                        </div>
                                    @else
                                        <fieldset id="billing-form-fieldset">
                                            @include('frontend.checkout-partials.billing-address-form')
                                        </fieldset>
                                    @endauth
                                </div>
                            </div>

                            {{-- SAME AS BILLING --}}
                            <div class="custom-control custom-checkbox mb-4">
                                <input type="checkbox" class="custom-control-input" id="same-as-billing"
                                    name="same_as_billing" checked>
                                <label class="custom-control-label" for="same-as-billing">
                                    Shipping address is the same as billing address
                                </label>
                            </div>

                            <!-- SHIPPING ADDRESS -->
                            <div class="cart-item-card shadow-sm" id="shipping-address-card" style="display: none;">
                                <div class="card-header bg-light border font-weight-bold px-4">
                                    <h5 class="mb-0"><i class="fa fa-truck mr-2"></i>Shipping Address</h5>
                                </div>
                                <div class="card-body border">

                                    @auth
                                        <div class="mb-3">
                                            <div class="d-inline-block mr-2">
                                                <input type="radio" name="shipping_address_type" id="shipping_address_type_select" value="select"
                                                    class="d-none" {{ !$addresses->isEmpty() ? 'checked' : '' }} autocomplete="off">
                                                <label class="btn rounded-pill" for="shipping_address_type_select">
                                                    Select Address
                                                </label>
                                            </div>
                                            <div class="d-inline-block">
                                                <input type="radio" name="shipping_address_type" id="shipping_address_type_new" value="new"
                                                    class="d-none" {{ $addresses->isEmpty() ? 'checked' : '' }} autocomplete="off">
                                                <label class="btn rounded-pill" for="shipping_address_type_new">
                                                    Add New
                                                </label>
                                            </div>
                                        </div>

                                        <div class="address-content">
                                            <div class="shipping-select-content" @if($addresses->isEmpty()) style="display: none;" @endif>
                                                @forelse($addresses->where('address_type','shipping') as $address)
                                                    <label class="custom-control custom-radio d-block mb-2">
                                                        <input type="radio" name="shipping_address_id"
                                                            value="{{ $address->id }}" class="custom-control-input"
                                                            @if($address->is_default)
                                                                checked
                                                            @elseif($loop->first && !$addresses->where('address_type','shipping')->where('is_default', true)->first())
                                                                checked
                                                            @endif>
                                                        <span class="custom-control-label">
                                                            @if ($address->address1)
                                                                {{ $address->address1 }},
                                                            @endif
                                                            @if ($address->address2)
                                                                {{ $address->address2 }},
                                                            @endif
                                                            @if ($address->city)
                                                                {{ $address->city }},
                                                            @endif
                                                            @if ($address->province && isset($address->province->title))
                                                                {{ $address->province->title }},
                                                            @endif
                                                            @if ($address->zipcode)
                                                                {{ $address->zipcode }},
                                                            @endif
                                                            @if ($address->country && isset($address->country->title))
                                                                {{ $address->country->title }},
                                                            @endif
                                                        </span>
                                                    </label>
                                                @empty
                                                    <div class="alert alert-info">No saved shipping addresses.</div>
                                                @endforelse
                                            </div>

                                            <div class="shipping-new-content" @if(!$addresses->isEmpty()) style="display: none;" @endif>
                                                <fieldset id="shipping-form-fieldset">
                                                    @include('frontend.checkout-partials.shipping-address-form')
                                                </fieldset>
                                            </div>
                                        </div>
                                    @endauth
                                </div>
                            </div>

                            <!-- ADDITIONAL INFORMATION -->
                            <div class="cart-item-card shadow-sm">
                                <div class="card-header bg-light border font-weight-bold px-4">
                                    <h5 class="mb-0"><i class="fa fa-comment mr-2"></i>Additional Information</h5>
                                </div>
                                <div class="card-body border">
                                    <textarea class="form-control" name="ordernotes" rows="4" placeholder="Order notes (optional)"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- RIGHT COLUMN - ORDER SUMMARY -->
                        <div class="col-12 col-md-5 col-lg-4">
                            <div class="card shadow-sm sticky-top" style="top:150px;">
                                <div class="card-header bg-light border font-weight-bold px-4">
                                    <h5 class="mb-0 text-white"><i class="fa fa-shopping-cart mr-2"></i>Your Order</h5>
                                </div>
                                <div class="card-body border">

                                    @foreach ($cartitems as $item)
                                        <div class="d-flex justify-content-between border-bottom py-2">
                                            <div>{{ $item->product->productname }} × {{ $item->qty }}</div>
                                            <div>
                                                {{ formatAmount(
                                                    ($item->product->getCustomerDiscountPrice() ?? $item->product->getCustomerPrice()) * $item->qty,
                                                ) }}
                                            </div>
                                        </div>
                                    @endforeach

                                    @if (Session::has('coupon'))
                                        <div class="d-flex justify-content-between py-2 text-success">
                                            <div>Coupon ({{ $carttotals['coupon_name'] }})</div>
                                            <div>-{{ formatAmount($carttotals['discount_amount']) }}</div>
                                        </div>
                                    @endif

                                    <!-- SHIPPING OPTIONS -->
                                    <div class="d-flex justify-content-between py-2">
                                        <div>Shipping</div>
                                        <div id="shipping-amount">{{ formatAmount(0) }}</div>
                                    </div>
                                    <div id="shipping-options" class="" style="display: none;">
                                        <div class="small text-muted mb-2">
                                            <i class="fa fa-truck mr-2"></i>
                                            <span id="shipping-service-name">UPS</span> shipping
                                            <span id="shipping-delivery-time"></span>
                                        </div>
                                        <div id="shipping-rates-list">
                                            <!-- Single shipping rate will be displayed here -->
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between py-2">
                                        <div>Tax</div>
                                        <div id="tax-amount">{{ formatAmount($carttotals['tax_amount'] ? $carttotals['tax_amount'] : 0) }}</div>
                                    </div>

                                    <div class="d-flex justify-content-between py-2 font-weight-bold">
                                        <div>Total</div>
                                        <div id="total-amount">{{ formatAmount($carttotals['total_with_tax'] ? $carttotals['total_with_tax'] : $carttotals['total_amount']) }}</div>
                                    </div>

                                    <!-- PAYMENT METHODS -->
                                    <div class="">
                                        <h6 class="font-weight-bold mb-3">Payment Methods</h6>

                                        <div class="accordion" id="paymentAccordion">
                                            <!-- PURCHASE ORDER -->
                                            <div class="card">
                                                <div class="card-header p-0" id="purchaseOrderHeading">
                                                    <h2 class="mb-0 pt-0">
                                                        <button class="btn btn-light btn-block text-left d-flex justify-content-between align-items-center"
                                                                type="button"
                                                                data-toggle="collapse"
                                                                data-target="#purchaseOrderCollapse"
                                                                aria-expanded="true"
                                                                aria-controls="purchaseOrderCollapse">
                                                            <label class="mb-0 d-flex align-items-center flex-grow-1">
                                                                <input type="radio" name="payment_type" value="Purchase Order"
                                                                    checked class="mr-2 payment-radio">
                                                                <span class="font-weight-bold"><i class="fa fa-file-invoice mr-2"></i>Purchase Order</span>
                                                            </label>
                                                            <i class="fas fa-chevron-down accordion-icon"></i>
                                                        </button>
                                                    </h2>
                                                </div>
                                                <div id="purchaseOrderCollapse" class="collapse show" aria-labelledby="purchaseOrderHeading" data-parent="#paymentAccordion">
                                                    <div class="card-body border-top-0">
                                                        <input class="form-control mb-2" name="purchaseno"
                                                            placeholder="PO Number">
                                                        <div class="file-upload-wrapper">
                                                            <label for="purchasedoc" class="file-upload-label p-2">
                                                                <i class="fas fa-cloud-upload-alt mb-2"></i>
                                                                <span class="file-upload-text mb-0">Choose file or drag here</span>
                                                                <span class="file-upload-hint">Support PDF, DOC, DOCX</span>
                                                            </label>
                                                            <input type="file" name="purchasedoc" id="purchasedoc" class="file-upload-input" accept=".pdf,.doc,.docx">
                                                            <div class="file-upload-preview" id="file-preview"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ONLINE PAYMENT -->
                                            <div class="card">
                                                <div class="card-header p-0" id="onlinePaymentHeading">
                                                    <h2 class="mb-0 pt-0">
                                                        <button class="btn btn-light btn-block text-left d-flex justify-content-between align-items-center collapsed"
                                                                type="button"
                                                                data-toggle="collapse"
                                                                data-target="#onlinePaymentCollapse"
                                                                aria-expanded="false"
                                                                aria-controls="onlinePaymentCollapse">
                                                            <label class="mb-0 d-flex align-items-center flex-grow-1">
                                                                <input type="radio" name="payment_type" value="ONLINE"
                                                                    class="mr-2 payment-radio">
                                                                <span class="font-weight-bold"><i class="fa fa-credit-card mr-2"></i>Online Payment</span>
                                                            </label>
                                                            <i class="fas fa-chevron-down accordion-icon"></i>
                                                        </button>
                                                    </h2>
                                                </div>
                                                <div id="onlinePaymentCollapse" class="collapse" aria-labelledby="onlinePaymentHeading" data-parent="#paymentAccordion">
                                                    <div class="card-body border-top-0">
                                                        <input type="text" class="form-control mb-2 card-num"
                                                            name="card_number" placeholder="Card Number">
                                                        <input type="text" class="form-control mb-2 card-cvc" name="card_cvc"
                                                            placeholder="CVC">
                                                        <div class="row">
                                                            <div class="col">
                                                                <input type="text" class="form-control card-expiry-month"
                                                                    name="card_month" placeholder="MM">
                                                            </div>
                                                            <div class="col">
                                                                <input type="text" class="form-control card-expiry-year"
                                                                    name="card_year" placeholder="YYYY">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <label class="mt-3">
                                        <input type="checkbox" name="acceptance">
                                        I have read and agree to the website <a target="_blank" href="{{ route('termsandconditions') }}">terms</a> and <a target="_blank" href="{{ route('privacypolicy') }}">privacy policy</a> *
                                    </label>

                                    <button type="submit" class="btn btn-primary btn-block mt-4">
                                        <i class="fa fa-shopping-cart mr-2"></i>Place Order
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://js.stripe.com/v2/"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Frontend\CheckoutRequest', '#checkout-form')->ignore(':hidden') !!}

    <script>

        $(document).on('change', '#same-as-billing', function() {
            $('#shipping-address-card').toggle(!$(this).prop('checked'));
            // Recalculate tax when same-as-billing changes
            setTimeout(calculateTax, 500);
            // Recalculate shipping when same-as-billing changes
            setTimeout(calculateShippingRates, 600);
        });

        // Tax calculation function
        function calculateTax() {
            // Use shipping address for tax calculation
            const addressData = getShippingAddressData();

            // Prepare AJAX data
            const ajaxData = {
                _token: $('meta[name="csrf-token"]').attr('content'),
                amount: getSubtotalAmount(),
                shipping: 0  // Tax calculated on subtotal only, shipping added later
            };

            // Check if using address_id or direct form fields
            if (addressData.address_id) {
                ajaxData.address_id = addressData.address_id;
            } else {
                // Send all form fields directly - controller will handle mapping
                ajaxData.to_country = addressData.country;
                ajaxData.to_zip = addressData.zip;
                ajaxData.to_state = addressData.state;
                ajaxData.to_city = addressData.city;
                ajaxData.to_street = addressData.street;
            }

            $.ajax({
                url: '{{ route("tax.calculate") }}',
                method: 'POST',
                data: ajaxData,
                beforeSend: function() {
                    // Show loading state
                },
                success: function(response) {
                    if (response.tax_amount && response.tax_amount > 0) {
                        $('#tax-amount').text(formatAmount(response.tax_amount)).parent().show();
                        updateTotalDisplay(response.tax_amount);
                    } else {
                        // Apply fallback tax when API returns zero
                        const subtotal = getSubtotalAmount();
                        const fallbackTax = subtotal * 0.13; // 13% fallback rate
                        $('#tax-amount').text(formatAmount(fallbackTax)).parent().show();
                        updateTotalDisplay(fallbackTax);
                    }
                },
                error: function(xhr, status, error) {
                    // Apply fallback tax when API fails
                    const subtotal = getSubtotalAmount();
                    const fallbackTax = subtotal * 0.13; // 13% fallback rate
                    $('#tax-amount').text(formatAmount(fallbackTax)).parent().show();
                    updateTotalDisplay(fallbackTax);
                }
            });
        }

        // Shipping rates calculation function
        function calculateShippingRates() {

            const addressData = getShippingAddressData();
            const ajaxData = {
                _token: $('meta[name="csrf-token"]').attr('content')
            };

            // Add address data to request
            if (addressData.address_id) {
                ajaxData.shipping_address_id = addressData.address_id;
            } else {
                // Send all form fields directly - controller will handle mapping
                ajaxData.sfirstname = addressData.firstname;
                ajaxData.slastname = addressData.lastname;
                ajaxData.sstreetaddress1 = addressData.street?.split(' ')[0] || '';
                ajaxData.sstreetaddress2 = addressData.street?.split(' ').slice(1).join(' ') || '';
                ajaxData.scity = addressData.city;
                ajaxData.spostcode = addressData.zip;
                ajaxData.scountry_id = addressData.countryId;
                ajaxData.sprovince_id = addressData.stateId;
            }

            // Add same as billing flag
            ajaxData.same_as_billing = $('#same-as-billing').is(':checked');

            // Add cart items with weight and dimensions including units
            const cartItems = [];
            $('.cart-item-card').each(function() {
                const $item = $(this);
                const weight = parseFloat($item.data('weight') || 0);
                const weightUnit = $item.data('weight-unit') || 'gram';
                const length = parseFloat($item.data('length') || 0);
                const width = parseFloat($item.data('width') || 0);
                const height = parseFloat($item.data('height') || 0);
                const sizeUnit = $item.data('size-unit') || 'cm';
                const quantity = parseInt($item.find('.qty-input').val() || 1);

                cartItems.push({
                    weight: weight,
                    weight_unit: weightUnit,
                    length: length,
                    width: width,
                    height: height,
                    size_unit: sizeUnit,
                    quantity: quantity
                });
            });

            ajaxData.cart_items = cartItems;

            // Disable place order button during calculation
            const placeOrderBtn = $('button[type="submit"]');
            const originalBtnText = placeOrderBtn.html();
            placeOrderBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i>Calculating Shipping...');

            $.ajax({
                url: '{{ route("checkout.shipping-rates") }}',
                method: 'POST',
                data: ajaxData,
                beforeSend: function() {
                    $('#shipping-rates-list').html('<div class="text-muted"><i class="fa fa-spinner fa-spin mr-2"></i>Calculating shipping rates...</div>');
                    $('#shipping-options').show();
                },
                success: function(response) {

                    if (response.success && response.free_shipping) {
                        // Free shipping applied
                        $('#shipping-rates-list').html(`
                            <div class="alert alert-success">
                                <i class="fa fa-truck mr-2"></i>
                                ${response.message || 'Free shipping applied!'}
                            </div>
                            <input type="hidden" id="selected-shipping-rate" value="0">
                        `);
                        $('#shipping-service-name').text('Free Shipping');
                        $('#shipping-delivery-time').text('(5-7 business days)');
                        $('#shipping-options').show();
                        updateShippingDisplay(0);
                    } else if (response.success && response.rates && response.rates.length > 0) {
                        // Store rates data globally for access
                        window.availableShippingRates = response.rates;

                        // Display shipping rates
                        let ratesHtml = '';
                        response.rates.forEach(function(rate) {
                            ratesHtml += `
                                <div class="custom-control custom-radio mb-2">
                                    <input type="radio" name="shipping_rate" id="rate_${rate.rate_id}"
                                           class="custom-control-input" value="rate_${rate.rate_id}">
                                    <label class="custom-control-label" for="rate_${rate.rate_id}">
                                        <strong>${rate.service_type?.name || rate.service_type}</strong> -
                                        $${rate.shipping_amount.amount}
                                    </label>
                                </div>
                            `;
                        });
                        $('#shipping-rates-list').html(ratesHtml + '<input type="hidden" id="selected-shipping-rate" value="0">');
                        $('#shipping-options').show();

                        // Select first rate by default
                        if (response.rates.length > 0) {
                            const firstRate = response.rates[0];
                            $(`#rate_${firstRate.rate_id}`).prop('checked', true);
                            // Store the shipping amount directly in hidden input
                            $('#selected-shipping-rate').val(firstRate.shipping_amount.amount);
                            // Update display with first rate amount
                            updateShippingDisplay(firstRate.shipping_amount.amount);
                        }
                    } else if (response.fallback_rate) {
                        // Show fallback shipping option
                        $('#shipping-rates-list').html(`
                            <div class="alert alert-warning mb-0 py-2">
                                <i class="fa fa-info-circle mr-2"></i>
                                ${response.message || 'Standard shipping applied'}
                            </div>
                            <input type="hidden" id="selected-shipping-rate" value="${response.fallback_rate}">
                        `);
                        $('#shipping-service-name').text('Standard Shipping');
                        $('#shipping-delivery-time').text('(5-7 business days)');
                        $('#shipping-options').show();
                        updateShippingDisplay(response.fallback_rate);
                    } else {
                        $('#shipping-rates-list').html('<div class="text-danger">No shipping rates available for this address</div><input type="hidden" id="selected-shipping-rate" value="0">');
                        $('#shipping-options').show();
                        updateShippingDisplay(0);
                    }

                    // Re-enable place order button
                    placeOrderBtn.prop('disabled', false).html(originalBtnText);
                },
                error: function(xhr, status, error) {
                    $('#shipping-rates-list').html('<div class="text-danger">Unable to calculate shipping rates. Please try again.</div><input type="hidden" id="selected-shipping-rate" value="0">');
                    $('#shipping-options').show();
                    updateShippingDisplay(0);

                    // Re-enable place order button
                    placeOrderBtn.prop('disabled', false).html(originalBtnText);
                }
            });
        }

        // Handle shipping rate selection
        $(document).on('change', 'input[name="shipping_rate"]', function() {
            const selectedRateId = $(this).val(); // This is 'rate_xxx' format

            // Find the rate data from the global rates array
            const actualRateId = selectedRateId.replace('rate_', '');
            const selectedRate = window.availableShippingRates.find(rate => rate.rate_id === actualRateId);

            if (selectedRate) {
                const selectedAmount = selectedRate.shipping_amount.amount;
                // Store the shipping amount directly
                $('#selected-shipping-rate').val(selectedAmount);
                // Update shipping display
                updateShippingDisplay(selectedAmount);
            }
        });

        // Prevent form submission if shipping is being calculated
        $('#checkout-form').on('submit', function(e) {
            const placeOrderBtn = $('button[type="submit"]');
            if (placeOrderBtn.prop('disabled')) {
                e.preventDefault();
                return false;
            }
        });

        // Handle AJAX form submission errors
        $(document).ajaxComplete(function(event, xhr, settings) {
            if (settings.url && settings.url.includes('checkout/store') && xhr.status === 400) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.error_type === 'shipping_not_calculated') {
                        // Show toastr error for shipping not calculated
                        toastr.error('Shipping changes missing. Please wait for shipping calculation to complete.');
                    }
                } catch (e) {
                    // Handle other errors normally
                }
            }
        });

        // Update shipping display (simplified - no individual storage needed)
        function updateShippingDisplay(shippingAmount) {
            $('#shipping-amount').text(formatAmount(shippingAmount));

            // Recalculate tax with shipping amount - tax calculation will update total
            setTimeout(calculateTax, 100);
        }

        // Get selected shipping rate
        function getSelectedShippingRate() {
            const selectedRate = $('#selected-shipping-rate').val();
            // Handle empty, undefined, or invalid values
            if (!selectedRate || selectedRate === '' || selectedRate === '0' || isNaN(parseFloat(selectedRate))) {
                return 0;
            }
            return parseFloat(selectedRate);
        }

        function getBillingAddressData() {
            // Check if using saved address
            const selectedAddressId = $('input[name="billing_address_id"]:checked').val();
            if (selectedAddressId) {
                // Return address_id for server-side lookup
                return {
                    address_id: selectedAddressId
                };
            }

            // Get from form fields
            return {
                country: $('#bcountry_id').val() || $('#bcountry').val(),
                state: $('#bprovince_id').val(),
                zip: $('#bpostcode').val(),
                city: $('#bcity').val(),
                street: ($('#bstreetaddress1').val() || '') + ' ' + ($('#bstreetaddress2').val() || '')
            };
        }

        function getShippingAddressData() {
            // Check if "Same as billing" is checked
            if ($('#same-as-billing').is(':checked')) {
                // Use billing address
                const selectedAddressId = $('input[name="billing_address_id"]:checked').val();
                if (selectedAddressId) {
                    return {
                        address_id: selectedAddressId
                    };
                } else {
                    // Use form fields
                    return {
                        country: $('#bcountry_id option:selected').data('iso'),
                        zip: $('#bpostcode').val(),
                        state: $('#bprovince_id option:selected').data('iso'),
                        city: $('#bcity').val(),
                        street: $('#bstreetaddress1').val() + ' ' + $('#bstreetaddress2').val(),
                        countryId: $('#bcountry_id').val(),
                        stateId: $('#bprovince_id').val()
                    };
                }
            } else {
                // Use shipping address
                const selectedAddressId = $('input[name="shipping_address_id"]:checked').val();
                if (selectedAddressId) {
                    return {
                        address_id: selectedAddressId
                    };
                } else {
                    // Use form fields
                    return {
                        country: $('#scountry_id option:selected').data('iso'),
                        zip: $('#spostcode').val(),
                        state: $('#sprovince_id option:selected').data('iso'),
                        city: $('#scity').val(),
                        street: $('#sstreetaddress1').val() + ' ' + $('#sstreetaddress2').val(),
                        countryId: $('#scountry_id').val(),
                        stateId: $('#sprovince_id').val()
                    };
                }
            }
        }

        function getSubtotalAmount() {
            // Get subtotal (pre-discount) for tax calculation
            return {{ $carttotals['subtotal'] }};
        }

        function updateTotalDisplay(taxAmount = 0) {
            const subtotal = getSubtotalAmount();
            const shipping = getSelectedShippingRate();
            const total = subtotal + shipping + taxAmount;
            $('#total-amount').text(formatAmount(total));
        }

        function formatAmount(amount, currency='$') {
            return currency + parseFloat(amount.toFixed(2));
        }

        $(document).ready(function() {
            // Handle billing address type radio buttons
            $(document).on('click', 'label[for="billing_address_type_select"], label[for="billing_address_type_new"]', function() {
                const selectedType = $(this).attr('for').split('_').pop();

                if (selectedType === 'select') {
                    $('.billing-select-content').show();
                    $('.billing-new-content').hide();
                    // Enable address selection when select is chosen
                    $('input[name="billing_address_id"]').prop('disabled', false);

                    // Calculate tax and shipping only when select is chosen
                    setTimeout(calculateTax, 500);
                    setTimeout(calculateShippingRates, 600);
                } else if (selectedType === 'new') {
                    $('.billing-select-content').hide();
                    $('.billing-new-content').show();
                    // Disable address selection when new is chosen
                    $('input[name="billing_address_id"]').prop('disabled', true);

                    // Don't calculate tax/shipping immediately for new address
                    // Wait for user to enter address details
                }
            });

            // Handle shipping address type radio buttons
            $(document).on('click', 'label[for="shipping_address_type_select"], label[for="shipping_address_type_new"]', function() {
                const selectedType = $(this).attr('for').split('_').pop();

                if (selectedType === 'select') {
                    $('.shipping-select-content').show();
                    $('.shipping-new-content').hide();
                    // Enable address selection when select is chosen
                    $('input[name="shipping_address_id"]').prop('disabled', false);

                    // Calculate tax and shipping only when select is chosen
                    setTimeout(calculateTax, 500);
                    setTimeout(calculateShippingRates, 600);
                } else if (selectedType === 'new') {
                    $('.shipping-select-content').hide();
                    $('.shipping-new-content').show();
                    // Disable address selection when new is chosen
                    $('input[name="shipping_address_id"]').prop('disabled', true);

                    // Don't calculate tax/shipping immediately for new address
                    // Wait for user to enter address details
                }
            });

            // Initialize the correct state on page load
            const billingType = $('input[name="billing_address_type"]:checked').val();
            if (billingType === 'new') {
                $('input[name="billing_address_id"]').prop('disabled', true);
            }

            const shippingType = $('input[name="shipping_address_type"]:checked').val();
            if (shippingType === 'new') {
                $('input[name="shipping_address_id"]').prop('disabled', true);
            }

            // Handle file selection
            function handleFileSelect(file) {
                if (!file) return;

                const fileSize = (file.size / 1024).toFixed(2) + ' KB';
                $('#file-preview').html(`
                    <div class="file-info">
                        <div>
                            <div class="file-name">${file.name}</div>
                            <div class="file-size">${fileSize}</div>
                        </div>
                        <button type="button" class="remove-file" onclick="removeFile()">Remove</button>
                    </div>
                `).addClass('show');
            }

            // Calculate tax on address changes
            $(document).on('change', '#bcountry_id, #bprovince_id, #bpostcode, #bcity, #bstreetaddress1, #bstreetaddress2', function() {
                setTimeout(calculateTax, 500); // Debounce
                setTimeout(calculateShippingRates, 600); // Calculate shipping after tax
            });

            $(document).on('change', 'input[name="billing_address_id"]', function() {
                setTimeout(calculateTax, 500);
                setTimeout(calculateShippingRates, 600);
            });

            // Calculate tax on shipping address changes
            $(document).on('change', '#scountry_id, #sprovince_id, #spostcode, #scity, #sstreetaddress1, #sstreetaddress2', function() {
                setTimeout(calculateTax, 500); // Debounce
                setTimeout(calculateShippingRates, 600); // Calculate shipping after tax
            });

            $(document).on('change', 'input[name="shipping_address_id"]', function() {
                setTimeout(calculateTax, 500);
                setTimeout(calculateShippingRates, 600);
            });

            // Initial tax calculation
            @if(isset($carttotals['tax_amount']) && $carttotals['tax_amount'] > 0)
                // Tax already calculated server-side
            @else
                calculateTax();
            @endif

            // Initial shipping rates calculation
            setTimeout(calculateShippingRates, 1000);

            $(document).on('submit', '#checkout-form', function(e) {
                e.preventDefault();

                const formElement = this; // Store reference to form
                const submitButton = $(this).find('button[type="submit"]');
                submitButton.prop('disabled', true).html('<i class="fa fa-sync fa-spin mr-2"></i>Processing...');
                const formData = new FormData(this);
                const paymentType = $('input[name="payment_type"]:checked').val();

                if (paymentType === 'ONLINE') {
                    Stripe.setPublishableKey($(this).data('stripe-publishable-key'));
                    Stripe.createToken({
                        number: $('.card-num').val(),
                        cvc: $('.card-cvc').val(),
                        exp_month: $('.card-expiry-month').val(),
                        exp_year: $('.card-expiry-year').val()
                    }, function(status, response) {
                        if (response.error) {
                            toastr.error(response.error.message);
                            return;
                        }
                        formData.append('stripeToken', response.id);
                        submitForm(formData, formElement); // Use stored form reference
                    });
                } else {
                    // For Purchase Order and other payment types
                    submitForm(formData, formElement); // Use stored form reference
                }
            });

            // Submit form via AJAX
            function submitForm(formData, formElement) {
                const url = $(formElement).attr('action');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message || 'Order placed successfully!');
                            setTimeout(() => window.location = response.redirect, 2000);
                        } else {
                            toastr.error(response.message);
                            $(formElement).find('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-sync fa-spin mr-2"></i>Processing...');
                        }
                    },
                    error: function(xhr) {
                        $.each(xhr.responseJSON.errors, function(key, value) {
                            toastr.error(value);
                        });
                        $(formElement).find('button[type="submit"]').prop('disabled', false).html('<i class="fa fa-shopping-cart mr-2"></i>Place Order');
                    }
                });
            }

            $('#purchasedoc').on('change', function(e) {
                handleFileSelect(e.target.files[0]);
            });

            $('.file-upload-label').on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('dragover');
            }).on('dragleave drop', function(e) {
                e.preventDefault();
                $(this).removeClass('dragover');
            }).on('drop', function(e) {
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    $('#purchasedoc')[0].files = files;
                    handleFileSelect(files[0]);
                }
            });

            // Global function for file removal
            window.removeFile = function() {
                $('#purchasedoc').val('');
                $('#file-preview').removeClass('show').html('');
            };

            // Payment accordion functionality
            $('.payment-radio').on('change', function() {
                const selectedPayment = $(this).val();

                // Update accordion icons
                $('.accordion-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');

                if (selectedPayment === 'Purchase Order') {
                    // Collapse online payment, expand purchase order
                    $('#onlinePaymentCollapse').collapse('hide');
                    $('#purchaseOrderCollapse').collapse('show');
                    $('#purchaseOrderHeading .accordion-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                } else if (selectedPayment === 'ONLINE') {
                    // Collapse purchase order, expand online payment
                    $('#purchaseOrderCollapse').collapse('hide');
                    $('#onlinePaymentCollapse').collapse('show');
                    $('#onlinePaymentHeading .accordion-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                }
            });

            // Prevent collapsing of currently selected payment method
            $('#purchaseOrderCollapse').on('hide.bs.collapse', function(e) {
                // Prevent collapse if Purchase Order is currently selected
                if ($('#purchaseOrderHeading .payment-radio').is(':checked')) {
                    e.preventDefault();
                    return false;
                }
            });

            $('#onlinePaymentCollapse').on('hide.bs.collapse', function(e) {
                // Prevent collapse if Online Payment is currently selected
                if ($('#onlinePaymentHeading .payment-radio').is(':checked')) {
                    e.preventDefault();
                    return false;
                }
            });

            // Update accordion icons on collapse/expand
            $('#purchaseOrderCollapse').on('show.bs.collapse', function() {
                $('#purchaseOrderHeading .accordion-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $('#purchaseOrderHeading .payment-radio').prop('checked', true);
            }).on('hidden.bs.collapse', function() {
                if (!$('#purchaseOrderHeading .payment-radio').is(':checked')) {
                    $('#purchaseOrderHeading .accordion-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            });

            $('#onlinePaymentCollapse').on('show.bs.collapse', function() {
                $('#onlinePaymentHeading .accordion-icon').removeClass('fa-chevron-down').addClass('fa-chevron-up');
                $('#onlinePaymentHeading .payment-radio').prop('checked', true);
            }).on('hidden.bs.collapse', function() {
                if (!$('#onlinePaymentHeading .payment-radio').is(':checked')) {
                    $('#onlinePaymentHeading .accordion-icon').removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            });
        });
    </script>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/checkout.css') }}">
    <style>
        /* Radio button styling for address type buttons */
        input[name="billing_address_type"]:checked + label,
        input[name="shipping_address_type"]:checked + label {
            background-color: var(--blue-600) !important;
            border-color: var(--blue-600) !important;
            color: white !important;
        }

        input[name="billing_address_type"]:not(:checked) + label,
        input[name="shipping_address_type"]:not(:checked) + label {
            background-color: transparent !important;
            border-color: var(--blue-600) !important;
            color: var(--blue-600) !important;
        }

        /* Default styling for the first button (select) */
        input[name="billing_address_type"][value="select"]:not(:checked) + label,
        input[name="shipping_address_type"][value="select"]:not(:checked) + label {
            background-color: var(--blue-600) !important;
            color: white !important;
        }

        /* Default styling for the second button (new) */
        input[name="billing_address_type"][value="new"]:not(:checked) + label,
        input[name="shipping_address_type"][value="new"]:not(:checked) + label {
            background-color: transparent !important;
            border-color: var(--blue-600) !important;
            color: var(--blue-600) !important;
        }
        #file-preview .file-name {
            overflow-wrap: anywhere;
        }
    </style>
@endpush
