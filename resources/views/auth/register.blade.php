@extends('layouts.frontend')
@section('title', 'Login and New Register - Cancard Inc')
@section('description', 'New Customer Registration for Cancard Inc')
@push('styles')
@if(!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
@endpush

@section('content')
<div class="ps-home__content maininnerpage container">
    <div class="row g-0 align-items-stretch">
        <!-- Left Side Card -->
        <div class="col-md-5 d-none d-md-block">
            <div class="p-2 mt-2">
                <div class="bg-primary benefits-card px-5 pt-4 pb-5 d-flex flex-column mt-5" style="border-radius: 40px">
                    <div class="text-center mb-4">
                        <span class="fa-stack fa-lg fa-3x h1" style="margin-top: -104px">
                            <i class="icon-circle fa-stack-2x fa-inverse" style="text-shadow: 2px 2px 8px #00000047;"></i>
                            <i class="icon-shopping-cart fa-stack-1x text-primary mt-3"></i>
                        </span>
                        <h3 class="fw-bold text-white">Register with us for all these great benefits!</h3>
                        <img class="mb-2" width="800" height="1"
                            src="{{ asset('assets/images/line.png') }}"
                            alt="Explore Categories" style="width: 80px; height: 4px;">
                    </div>

                    <!-- Benefit Items -->
                    <div class="benefit-item d-flex align-items-center mb-3">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 46px; height: 46px;">
                            <i class="icon-tags text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-0">Exclusive Discounts</h5>
                            <p class="text-white-50 mb-0 small">Get access to member-only pricing</p>
                        </div>
                    </div>

                    <div class="benefit-item d-flex align-items-center mb-3">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 46px; height: 46px;">
                            <i class="icon-bolt text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-0">Fast Checkout</h5>
                            <p class="text-white-50 mb-0 small">Save time with quick quotes</p>
                        </div>
                    </div>

                    <div class="benefit-item d-flex align-items-center mb-3">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 46px; height: 46px;">
                            <i class="icon-history text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-0">Order Tracking</h5>
                            <p class="text-white-50 mb-0 small">Real-time updates on your purchases</p>
                        </div>
                    </div>

                    <div class="benefit-item d-flex align-items-center">
                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 46px; height: 46px;">
                            <i class="icon-file-invoice text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-0">Document Access</h5>
                            <p class="text-white-50 mb-0 small">Download invoices and receipts</p>
                        </div>
                    </div>

                    <div class="py-3"></div>
                </div>
            </div>
        </div>

        <!-- Right Side Registration -->
        <div class="col-md-7 bg-white p-4">
            <h1 class="ps-home_title mb-0">Register</h1>
            <p class="mb-3">Please fill in the registration form below in order to create an account with us</p>

            <x-jet-validation-errors class="mb-3 alert alert-danger" />

            <form method="POST" action="{{ route('customregister') }}" id="register-form">
                @csrf
                <!-- Dummy inputs to prevent Chrome autofill -->
                <input style="position: absolute; left: -9999px; width: 1px; height: 1px; opacity: 0;" type="text" name="fakeusernameremembered" autocomplete="username" tabindex="-1" />
                <input style="position: absolute; left: -9999px; width: 1px; height: 1px; opacity: 0;" type="password" name="fakepasswordremembered" autocomplete="current-password" tabindex="-1" />
                <div class="row">

                    <!-- First & Last Name -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">First Name*</label>
                            <input type="text" class="form-control form-control-sm" name="bill_firstname"
                                value="{{ old('bill_firstname') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Last Name*</label>
                            <input type="text" class="form-control form-control-sm" name="bill_lastname"
                                value="{{ old('bill_lastname') }}">
                        </div>
                    </div>

                    <!-- Account Type -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Account Type*</label>
                            <select name="account_type" id="account_type" class="form-control form-control-sm">
                                <option value="0" {{ old('account_type') == '0' ? 'selected' : '' }}>Individual</option>
                                <option value="2" {{ old('account_type') == '2' ? 'selected' : '' }}>Corporate</option>
                            </select>
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Username*</label>
                            <input type="text" class="form-control form-control-sm" name="username" id="username"
                                value="{{ old('username') }}" autocomplete="off" >
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Email*</label>
                            <div class="input-group">
                                <input type="email" class="form-control form-control-sm" name="email" id="email"
                                    value="{{ old('email') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary btn-sm" type="button" id="send-email-otp">Verify OTP</button>
                                </div>
                            </div>
                            <span id="send-otp-error" class="text-danger small mt-1 otp-message"></span>
                            <span id="send-otp-success" class="text-success small mt-1 otp-message"></span>
                        </div>
                    </div>

                    <!-- Enter OTP -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Enter OTP*</label>
                            <input type="text" class="form-control form-control-sm" name="email_otp" id="email_otp"
                                placeholder="Enter 4-digit OTP" value="{{ old('email_otp') }}">
                            @error('email_otp')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Industry Type -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Industry Type</label>
                            <select name="industry_type[]" id="industry_type" multiple class="form-control form-control-sm select2 sm-select">
                                @foreach ($applications as $item )
                                    <option value="{{ $item->id }}" {{ (is_array(old('industry_type')) && in_array($item->id, old('industry_type'))) ? 'selected' : '' }}>{{ $item->applicationname }}</option>
                                @endforeach

                                {{-- <option value="healthcare" {{ old('industry_type')=='healthcare'?'selected':'' }}>Healthcare</option>
                                <option value="industrial" {{ old('industry_type')=='industrial'?'selected':'' }}>Industrial</option>
                                <option value="all" {{ old('industry_type')=='all'?'selected':'' }}>All</option> --}}
                            </select>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Password*</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-sm" name="password">
                                <div class="input-group-append password-eye">
                                    <span class="input-group-text"><i class="icon-eye-slash"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-4">
                        <div class="form-group mb-1">
                            <label class="mb-0">Confirm Password*</label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-sm" name="password_confirmation">
                                <div class="input-group-append password-eye">
                                    <span class="input-group-text"><i class="icon-eye-slash"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Company Information -->
                    <div class="col-12 mt-2">
                        <h5 class="border-bottom pb-2 mb-3">Company Information</h5>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-1">
                            <label class="mb-0">Company Name*</label>
                            <input type="text" class="form-control form-control-sm" name="company" value="{{ old('company') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group mb-1">
                            <label class="mb-0">Your Company Role*</label>
                            <input type="text" class="form-control form-control-sm" name="posttitle"
                                value="{{ old('posttitle') }}">
                        </div>
                    </div>

                    <!-- Billing Address -->
                    <div class="col-12 mt-3">
                        <p class="mb-1"><strong>Billing Address (Bill To)</strong></p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Address Line 1*</label>
                                    <input type="text" class="form-control form-control-sm" name="bill_address1"
                                        value="{{ old('bill_address1') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Address Line 2</label>
                                    <input type="text" class="form-control form-control-sm" name="bill_address2"
                                        value="{{ old('bill_address2') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Country*</label>
                                    <select class="custom-select form-control form-control-sm" id="bill_country" name="bill_country">
                                        <option value="">Select</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-code="{{ $country->phonecode }}" {{ old('bill_country')==$country->id?'selected':'' }}>
                                                {{ $country->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Province/State*</label>
                                    <select class="custom-select form-control form-control-sm" id="bill_state" name="bill_state">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">City*</label>
                                    <input type="text" class="form-control form-control-sm" name="bill_city"
                                        value="{{ old('bill_city') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Postal Code*</label>
                                    <input type="text" class="form-control form-control-sm" id="bill_zipcode" name="bill_zipcode"
                                        value="{{ old('bill_zipcode') }}">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Phone*</label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text px-3" id="countrycode">(+1)</span>
                                        </div>
                                        <input type="text" class="form-control form-control-sm" name="phoneno" id="phoneno"
                                            value="{{ old('phoneno') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address Toggle -->
                    <div class="col-12 mt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="same_as_billing" name="same_as_billing" value="1" checked>
                            <label class="form-check-label" for="same_as_billing">Shipping address same as billing</label>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="col-12 mt-3" id="shipping_address" style="display:none;">
                        <p><strong>Shipping Address (Ship To)</strong></p>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Address Line 1*</label>
                                    <input type="text" class="form-control form-control-sm" name="ship_address1"
                                        value="{{ old('ship_address1') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Address Line 2</label>
                                    <input type="text" class="form-control form-control-sm" name="ship_address2"
                                        value="{{ old('ship_address2') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Country*</label>
                                    <select class="custom-select form-control form-control-sm" id="ship_country" name="ship_country">
                                        <option value="">Select</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-code="{{ $country->phonecode }}" {{ old('ship_country')==$country->id?'selected':'' }}>
                                                {{ $country->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Province/State*</label>
                                    <select class="custom-select form-control form-control-sm" id="ship_state" name="ship_state">
                                        <option value="">Select</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">City*</label>
                                    <input type="text" class="form-control form-control-sm" name="ship_city"
                                        value="{{ old('ship_city') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-1">
                                    <label class="mb-0">Postal Code*</label>
                                    <input type="text" class="form-control form-control-sm" name="ship_zipcode" id="ship_zipcode"
                                        value="{{ old('ship_zipcode') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="col-12 mt-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="terms_check" value="1">
                            <label class="form-check-label">
                                I agree to all the <a href="{{ route('termsandconditions') }}" target="_blank">Terms</a> and
                                <a href="{{ route('privacypolicy') }}" target="_blank">Privacy Policy</a> *
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="marketing_check" value="1">
                            <label class="form-check-label">
                                I wish to receive marketing and promotional emails
                            </label>
                        </div>
                    </div>

                    <!-- reCAPTCHA -->
                    @if(!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
                    <div class="col-md-12 pt-3">
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        @error('g-recaptcha-response')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                    @endif

                    <!-- Register Button -->
                    <div class="col-12 d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Already registered?
                            <a href="{{ route('login') }}">Sign In</a>
                        </div>
                        <button class="btn btn-primary">Register</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
{!! JsValidator::formRequest('App\Http\Requests\Backend\RegisterRequest', '#register-form') !!}

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
<script src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>
<link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />

<script>
$(function () {
    const masks = {
        91:  "99999-99999",     // India
        971: "5-000-0000",     // UAE
        1:   "(000) 000-0000",  // Canada / USA
        52:  "(000) 000-0000"   // Mexico
    };

    const $country = $('#bill_country');
    const $phone = $('#phoneno');

    $country.on('change', function () {
        const code = $country.find('option:selected').data('code');
        $phone.mask(masks[code] || "99999 99999");
        $('#countrycode').text(`(+${code})`);
    });
});
</script>
<script>
    $(document).ready(function () {
        $('#industry_type').select2();
    })
</script>
<script>
$(function () {
    // password eye toggle
    $('.password-eye').click(function(){
        const input = $(this).siblings('input');
        const icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('icon-eye-slash').addClass('icon-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('icon-eye').addClass('icon-eye-slash');
        }
    });

    // shipping toggle
    $('#same_as_billing').on('change', function(){
        $('#shipping_address').toggle(!this.checked);
    });

    // ajax load states
    function loadProvinces(countryId, selectBox, selected = null) {
        selectBox.html('<option value="">Select</option>');
        if (!countryId) return;
        $.get('/api/provinces', { country_id: countryId }, function(data){
            $.each(data, function(_, row){
                selectBox.append(
                    `<option value="${row.id}" ${selected == row.id ? 'selected' : ''}>${row.title}</option>`
                );
            });
        });
    }

    $('#bill_country').change(function(){
        loadProvinces($(this).val(), $('#bill_state'));
        $('#bill_zipcode').val('');
    });

    $('#ship_country').change(function(){
        loadProvinces($(this).val(), $('#ship_state'));
        $('#ship_zipcode').val('');
    });

    var isOtpCooldown = false;

    function checkEmailStatus() {
        if (isOtpCooldown) return;
        var emailInput = $('#email');
        var email = emailInput.val().trim();
        var $btn = $('#send-email-otp');

        var emailReg = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!email || !emailReg.test(email)) {
            $btn.prop('disabled', true);
            return;
        }

        var hasError = emailInput.hasClass('error') || 
                       emailInput.closest('.form-group').hasClass('has-error') || 
                       emailInput.attr('aria-invalid') === 'true';

        var validator = $("#register-form").data('validator');
        if (validator && validator.invalid && validator.invalid['email']) {
            hasError = true;
        }

        if (hasError) {
            $btn.prop('disabled', true);
        } else {
            $btn.prop('disabled', false);
        }
    }

    // Bind to input changes
    $('#email').on('keyup change input focusout blur', function() {
        setTimeout(checkEmailStatus, 150);
    });

    // Hook into validator callbacks to handle remote validation results
    var validator = $("#register-form").data('validator');
    if (validator) {
        var oldHighlight = validator.settings.highlight;
        var oldUnhighlight = validator.settings.unhighlight;
        var oldSuccess = validator.settings.success;

        validator.settings.highlight = function(element, errorClass, validClass) {
            if (oldHighlight) {
                oldHighlight.apply(this, arguments);
            } else {
                $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
                $(element).addClass(errorClass || 'error');
            }
            if ($(element).attr('id') === 'email') {
                $('#send-email-otp').prop('disabled', true);
            }
        };

        validator.settings.unhighlight = function(element, errorClass, validClass) {
            if (oldUnhighlight) {
                oldUnhighlight.apply(this, arguments);
            } else {
                $(element).closest('.form-group').removeClass('has-error');
                $(element).removeClass(errorClass || 'error');
            }
            if ($(element).attr('id') === 'email') {
                setTimeout(checkEmailStatus, 50);
            }
        };

        validator.settings.success = function(label, element) {
            if (oldSuccess) {
                oldSuccess.apply(this, arguments);
            }
            var targetElement = element || label;
            var isEmail = false;
            if (targetElement) {
                if ($(targetElement).attr('id') === 'email' || 
                    $(targetElement).attr('name') === 'email' || 
                    $(targetElement).attr('for') === 'email' || 
                    $(targetElement).attr('id') === 'email-error') {
                    isEmail = true;
                }
            }
            if (isEmail) {
                setTimeout(checkEmailStatus, 50);
            }
        };
    }

    // Run initial check
    checkEmailStatus();

    // Send OTP button click handler
    $('#send-email-otp').on('click', function(e) {
        e.preventDefault();
        
        var emailInput = $('#email');
        var email = emailInput.val().trim();
        var errorSpan = $('#send-otp-error');
        var successSpan = $('#send-otp-success');
        
        errorSpan.text('').hide();
        successSpan.text('').hide();
        
        if (!email) {
            errorSpan.text('Please enter your email address first.').show();
            return;
        }
        
        // Simple regex check
        var emailReg = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if (!emailReg.test(email)) {
            errorSpan.text('Please enter a valid email address.').show();
            return;
        }
        
        // Validate email field via JsValidator if available
        if ($("#register-form").data('validator')) {
            if (!$("#register-form").validate().element("#email")) {
                return;
            }
        }
        
        var $btn = $(this);
        $btn.prop('disabled', true).text('Sending...');
        isOtpCooldown = true;
        
        $.ajax({
            url: "{{ route('send.otp', ['type' => 'email']) }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                email: email,
                purpose: 'registration'
            },
            success: function(response) {
                successSpan.text(response.message || 'OTP sent successfully!').show();
                
                Swal.fire({
                    icon: 'success',
                    title: 'OTP Sent!',
                    html: 'A 4-digit One Time Password (OTP) has been sent to <b>' + email + '</b>. Please check your inbox (including your spam/junk folder) and enter the code in the <b>Enter OTP</b> field.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
                
                // 60 seconds cooldown
                var cooldown = 60;
                var interval = setInterval(function() {
                    cooldown--;
                    if (cooldown <= 0) {
                        clearInterval(interval);
                        isOtpCooldown = false;
                        $btn.text('Verify OTP');
                        checkEmailStatus();
                    } else {
                        $btn.text('Resend in ' + cooldown + 's');
                    }
                }, 1000);
            },
            error: function(xhr) {
                isOtpCooldown = false;
                $btn.text('Verify OTP');
                var errorMsg = 'Failed to send OTP. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                errorSpan.text(errorMsg).show();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMsg,
                        confirmButtonColor: '#3085d6'
                    });
                }
                checkEmailStatus();
            }
        });
    });

});
</script>
<style>
    .select2-container,
    .select2-container--open,
    .select2-dropdown {
        z-index: 1020 !important;
    }
    .modal .select2-container,
    .modal .select2-container--open,
    .modal .select2-dropdown {
        z-index: 1060 !important;
    }

    .sm-select + .select2-container .select2-selection {
        min-height: 32px;
        font-size: 14px;
    }

    .sm-select + .select2-container .select2-selection__rendered {
        line-height: 22px;
    }
    .sm-select + .select2-container .select2-search--inline .select2-search__field {
        margin-top: 0px !important;
    }
    #send-email-otp {
        font-size: 11px;
    }
    .otp-message {
        display: none;
    }
</style>

@endsection
