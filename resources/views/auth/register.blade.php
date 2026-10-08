@extends('layouts.frontend')
@section('title', 'Login and New Register - Cancard Inc')
@section('description', 'New Customer Registration for Cancard Inc')

@push('styles')
    @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <style>
        /* Premium SaaS Extensions on top of Bootstrap 4 */
        .saas-card-enhanced {
            border: 1px solid #cbd5e1 !important;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.08), 0 4px 12px -2px rgba(0, 0, 0, 0.03) !important;
            border-radius: 14px !important;
        }

        .saas-hero-gradient {
            background: linear-gradient(145deg, #0b1329 0%, #1e293b 50%, #003366 100%) !important;
        }

        .hero-title {
            font-size: 1.65rem;
            line-height: 1.3;
        }

        .hero-desc {
            line-height: 1.5;
        }

        .sidebar-icon-badge {
            width: 38px;
            height: 38px;
        }

        .sidebar-item-title {
            font-size: 14px;
        }

        .sidebar-item-desc {
            font-size: 14px;
        }

        .form-header-title {
            font-size: 1.25rem;
        }

        .visually-hidden-dummy {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        .country-code-text {
            font-size: 12px !important;
        }

        .form-control-sm,
        .custom-select-sm {
            border-color: #cbd5e1 !important;
            color: #000000 !important;
            font-weight: 500 !important;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        }

        .form-control-sm:focus,
        .custom-select-sm:focus {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18) !important;
            outline: none !important;
        }

        /* Custom Input Group Corner Alignment */
        .input-group-sm>.form-control:not(:last-child) {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .input-group-sm>.input-group-append>.btn,
        .input-group-sm>.input-group-append>.input-group-text {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }

        .input-group-sm>.input-group-prepend>.input-group-text {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .input-group-sm>.input-group-prepend+.form-control {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
        }

        /* Section Title Soft Icon Badge */
        .section-header-icon {
            width: 25px;
            height: 25px;
            border-radius: 6px;
            background: #e0f2fe;
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            margin-right: 8px;
            flex-shrink: 0;
        }

        /* Glossy SaaS Gradient Button */
        .btn-primary-saas {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3) !important;
            transition: all 0.2s ease-in-out !important;
        }

        .btn-primary-saas:hover {
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 6px 18px rgba(2, 132, 199, 0.4) !important;
        }

        /* Interactive Password Eye Styling */
        .password-eye .input-group-text {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
            transition: all 0.15s ease-in-out !important;
        }

        .password-eye:hover .input-group-text {
            color: #0284c7 !important;
            background-color: #e0f2fe !important;
            border-color: #0284c7 !important;
        }

        /* Custom Checkbox Alignment & Styling */
        .custom-control-label {
            font-size: 13px;
            color: #000000;
            cursor: pointer;
            line-height: 1.4;
        }

        .custom-control-label::before,
        .custom-control-label::after {
            top: 50% !important;
            transform: translateY(-50%) !important;
        }

        .custom-control-input:checked~.custom-control-label::before {
            background-color: #0284c7 !important;
            border-color: #0284c7 !important;
        }

        /* Select2 Compact Multi-Select */
        .select2-container {
            width: 100% !important;
            z-index: 1020 !important;
        }

        .modal .select2-container {
            z-index: 1060 !important;
        }

        .select2-container--default .select2-selection--multiple {
            min-height: 31px !important;
            font-size: 12px !important;
            border-radius: 0.2rem !important;
            border: 1px solid #cbd5e1 !important;
            padding: 1px 4px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #e0f2fe !important;
            border: 1px solid #bae6fd !important;
            color: #0369a1 !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            border-radius: 3px !important;
            padding: 1px 6px !important;
            margin: 2px 3px 2px 0 !important;
            line-height: 1.3 !important;
        }

        .select2-container--default .select2-search--inline .select2-search__field {
            margin-top: 2px !important;
            font-size: 12px !important;
            height: 22px !important;
            line-height: 22px !important;
        }

        .otp-message {
            display: none;
        }

        .password-eye {
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <div class="ps-home__content maininnerpage container px-2 px-md-3">
        <div class="card saas-card-enhanced overflow-hidden my-3">
            <div class="row no-gutters align-items-stretch">

                <!-- Left Side SaaS Sidebar -->
                <div
                    class="col-lg-4 col-md-5 bg-dark text-white p-4 p-lg-5 d-none d-md-flex flex-column justify-content-between saas-hero-gradient">
                    <div>
                        <h2 class="font-weight-bold text-white mb-2 hero-title">
                            Create Your Account
                        </h2>
                        <p class="text-white-50 mb-4 small hero-desc">
                            Join thousands of organizations accessing member pricing, fast quoting, and streamlined customer
                            support.
                        </p>

                        <div class="d-flex flex-column">
                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="bg-primary rounded p-2 text-white mr-3 d-flex align-items-center justify-content-center sidebar-icon-badge">
                                    <i class="icon-tags"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-0 font-weight-bold sidebar-item-title">Member-Only Pricing</h6>
                                    <p class="text-white-50 mb-0 small sidebar-item-desc">Instant access to discounted
                                        catalog rates</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="bg-primary rounded p-2 text-white mr-3 d-flex align-items-center justify-content-center sidebar-icon-badge">
                                    <i class="icon-bolt"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-0 font-weight-bold sidebar-item-title">Fast Quotes & Checkout
                                    </h6>
                                    <p class="text-white-50 mb-0 small sidebar-item-desc">Saved profiles for rapid
                                        reordering</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="bg-primary rounded p-2 text-white mr-3 d-flex align-items-center justify-content-center sidebar-icon-badge">
                                    <i class="icon-history"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-0 font-weight-bold sidebar-item-title">Real-Time Tracking</h6>
                                    <p class="text-white-50 mb-0 small sidebar-item-desc">Monitor orders & shipment status
                                        live</p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-3">
                                <div
                                    class="bg-primary rounded p-2 text-white mr-3 d-flex align-items-center justify-content-center sidebar-icon-badge">
                                    <i class="icon-file-invoice"></i>
                                </div>
                                <div>
                                    <h6 class="text-white mb-0 font-weight-bold sidebar-item-title">Centralized Invoices
                                    </h6>
                                    <p class="text-white-50 mb-0 small sidebar-item-desc">Download receipts & statements
                                        anytime</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side Registration Form -->
                <div class="col-lg-8 col-md-7 bg-white p-3 p-lg-4">

                    <!-- Form Header -->
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <div>
                            <h4 class="font-weight-bold mb-0 text-dark form-header-title">Account Registration</h4>
                            <p class="text-dark mb-0 small">Fill in your details below to create your account.</p>
                        </div>
                        <div class="text-right small">
                            <span class="text-dark">Already registered?</span>
                            <a href="{{ route('login') }}" class="font-weight-bold text-primary ml-1">Sign In</a>
                        </div>
                    </div>

                    <x-jet-validation-errors class="mb-3 alert alert-danger p-2 small" />

                    <form method="POST" action="{{ route('customregister') }}" id="register-form" autocomplete="off">
                        @csrf
                        <!-- Dummy inputs to prevent Chrome autofill -->
                        <input class="visually-hidden-dummy" type="text" name="fakeusernameremembered"
                            autocomplete="username" tabindex="-1" />
                        <input class="visually-hidden-dummy" type="password" name="fakepasswordremembered"
                            autocomplete="current-password" tabindex="-1" />

                        <!-- Section 1: Credentials & Basic Profile -->
                        <div class="mb-4">
                            <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center">
                                <span class="section-header-icon"><i class="icon-bx-user"></i></span> 1. Credentials &
                                Personal
                                Details
                            </h6>
                            <div class="form-row">
                                <div class="col-md-4 mb-2">
                                    <label for="bill_firstname" class="font-weight-bold text-dark mb-1 small">First
                                        Name*</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="bill_firstname" id="bill_firstname" value="{{ old('bill_firstname') }}"
                                        placeholder="John" autocomplete="given-name">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="bill_lastname" class="font-weight-bold text-dark mb-1 small">Last
                                        Name*</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="bill_lastname" id="bill_lastname" value="{{ old('bill_lastname') }}"
                                        placeholder="Doe" autocomplete="family-name">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label for="account_type" class="font-weight-bold text-dark mb-1 small">Account
                                        Type*</label>
                                    <select name="account_type" id="account_type"
                                        class="custom-select custom-select-sm text-dark">
                                        <option value="0" {{ old('account_type') == '0' ? 'selected' : '' }}>Individual
                                        </option>
                                        <option value="2" {{ old('account_type') == '2' ? 'selected' : '' }}>Corporate
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="username" class="font-weight-bold text-dark mb-1 small">Username*</label>
                                    <input type="text" class="form-control form-control-sm text-dark" name="username"
                                        id="username" value="{{ old('username') }}" autocomplete="off"
                                        placeholder="johndoe">
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="password" class="font-weight-bold text-dark mb-1 small">Password*</label>
                                    <div class="input-group input-group-sm">
                                        <input type="password" class="form-control form-control-sm text-dark"
                                            name="password" id="password" placeholder="••••••••"
                                            autocomplete="new-password">
                                        <div class="input-group-append password-eye">
                                            <span class="input-group-text"><i class="icon-eye-slash"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="password_confirmation"
                                        class="font-weight-bold text-dark mb-1 small">Confirm Password*</label>
                                    <div class="input-group input-group-sm">
                                        <input type="password" class="form-control form-control-sm text-dark"
                                            name="password_confirmation" id="password_confirmation"
                                            placeholder="••••••••" autocomplete="new-password">
                                        <div class="input-group-append password-eye">
                                            <span class="input-group-text"><i class="icon-eye-slash"></i></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Email & OTP Block -->
                                <div class="col-md-6 mb-2">
                                    <label for="email" class="font-weight-bold text-dark mb-1 small">Email
                                        Address*</label>
                                    <div class="input-group input-group-sm">
                                        <input type="email" class="form-control form-control-sm text-dark"
                                            name="email" id="email" value="{{ old('email') }}"
                                            placeholder="name@company.com" autocomplete="off"
                                            @if(!old('email')) readonly onfocus="this.removeAttribute('readonly');" onpointerdown="this.removeAttribute('readonly');" @endif>
                                        <div class="input-group-append">
                                            <button class="btn btn-primary-saas btn-sm font-weight-bold text-nowrap px-3"
                                                type="button" id="send-email-otp">Get OTP</button>
                                        </div>
                                    </div>
                                    <span id="send-otp-error" class="text-danger small mt-1 otp-message"></span>
                                    <span id="send-otp-success" class="text-success small mt-1 otp-message"></span>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label for="email_otp" class="font-weight-bold text-dark mb-1 small">Enter
                                        Verification OTP*</label>
                                    <input type="text" class="form-control form-control-sm text-dark" name="email_otp"
                                        id="email_otp" placeholder="4-digit verification code"
                                        value="{{ old('email_otp') }}" autocomplete="one-time-code" maxlength="4">
                                    @error('email_otp')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Industry Type Multi-Select -->
                                <div class="col-md-6 mb-1">
                                    <label for="industry_type" class="font-weight-bold text-dark mb-1 small">Industry Type
                                        / Applications</label>
                                    <select name="industry_type[]" id="industry_type" multiple
                                        class="form-control form-control-sm custom-select custom-select-sm select2 sm-select">
                                        @foreach ($applications as $item)
                                            <option value="{{ $item->id }}"
                                                {{ is_array(old('industry_type')) && in_array($item->id, old('industry_type')) ? 'selected' : '' }}>
                                                {{ $item->applicationname }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Company Information -->
                        <div class="mb-4">
                            <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center">
                                <span class="section-header-icon"><i class="icon-bx-box"></i></span> 2. Company Profile
                            </h6>
                            <div class="form-row">
                                <div class="col-md-6 mb-2">
                                    <label for="company" class="font-weight-bold text-dark mb-1 small">Company
                                        Name*</label>
                                    <input type="text" class="form-control form-control-sm text-dark" name="company"
                                        id="company" value="{{ old('company') }}" placeholder="Acme Corporation"
                                        autocomplete="organization">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="posttitle" class="font-weight-bold text-dark mb-1 small">Your Role /
                                        Title*</label>
                                    <input type="text" class="form-control form-control-sm text-dark" name="posttitle"
                                        id="posttitle" value="{{ old('posttitle') }}" placeholder="Purchasing Manager"
                                        autocomplete="organization-title">
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Billing Address -->
                        <div class="mb-4">
                            <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center">
                                <span class="section-header-icon"><i class="icon-bx-map"></i></span> 3. Billing
                                Address (Bill To)
                            </h6>
                            <div class="form-row">
                                <div class="col-md-6 mb-2">
                                    <label for="bill_address1" class="font-weight-bold text-dark mb-1 small">Address Line
                                        1*</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="bill_address1" id="bill_address1" value="{{ old('bill_address1') }}"
                                        placeholder="123 Business Way" autocomplete="address-line1">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="bill_address2" class="font-weight-bold text-dark mb-1 small">Address Line
                                        2</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="bill_address2" id="bill_address2" value="{{ old('bill_address2') }}"
                                        placeholder="Suite or Floor (optional)" autocomplete="address-line2">
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="bill_country"
                                        class="font-weight-bold text-dark mb-1 small">Country*</label>
                                    <select class="custom-select custom-select-sm text-dark" id="bill_country"
                                        name="bill_country" autocomplete="country-name">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-code="{{ $country->phonecode }}"
                                                {{ old('bill_country') == $country->id ? 'selected' : '' }}>
                                                {{ $country->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="bill_state"
                                        class="font-weight-bold text-dark mb-1 small">Province/State*</label>
                                    <select class="custom-select custom-select-sm text-dark" id="bill_state"
                                        name="bill_state" autocomplete="address-level1">
                                        <option value="">Select Province/State</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="bill_city" class="font-weight-bold text-dark mb-1 small">City*</label>
                                    <input type="text" class="form-control form-control-sm text-dark" name="bill_city"
                                        id="bill_city" value="{{ old('bill_city') }}" placeholder="City"
                                        autocomplete="address-level2">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label for="bill_zipcode" class="font-weight-bold text-dark mb-1 small">Postal
                                        Code*</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        id="bill_zipcode" name="bill_zipcode" value="{{ old('bill_zipcode') }}"
                                        placeholder="Postal Code" autocomplete="postal-code">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label for="phoneno" class="font-weight-bold text-dark mb-1 small">Phone
                                        Number*</label>
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend">
                                            <span
                                                class="input-group-text font-weight-bold text-dark bg-light px-2 country-code-text"
                                                id="countrycode">(+1)</span>
                                        </div>
                                        <input type="tel" class="form-control form-control-sm text-dark"
                                            name="phoneno" id="phoneno" value="{{ old('phoneno') }}"
                                            placeholder="Phone" autocomplete="tel">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Address Toggle & Collapsible Section -->
                        <div class="bg-light border rounded p-3 mb-4">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" id="same_as_billing"
                                    name="same_as_billing" value="1" checked>
                                <label class="custom-control-label font-weight-bold text-dark" for="same_as_billing">
                                    Shipping address is same as billing address
                                </label>
                            </div>
                        </div>

                        <div class="mb-4" id="shipping_address" style="display:none;">
                            <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center">
                                <span class="section-header-icon"><i class="icon-truck"></i></span> Shipping Address (Ship
                                To)
                            </h6>
                            <div class="form-row">
                                <div class="col-md-6 mb-2">
                                    <label for="ship_address1" class="font-weight-bold text-dark mb-1 small">Address Line
                                        1*</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="ship_address1" id="ship_address1" value="{{ old('ship_address1') }}"
                                        autocomplete="address-line1">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label for="ship_address2" class="font-weight-bold text-dark mb-1 small">Address Line
                                        2</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="ship_address2" id="ship_address2" value="{{ old('ship_address2') }}"
                                        autocomplete="address-line2">
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="ship_country"
                                        class="font-weight-bold text-dark mb-1 small">Country*</label>
                                    <select class="custom-select custom-select-sm text-dark" id="ship_country"
                                        name="ship_country" autocomplete="country-name">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}" data-code="{{ $country->phonecode }}"
                                                {{ old('ship_country') == $country->id ? 'selected' : '' }}>
                                                {{ $country->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="ship_state"
                                        class="font-weight-bold text-dark mb-1 small">Province/State*</label>
                                    <select class="custom-select custom-select-sm text-dark" id="ship_state"
                                        name="ship_state" autocomplete="address-level1">
                                        <option value="">Select Province/State</option>
                                    </select>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <label for="ship_city" class="font-weight-bold text-dark mb-1 small">City*</label>
                                    <input type="text" class="form-control form-control-sm text-dark" name="ship_city"
                                        id="ship_city" value="{{ old('ship_city') }}" autocomplete="address-level2">
                                </div>

                                <div class="col-md-6 mb-2">
                                    <label for="ship_zipcode" class="font-weight-bold text-dark mb-1 small">Postal
                                        Code*</label>
                                    <input type="text" class="form-control form-control-sm text-dark"
                                        name="ship_zipcode" id="ship_zipcode" value="{{ old('ship_zipcode') }}"
                                        autocomplete="postal-code">
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Agreements & Consents -->
                        <div class="mb-4">
                            <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-3 d-flex align-items-center">
                                <span class="section-header-icon"><i class="icon-bx-check-shield"></i></span> 4. Terms &
                                Acceptance
                            </h6>
                            <div class="mb-2">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input class="custom-control-input" type="checkbox" name="terms_check"
                                        id="terms_check" value="1">
                                    <label class="custom-control-label text-dark" for="terms_check">
                                        I agree to the <a href="{{ route('termsandconditions') }}" target="_blank"
                                            class="text-primary font-weight-bold text-decoration-underline">Terms and
                                            Conditions</a> and <a href="{{ route('privacypolicy') }}" target="_blank"
                                            class="text-primary font-weight-bold text-decoration-underline">Privacy
                                            Policy</a> *
                                    </label>
                                </div>

                                <div class="custom-control custom-checkbox mb-1">
                                    <input class="custom-control-input" type="checkbox" name="marketing_check"
                                        id="marketing_check" value="1">
                                    <label class="custom-control-label text-dark" for="marketing_check">
                                        I wish to receive marketing, product updates, and promotional emails from Cancard
                                        Inc.
                                    </label>
                                </div>
                            </div>

                            <!-- reCAPTCHA -->
                            @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
                                <div class="pt-2 mt-2 border-top">
                                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}">
                                    </div>
                                    @error('g-recaptcha-response')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endif
                        </div>

                        <!-- Submit Action Bar -->
                        <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top">
                            <div class="small">
                                <span class="text-dark mr-1">Already registered?</span>
                                <a href="{{ route('login') }}" class="font-weight-bold text-primary">Sign In</a>
                            </div>
                            <button type="submit" class="btn btn-primary-saas font-weight-bold px-4 py-2">
                                Create Account <i class="icon-arrow-right ml-1"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
    {!! JsValidator::formRequest('App\Http\Requests\Backend\RegisterRequest', '#register-form') !!}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <script src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>
    <link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />

    <script>
        $(function() {
            // Prevent browser from autofilling saved email or username on initial load
            @if (!old('email'))
                const $emailEl = $('#email');
                const clearEmailAutofill = function() {
                    if ($emailEl.length && !$emailEl.is(':focus')) {
                        $emailEl.val('');
                    }
                    $emailEl.removeAttr('readonly');
                };
                setTimeout(clearEmailAutofill, 50);
                setTimeout(clearEmailAutofill, 250);
                setTimeout(clearEmailAutofill, 600);
            @endif

            @if (!old('username'))
                const $usernameEl = $('#username');
                const clearUsernameAutofill = function() {
                    if ($usernameEl.length && !$usernameEl.is(':focus')) {
                        $usernameEl.val('');
                    }
                };
                setTimeout(clearUsernameAutofill, 50);
                setTimeout(clearUsernameAutofill, 250);
                setTimeout(clearUsernameAutofill, 600);
            @endif

            const phoneMasks = {
                91: "99999-99999", // India
                971: "5-000-0000", // UAE
                1: "(000) 000-0000", // Canada / USA
                52: "(000) 000-0000" // Mexico
            };

            const $billCountry = $('#bill_country');
            const $phoneInput = $('#phoneno');
            const $countryCodeSpan = $('#countrycode');

            function updatePhoneMask($countryEl) {
                const phoneCode = $countryEl.find('option:selected').data('code');
                if (phoneCode) {
                    $phoneInput.mask(phoneMasks[phoneCode] || "99999 99999");
                    $countryCodeSpan.text(`(+${phoneCode})`);
                }
            }

            $billCountry.on('change', function() {
                updatePhoneMask($(this));
            });

            const $shipCountry = $('#ship_country');
            const $shipPhoneInput = $('#ship_phoneno');
            if ($shipCountry.length && $shipPhoneInput.length) {
                $shipCountry.on('change', function() {
                    const phoneCode = $(this).find('option:selected').data('code');
                    if (phoneCode) {
                        $shipPhoneInput.mask(phoneMasks[phoneCode] || "99999 99999");
                    }
                });
            }

            // Toggle Shipping Address Section
            $('#same_as_billing').on('change', function() {
                $('#shipping_address').slideToggle(!$(this).is(':checked'));
            });

            // Password Visibility Toggle
            $(document).on('click', '.password-eye', function() {
                const $input = $(this).closest('.input-group').find('input');
                const $icon = $(this).find('i');
                const isPassword = $input.attr('type') === 'password';

                $input.attr('type', isPassword ? 'text' : 'password');
                $icon.toggleClass('icon-eye-slash', !isPassword).toggleClass('icon-eye', isPassword);
            });

            // AJAX State Loading Function
            function loadStates(countryId, targetStateSelect, selectedStateId = null) {
                if (!countryId) {
                    targetStateSelect.html('<option value="">Select Province/State</option>');
                    return;
                }
                targetStateSelect.html('<option value="">Loading...</option>');

                $.ajax({
                    url: "/api/provinces",
                    type: "GET",
                    data: {
                        country_id: countryId
                    },
                    dataType: 'json',
                    success: function(result) {
                        let optionsHtml = '<option value="">Select Province/State</option>';
                        $.each(result, function(idx, item) {
                            const isSelected = String(selectedStateId) === String(item.id) ?
                                'selected' : '';
                            optionsHtml +=
                                `<option value="${item.id}" ${isSelected}>${item.title}</option>`;
                        });
                        targetStateSelect.html(optionsHtml);
                    },
                    error: function() {
                        targetStateSelect.html('<option value="">Select Province/State</option>');
                    }
                });
            }

            // Initial state trigger
            const oldBillCountry = "{{ old('bill_country') }}";
            const oldBillState = "{{ old('bill_state') }}";
            if (oldBillCountry) {
                loadStates(oldBillCountry, $('#bill_state'), oldBillState);
            }
            $billCountry.on('change', function() {
                loadStates($(this).val(), $('#bill_state'));
            });

            const oldShipCountry = "{{ old('ship_country') }}";
            const oldShipState = "{{ old('ship_state') }}";
            if (oldShipCountry) {
                loadStates(oldShipCountry, $('#ship_state'), oldShipState);
            }
            $shipCountry.on('change', function() {
                loadStates($(this).val(), $('#ship_state'));
            });

            // Select2 Multi-Select Initialization
            if ($.fn.select2) {
                $('#industry_type').select2({
                    placeholder: "Select industry types or applications",
                    allowClear: true,
                    width: '100%'
                });
            }

            // Email OTP Handler
            let otpTimerInterval = null;
            $('#send-email-otp').on('click', function() {
                const $emailInput = $('#email');
                const email = $.trim($emailInput.val());
                const $btn = $(this);
                const $err = $('#send-otp-error');
                const $succ = $('#send-otp-success');

                $err.hide().text('');
                $succ.hide().text('');

                if (!email) {
                    $err.text('Please enter your email address first.').show();
                    $emailInput.focus();
                    return;
                }

                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    $err.text('Please enter a valid email address.').show();
                    $emailInput.focus();
                    return;
                }

                if (otpTimerInterval) {
                    clearInterval(otpTimerInterval);
                    otpTimerInterval = null;
                }

                $btn.prop('disabled', true).text('Sending...');

                $.ajax({
                    url: "{{ route('send.otp') }}",
                    type: "POST",
                    data: {
                        email: email,
                        otp_type: 'email',
                        purpose: 'registration',
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'OTP Sent!',
                                html: 'A 4-digit One Time Password (OTP) has been sent to <b>' +
                                    email +
                                    '</b>. Please check your inbox (including your spam/junk folder) and enter the code in the <b>Enter OTP</b> field.',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'OK'
                            });
                        }

                        $succ.text('OTP sent successfully. Please check your inbox.').show();

                        // 60 seconds cooldown before allowing Resend OTP
                        let cooldown = 60;
                        $btn.prop('disabled', true).text('Resend in ' + cooldown + 's');
                        otpTimerInterval = setInterval(function() {
                            cooldown--;
                            if (cooldown <= 0) {
                                clearInterval(otpTimerInterval);
                                otpTimerInterval = null;
                                $btn.prop('disabled', false).text('Resend OTP');
                            } else {
                                $btn.prop('disabled', true).text('Resend in ' +
                                    cooldown + 's');
                            }
                        }, 1000);
                    },
                    error: function(xhr) {
                        let msg = 'Failed to send OTP. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }

                        $btn.prop('disabled', false).text('Resend OTP');
                        $err.text(msg).show();

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: msg,
                                confirmButtonColor: '#3085d6'
                            });
                        }
                    }
                });
            });

            // AJAX Registration Form Submission
            $('#register-form').on('submit', function(e) {
                e.preventDefault();
                const $form = $(this);

                if (typeof $form.valid === 'function' && !$form.valid()) {
                    return false;
                }

                const $submitBtn = $form.find('button[type="submit"]');
                const originalBtnHtml = $submitBtn.html();
                $submitBtn.prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin mr-1"></i> Creating Account...');

                $('.is-invalid').removeClass('is-invalid');

                $.ajax({
                    url: $form.attr('action') || "{{ route('customregister') }}",
                    type: "POST",
                    data: $form.serialize(),
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        $submitBtn.prop('disabled', true); // Keep disabled on success

                        let countdown = 60;
                        let timerInterval = null;

                        Swal.fire({
                            icon: 'success',
                            title: 'Registration Successful!',
                            html: '<p class="mb-2 font-weight-normal">' + (response
                                    .message || response.success ||
                                    'Your account is active and you can now log in.') +
                                '</p>' +
                                '<p class="text-muted small mb-0">Redirecting to login in <b id="swal-redirect-timer">60</b> seconds...</p>',
                            confirmButtonText: 'Go to Login Now',
                            confirmButtonColor: '#3085d6',
                            allowOutsideClick: false,
                            timer: 60000,
                            timerProgressBar: true,
                            didOpen: function() {
                                const b = Swal.getHtmlContainer().querySelector(
                                    '#swal-redirect-timer');
                                timerInterval = setInterval(function() {
                                    countdown--;
                                    if (b) {
                                        b.textContent = Math.max(0,
                                            countdown);
                                    }
                                }, 1000);
                            },
                            willClose: function() {
                                if (timerInterval) {
                                    clearInterval(timerInterval);
                                }
                            }
                        }).then(function(result) {
                            window.location.href = response.redirect ||
                                "{{ route('login') }}";
                        });
                    },
                    error: function(xhr) {
                        $submitBtn.prop('disabled', false).html(originalBtnHtml);

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(field, msgs) {
                                const $field = $('[name="' + field + '"]');
                                if ($field.length) {
                                    $field.addClass('is-invalid');
                                }
                                if (Array.isArray(msgs)) {
                                    msgs.forEach(function(m) {
                                        if (typeof toastr !== 'undefined') {
                                            toastr.error(m);
                                        }
                                    });
                                } else {
                                    if (typeof toastr !== 'undefined') {
                                        toastr.error(msgs);
                                    }
                                }
                            });
                        } else {
                            const errorMsg = (xhr.responseJSON && (xhr.responseJSON.message ||
                                    xhr.responseJSON.error)) ?
                                (xhr.responseJSON.message || xhr.responseJSON.error) :
                                'Registration failed. Please check your details and try again.';
                            if (typeof toastr !== 'undefined') {
                                toastr.error(errorMsg);
                            }
                        }
                    }
                });
            });
        });
    </script>
@endsection
