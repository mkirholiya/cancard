@extends('layouts.frontend')
@section('title', 'Registration - Cancard Inc')
@section('description', 'Create your Cancard account')

@push('styles')
    @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <link href="{{ asset('backend/assets/libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        /* Amazon Business Theme Styles */
        body {
            background-color: #fcfcfc !important;
        }

        .amazon-reg-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 10px 15px 40px;
        }

        /* Top Header & Stepper */
        .amazon-top-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px 0 20px;
        }

        .amazon-brand-logo {
            display: flex;
            align-items: center;
            text-decoration: none !important;
        }

        .amazon-brand-badge {
            font-size: 16px;
            font-weight: 700;
            color: #cc6600;
            margin-left: 8px;
            letter-spacing: -0.3px;
        }

        .amazon-stepper {
            display: flex;
            align-items: center;
        }

        .stepper-step {
            display: flex;
            align-items: center;
            font-size: 13px;
            font-weight: 600;
            color: #565959;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            transition: all 0.2s ease;
        }

        .stepper-circle {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 1.5px solid #888c8c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            margin-right: 7px;
            color: #565959;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .stepper-step.active {
            color: #0f1111;
            font-weight: 700;
        }

        .stepper-step.active .stepper-circle {
            background: #0f1111;
            border-color: #0f1111;
            color: #ffffff;
        }

        .stepper-step.completed {
            color: #007600;
        }

        .stepper-step.completed .stepper-circle {
            background: #007600;
            border-color: #007600;
            color: #ffffff;
        }

        .stepper-divider {
            width: 28px;
            height: 1px;
            background: #d5d9d9;
            margin: 0 12px;
        }

        @media (max-width: 650px) {
            .amazon-top-bar {
                flex-direction: row;
                justify-content: center;
                align-items: center;
                gap: 0;
            }

            .amazon-stepper {
                width: 100%;
                justify-content: center;
            }

            .stepper-step {
                font-size: 11px;
            }

            .stepper-divider {
                width: 14px;
                margin: 0 4px;
            }
        }

        /* Amazon Card Box */
        .amazon-card {
            background: #ffffff;
            border: 1px solid #d5d9d9;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
            padding: 30px 32px;
            margin: 0 auto 30px;
            transition: all 0.2s ease;
        }

        .amazon-card-narrow {
            max-width: 440px;
        }

        .amazon-card-wide {
            max-width: 760px;
        }

        .amazon-card-title {
            font-size: 25px;
            font-weight: 500;
            line-height: 1.25;
        }

        .amazon-card-subtitle {
            font-size: 14px;
            line-height: 1.45;
            color: #0f1111;
            margin-bottom: 18px;
        }

        /* Form Labels & Inputs */
        .amazon-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #0f1111;
        }

        .amazon-input,
        .amazon-select {
            border: 1px solid #888c8c !important;
            border-radius: 4px !important;
            height: 36px !important;
            padding: 6px 11px !important;
            font-size: 13px !important;
            color: #0f1111 !important;
            background-color: #ffffff !important;
            box-shadow: inset 0 1px 2px rgba(15, 17, 17, 0.15);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .amazon-input:focus,
        .amazon-select:focus {
            border-color: #e77600 !important;
            box-shadow: 0 0 3px 2px rgba(228, 121, 17, 0.5) !important;
            outline: none !important;
        }

        .amazon-input.is-invalid {
            border-color: #ba0933 !important;
            box-shadow: 0 0 3px 2px rgba(186, 9, 51, 0.3) !important;
        }

        .amazon-field-error {
            font-size: 12px;
            color: #ba0933;
            margin-top: 4px;
            display: none;
            font-weight: 500;
        }

        /* Primary Amazon Button (Golden Yellow) */
        .btn-amazon-primary {
            background: #ffd814 !important;
            border: 1px solid #fcd200 !important;
            border-radius: 8px !important;
            color: #0f1111 !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            height: 38px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 2px 5px 0 rgba(213, 217, 217, 0.5) !important;
            cursor: pointer !important;
            transition: all 0.15s ease-in-out !important;
            text-decoration: none !important;
            width: 100%;
        }

        .btn-amazon-primary:hover {
            background: #f7ca00 !important;
            border-color: #f2c200 !important;
            color: #0f1111 !important;
        }

        .btn-amazon-primary:active {
            background: #f0b800 !important;
            box-shadow: 0 0 0 3px rgba(0, 130, 150, 0.3) !important;
        }

        .btn-amazon-primary:disabled {
            background: #f7fafa !important;
            border-color: #d5d9d9 !important;
            color: #888c8c !important;
            cursor: not-allowed !important;
            box-shadow: none !important;
        }

        /* Secondary Amazon Button (White / Outline) */
        .btn-amazon-secondary {
            background: #ffffff !important;
            border: 1px solid #d5d9d9 !important;
            border-radius: 8px !important;
            color: #0f1111 !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            height: 38px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) !important;
            cursor: pointer !important;
            transition: all 0.15s ease-in-out !important;
            text-decoration: none !important;
        }

        .btn-amazon-secondary:hover {
            background: #f7fafa !important;
            border-color: #888c8c !important;
            color: #0f1111 !important;
        }

        /* Password Eye Toggle */
        .password-toggle-addon {
            background: #f8fafc !important;
            border: 1px solid #888c8c !important;
            border-left: none !important;
            border-top-right-radius: 4px !important;
            border-bottom-right-radius: 4px !important;
            cursor: pointer;
            color: #565959;
            padding: 0 10px;
            display: flex;
            align-items: center;
        }

        .password-toggle-addon:hover {
            color: #0f1111;
        }

        /* Security Code Input */
        .amazon-otp-input {
            height: 44px !important;
            font-size: 22px !important;
            font-weight: 700 !important;
            letter-spacing: 10px !important;
            text-align: center !important;
        }

        /* Legal Notice */
        .amazon-legal-notice {
            font-size: 12px;
            line-height: 1.5;
            color: #565959;
            margin-top: 14px;
        }

        .amazon-legal-notice a {
            color: #007185;
            text-decoration: underline;
        }

        .amazon-legal-notice a:hover {
            color: #c7511f;
        }

        /* Section divider in Step 3 */
        .step3-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f1111;
            padding-bottom: 6px;
            border-bottom: 1px solid #eaeded;
            margin: 22px 0 14px;
            display: flex;
            align-items: center;
        }

        .step3-section-title i {
            color: #cc6600;
            margin-right: 8px;
            font-size: 16px;
        }

        /* Select2 Amazon style overrides */
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #888c8c !important;
            border-radius: 4px !important;
            min-height: 36px !important;
            padding: 2px 6px !important;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #e77600 !important;
            box-shadow: 0 0 3px 2px rgba(228, 121, 17, 0.5) !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #f0f2f2 !important;
            border: 1px solid #d5d9d9 !important;
            color: #0f1111 !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            border-radius: 4px !important;
            padding: 2px 7px !important;
        }

        .visually-hidden-dummy {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
            opacity: 0;
        }

        /* ===== MOBILE RESPONSIVENESS ===== */
        @media (max-width: 575px) {
            .amazon-reg-wrapper {
                padding: 4px 6px 24px;
            }

            /* Card padding reduced */
            .amazon-card {
                padding: 18px 14px;
                border-radius: 6px;
            }

            /* Title font smaller */
            .amazon-card-title {
                font-size: 20px !important;
            }

            .amazon-card-subtitle {
                font-size: 13px;
                margin-bottom: 12px;
            }

            /* Step 3 header: stack vertically */
            .step3-header-row {
                flex-direction: column !important;
                gap: 10px;
                align-items: stretch !important;
            }

            .step3-header-row .btn-amazon-secondary {
                width: 100% !important;
                height: 36px !important;
            }

            /* Section titles */
            .step3-section-title {
                font-size: 13px;
                margin: 16px 0 10px;
            }

            /* Bottom action buttons: stack & full-width */
            #btn-step3-submit {
                width: 100% !important;
                min-width: unset !important;
            }

            #btn-skip-bottom {
                width: 100% !important;
            }

            /* Form spacing */
            .form-group.mb-3 { margin-bottom: 0.65rem !important; }
            .form-group.mb-2 { margin-bottom: 0.5rem !important; }
        }

        @media (max-width: 480px) {
            /* Stepper: smaller circles and text to prevent wrapping */
            .stepper-step {
                font-size: 9px !important;
                letter-spacing: 0.1px !important;
            }

            .stepper-circle {
                width: 20px !important;
                height: 20px !important;
                font-size: 10px !important;
                margin-right: 4px !important;
                flex-shrink: 0;
            }

            .stepper-divider {
                width: 10px !important;
                margin: 0 4px !important;
            }
        }

        @media (max-width: 400px) {
            /* Very small phones: keep all 3 steps in one row, let label text wrap */
            .amazon-stepper {
                align-items: center;
            }

            .stepper-step {
                align-items: center !important;
                flex-direction: row;
            }

            .stepper-step span:last-child {
                white-space: normal;
                word-break: break-word;
                max-width: 52px;
                line-height: 1.2;
                text-align: left;
            }

            #stepper-tab-3 span:last-child {
                max-width: 36px; /* "FINISH" is short, no wrapping needed */
            }
        }
    </style>
@endpush

@section('content')
    <div class="container px-2 px-md-3">
        <div class="amazon-reg-wrapper">

            <!-- Top Header & Amazon Style Stepper -->
            <div class="amazon-top-bar justify-content-center">

                <div class="amazon-stepper">
                    <div class="stepper-step active" id="stepper-tab-1">
                        <span class="stepper-circle">1</span>
                        <span>ACCOUNT CREATION</span>
                    </div>
                    <div class="stepper-divider"></div>
                    <div class="stepper-step" id="stepper-tab-2">
                        <span class="stepper-circle">2</span>
                        <span>BUSINESS DETAILS</span>
                    </div>
                    <div class="stepper-divider"></div>
                    <div class="stepper-step" id="stepper-tab-3">
                        <span class="stepper-circle">3</span>
                        <span>FINISH</span>
                    </div>
                </div>
            </div>

            <!-- Master Form Wrapper -->
            <form method="POST" action="{{ route('customregister') }}" id="register-master-form" autocomplete="off">
                @csrf
                <!-- Anti autofill hidden inputs -->
                <input class="visually-hidden-dummy" type="text" name="fakeusernameremembered" autocomplete="username"
                    tabindex="-1" />
                <input class="visually-hidden-dummy" type="password" name="fakepasswordremembered"
                    autocomplete="current-password" tabindex="-1" />

                <!-- Hidden Inputs to support backend controllers -->
                <input type="hidden" name="skip_step_3" id="skip_step_3" value="0">
                <input type="hidden" name="bill_firstname" id="bill_firstname" value="{{ old('bill_firstname') }}">
                <input type="hidden" name="bill_lastname" id="bill_lastname" value="{{ old('bill_lastname') }}">

                <!-- ============================================================= -->
                <!-- STEP 1: ACCOUNT CREATION                                      -->
                <!-- ============================================================= -->
                <div id="step-pane-1" class="amazon-card amazon-card-narrow">
                    <h1 class="amazon-card-title mb-0">Account Creation</h1>

                    <!-- Full Name -->
                    <div class="form-group mb-2">
                        <label for="fullname" class="amazon-label">Your Name*</label>
                        <input type="text" class="form-control amazon-input" id="fullname" name="fullname"
                            placeholder="First and last name" value="{{ old('name', old('fullname')) }}" autocomplete="name"
                            autofocus>
                        <div class="amazon-field-error" id="err-fullname">Please enter your first and last name.</div>
                    </div>

                    <!-- Email -->
                    <div class="form-group mb-2">
                        <label for="email" class="amazon-label">Email Address*</label>
                        <input type="email" class="form-control amazon-input" id="email" name="email"
                            placeholder="example@gmail.com" value="{{ old('email') }}" autocomplete="email">
                        <div class="amazon-field-error" id="err-email">Please enter a valid email address.</div>
                    </div>

                    <!-- Company Name -->
                    <div class="form-group mb-2">
                        <label for="company" class="amazon-label">Company Name*</label>
                        <input type="text" class="form-control amazon-input" id="company" name="company"
                            placeholder="Company Name" value="{{ old('company') }}" autocomplete="organization">
                        <div class="amazon-field-error" id="err-company">Company Name is required.</div>
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group mb-2">
                        <label for="phoneno" class="amazon-label">Phone Number</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text font-weight-bold text-dark bg-light px-2"
                                    id="countrycode" style="font-size: 12px; border-color: #888c8c;">(+1)</span>
                            </div>
                            <input type="tel" class="form-control amazon-input" id="phoneno" name="phoneno"
                                placeholder="Phone number" value="{{ old('phoneno') }}" autocomplete="tel">
                        </div>
                        <div class="amazon-field-error" id="err-phoneno">Please enter a valid phone number.</div>
                    </div>

                    <!-- Industry Type / Applications -->
                    <div class="form-group mb-2">
                        <label for="industry_type" class="amazon-label">Industry Type / Applications</label>
                        <select name="industry_type[]" id="industry_type" multiple class="form-control select2">
                            @foreach ($applications as $item)
                                <option value="{{ $item->id }}"
                                    {{ is_array(old('industry_type')) && in_array($item->id, old('industry_type')) ? 'selected' : '' }}>
                                    {{ $item->applicationname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="form-group mb-2">
                        <label for="password" class="amazon-label">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control amazon-input" id="password" name="password"
                                placeholder="At least 10 characters" autocomplete="new-password">
                            <div class="input-group-append password-toggle-addon" data-target="#password">
                                <i class="icon-eye-slash"></i>
                            </div>
                        </div>
                        <div class="text-muted small mt-1" style="font-size: 11px; line-height: 1.3;">
                            <i class="icon-info-circle text-primary"></i> At least 10 characters
                            (uppercase, number & symbol).
                        </div>
                        <div class="amazon-field-error" id="err-password">Password must be at least 10 characters with
                            uppercase, number and symbol.</div>
                    </div>

                    <!-- Re-enter Password -->
                    <div class="form-group mb-2">
                        <label for="password_confirmation" class="amazon-label">Re-enter password</label>
                        <div class="input-group">
                            <input type="password" class="form-control amazon-input" id="password_confirmation"
                                name="password_confirmation" placeholder="Re-enter password" autocomplete="new-password">
                            <div class="input-group-append password-toggle-addon" data-target="#password_confirmation">
                                <i class="icon-eye-slash"></i>
                            </div>
                        </div>
                        <div class="amazon-field-error" id="err-password-confirmation">Passwords must match.</div>
                    </div>

                    <!-- Next Step Button -->
                    <div class="mt-3">
                        <button type="button" class="btn btn-amazon-primary" id="btn-step1-next">
                            Next step
                        </button>
                    </div>

                    <!-- Legal Terms Notice -->
                    <div class="amazon-legal-notice">
                        By continuing, you agree to Cancard's 
                        <a href="{{ route('termsandconditions') }}" target="_blank" class="text-primary font-weight-bold text-decoration-underline">Terms and Conditions</a> and 
                        <a href="{{ route('privacypolicy') }}" target="_blank" class="text-primary font-weight-bold text-decoration-underline">Privacy Policy</a>.
                    </div>

                    <!-- Already Registered Sign In -->
                    <div class="mt-3 pt-3 border-top text-center small">
                        <span class="text-muted">Already registered?</span>
                        <a href="{{ route('login') }}" class="font-weight-bold text-primary ml-1">Sign In &raquo;</a>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- STEP 2: VERIFY EMAIL ADDRESS                                  -->
                <!-- ============================================================= -->
                <div id="step-pane-2" class="amazon-card amazon-card-narrow" style="display: none;">
                    <h1 class="amazon-card-title mb-2">Verify Email Address</h1>

                    <p class="amazon-card-subtitle">
                        To verify your email, we've sent a One Time Password (OTP) to
                        <b id="step2-email-display">user@example.com</b>
                        <a href="javascript:void(0)" id="btn-change-email"
                            style="color: #007185; margin-left: 4px; text-decoration: none;">(Change)</a>
                    </p>

                    <!-- Security Code Input -->
                    <div class="form-group mb-3">
                        <label for="email_otp" class="amazon-label">Enter security code*</label>
                        <input type="text" class="form-control amazon-input amazon-otp-input" id="email_otp"
                            name="email_otp" maxlength="4" placeholder="" autocomplete="one-time-code">
                        <div class="amazon-field-error" id="err-email-otp">Please enter the 4-digit security code.</div>
                    </div>

                    <!-- Continue Button -->
                    <div class="mt-4">
                        <button type="button" class="btn btn-amazon-primary" id="btn-step2-continue">
                            Continue
                        </button>
                    </div>

                    <!-- Legal Notice -->
                    <div class="amazon-legal-notice">
                        By continuing, you agree to Cancard's 
                        <a href="{{ route('termsandconditions') }}" target="_blank" class="text-primary font-weight-bold text-decoration-underline">Terms and Conditions</a> and 
                        <a href="{{ route('privacypolicy') }}" target="_blank" class="text-primary font-weight-bold text-decoration-underline">Privacy Policy</a>.
                    </div>

                    <!-- Resend Code Link -->
                    <div class="mt-4 pt-2">
                        <a href="javascript:void(0)" id="btn-resend-code"
                            style="color: #007185; font-size: 13px; text-decoration: none;">Resend code</a>
                        <span id="resend-timer-badge" class="text-muted small ml-1"></span>
                    </div>
                </div>

                <!-- ============================================================= -->
                <!-- STEP 3: BUSINESS INFORMATION & FINISH                          -->
                <!-- ============================================================= -->
                <div id="step-pane-3" class="amazon-card amazon-card-wide" style="display: none;">
                    <div class="d-flex justify-content-between align-items-start mb-2 step3-header-row">
                        <div>
                            <h2 class="amazon-card-title mb-1" style="font-size: 24px;">Business Information</h2>
                            <p class="text-muted small mb-0">Provide your company details and shipping address, or skip
                                this step to finish now.</p>
                        </div>
                        <button type="button" class="btn btn-amazon-secondary px-3 btn-sm flex-shrink-0" id="btn-skip-top">
                            Skip this step &raquo;
                        </button>
                    </div>

                    <!-- Section: Company Details -->
                    <div class="step3-section-title">
                        <i class="icon-building"></i> Company Information
                    </div>

                    <div class="form-row">
                        <div class="col-md-6 mb-3">
                            <label for="posttitle" class="amazon-label">Your Role / Title*</label>
                            <input type="text" class="form-control amazon-input" id="posttitle" name="posttitle"
                                placeholder="e.g. Purchasing Manager, Operations Lead" value="{{ old('posttitle') }}"
                                autocomplete="organization-title">
                            <div class="amazon-field-error" id="err-posttitle">Your Role / Title is required.</div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="account_type" class="amazon-label">Account Type</label>
                            <select class="custom-select amazon-select" id="account_type" name="account_type">
                                <option value="2" {{ old('account_type', '2') == '2' ? 'selected' : '' }}>Corporate</option>
                                <option value="0" {{ old('account_type') == '0' ? 'selected' : '' }}>Individual</option>
                            </select>
                        </div>

                    </div>

                    <!-- Section: Billing Address -->
                    <div class="step3-section-title">
                        <i class="icon-map-marker"></i> Billing Address
                    </div>

                    <div class="form-row">
                        <div class="col-md-8 mb-3">
                            <label for="bill_address1" class="amazon-label">Address Line 1</label>
                            <input type="text" class="form-control amazon-input" id="bill_address1"
                                name="bill_address1" placeholder="Street address or P.O. Box"
                                value="{{ old('bill_address1') }}" autocomplete="address-line1">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="bill_address2" class="amazon-label">Address Line 2 (Optional)</label>
                            <input type="text" class="form-control amazon-input" id="bill_address2"
                                name="bill_address2" placeholder="Apt, Suite, Unit, etc."
                                value="{{ old('bill_address2') }}" autocomplete="address-line2">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="bill_country" class="amazon-label">Country</label>
                            <select class="custom-select amazon-select" id="bill_country" name="bill_country"
                                autocomplete="country-name">
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}" data-code="{{ $country->phonecode }}"
                                        {{ old('bill_country') == $country->id ? 'selected' : '' }}>
                                        {{ $country->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="bill_state" class="amazon-label">Province / State</label>
                            <select class="custom-select amazon-select" id="bill_state" name="bill_state"
                                autocomplete="address-level1">
                                <option value="">Select Province/State</option>
                            </select>
                        </div>

                        <div class="col-md-2 mb-3">
                            <label for="bill_city" class="amazon-label">City</label>
                            <input type="text" class="form-control amazon-input" id="bill_city" name="bill_city"
                                value="{{ old('bill_city') }}" autocomplete="address-level2">
                        </div>

                        <div class="col-md-2 mb-3">
                            <label for="bill_zipcode" class="amazon-label">Postal / Zip</label>
                            <input type="text" class="form-control amazon-input" id="bill_zipcode"
                                name="bill_zipcode" value="{{ old('bill_zipcode') }}" autocomplete="postal-code">
                        </div>
                    </div>

                    <!-- Section: Shipping Address -->
                    <div class="step3-section-title">
                        <i class="icon-truck"></i> Shipping Address
                    </div>

                    <div class="custom-control custom-checkbox mb-3">
                        <input class="custom-control-input" type="checkbox" name="same_as_billing" id="same_as_billing"
                            value="1" checked>
                        <label class="custom-control-label font-weight-bold text-dark" for="same_as_billing"
                            style="font-size: 13px; cursor: pointer;">
                            Shipping address is the same as billing address
                        </label>
                    </div>

                    <div id="shipping_address_block" style="display: none;" class="p-3 mb-3 bg-light rounded border">
                        <div class="form-row">
                            <div class="col-md-8 mb-3">
                                <label for="ship_address1" class="amazon-label">Address Line 1</label>
                                <input type="text" class="form-control amazon-input" id="ship_address1"
                                    name="ship_address1" value="{{ old('ship_address1') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="ship_address2" class="amazon-label">Address Line 2</label>
                                <input type="text" class="form-control amazon-input" id="ship_address2"
                                    name="ship_address2" value="{{ old('ship_address2') }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="ship_country" class="amazon-label">Country</label>
                                <select class="custom-select amazon-select" id="ship_country" name="ship_country">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}" data-code="{{ $country->phonecode }}"
                                            {{ old('ship_country') == $country->id ? 'selected' : '' }}>
                                            {{ $country->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="ship_state" class="amazon-label">Province / State</label>
                                <select class="custom-select amazon-select" id="ship_state" name="ship_state">
                                    <option value="">Select Province/State</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="ship_city" class="amazon-label">City</label>
                                <input type="text" class="form-control amazon-input" id="ship_city" name="ship_city"
                                    value="{{ old('ship_city') }}">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="ship_zipcode" class="amazon-label">Postal / Zip</label>
                                <input type="text" class="form-control amazon-input" id="ship_zipcode"
                                    name="ship_zipcode" value="{{ old('ship_zipcode') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Acceptance -->
                    <div class="mb-3 mt-3 pt-3 border-top">
                        <div class="custom-control custom-checkbox mb-2">
                            <input class="custom-control-input" type="checkbox" name="terms_check"
                                id="terms_check" value="1">
                            <label class="custom-control-label text-dark font-weight-bold" for="terms_check">
                                I agree to the <a href="{{ route('termsandconditions') }}" target="_blank" class="text-primary text-decoration-underline">Terms and Conditions</a> and <a href="{{ route('privacypolicy') }}" target="_blank" class="text-primary text-decoration-underline">Privacy Policy</a> *
                            </label>
                            <div class="amazon-field-error" id="err-terms-check">You must agree to the Terms and Conditions to continue.</div>
                        </div>
                        <div class="custom-control custom-checkbox mb-1">
                            <input class="custom-control-input" type="checkbox" name="marketing_check"
                                id="marketing_check" value="1">
                            <label class="custom-control-label text-dark" for="marketing_check">
                                I wish to receive marketing, product updates, and promotional emails from Cancard Inc.
                            </label>
                        </div>
                    </div>

                    <!-- reCAPTCHA if not local -->
                    @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
                        <div class="my-3 pt-2 border-top">
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                            @error('g-recaptcha-response')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <!-- Action Buttons: Skip & Complete Registration -->
                    <div
                        class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 mt-4 border-top">
                        <button type="button" class="btn btn-amazon-secondary px-4 order-2 order-sm-1 mt-2 mt-sm-0"
                            id="btn-skip-bottom">
                            Skip for now and create account
                        </button>
                        <button type="button" class="btn btn-amazon-primary px-4 order-1 order-sm-2"
                            id="btn-step3-submit" style="width: auto; min-width: 220px;">
                            Create Account <i class="icon-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
    <script src="{{ asset('backend/assets/libs/select2/js/select2.min.js') }}"></script>

    <script>
        $(function() {
            let currentStep = 1;
            let resendTimerInterval = null;

            // Initialize Select2 for Industry Types
            if ($.fn.select2) {
                $('#industry_type').select2({
                    placeholder: "Select industry types / applications",
                    allowClear: true,
                    width: '100%'
                });
            }

            // Toggle Password Visibility
            $(document).on('click', '.password-toggle-addon', function() {
                const targetSelector = $(this).data('target');
                const $input = $(targetSelector);
                const $icon = $(this).find('i');
                const isPassword = $input.attr('type') === 'password';

                $input.attr('type', isPassword ? 'text' : 'password');
                $icon.toggleClass('icon-eye-slash', !isPassword).toggleClass('icon-eye', isPassword);
            });

            // Toggle Shipping Address Block
            $('#same_as_billing').on('change', function() {
                $('#shipping_address_block').slideToggle(!$(this).is(':checked'));
            });

            // Country & Phone Masks
            const phoneMasks = {
                91: "99999-99999", // India
                971: "5-000-0000", // UAE
                1: "(000) 000-0000", // Canada / USA
                52: "(000) 000-0000" // Mexico
            };

            function updatePhoneMask($countryEl) {
                const phoneCode = $countryEl.find('option:selected').data('code');
                if (phoneCode) {
                    $('#phoneno').mask(phoneMasks[phoneCode] || "99999 99999");
                    $('#countrycode').text(`(+${phoneCode})`);
                }
            }

            $('#bill_country').on('change', function() {
                updatePhoneMask($(this));
                loadStates($(this).val(), $('#bill_state'));
            });

            $('#ship_country').on('change', function() {
                loadStates($(this).val(), $('#ship_state'));
            });

            // AJAX State/Province loader
            function loadStates(countryId, targetSelect, selectedStateId = null) {
                if (!countryId) {
                    targetSelect.html('<option value="">Select Province/State</option>');
                    return;
                }
                targetSelect.html('<option value="">Loading...</option>');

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
                        targetSelect.html(optionsHtml);
                    },
                    error: function() {
                        targetSelect.html('<option value="">Select Province/State</option>');
                    }
                });
            }

            const oldBillCountry = "{{ old('bill_country') }}";
            const oldBillState = "{{ old('bill_state') }}";
            if (oldBillCountry) {
                loadStates(oldBillCountry, $('#bill_state'), oldBillState);
                updatePhoneMask($('#bill_country'));
            }

            // Step Transition Function
            function goToStep(step) {
                currentStep = step;

                const $tab1 = $('#stepper-tab-1');
                const $tab2 = $('#stepper-tab-2');
                const $tab3 = $('#stepper-tab-3');

                const $circle1 = $tab1.find('.stepper-circle');
                const $circle2 = $tab2.find('.stepper-circle');
                const $circle3 = $tab3.find('.stepper-circle');

                $tab1.removeClass('active completed');
                $tab2.removeClass('active completed');
                $tab3.removeClass('active completed');

                if (step === 1 || step === 2) {
                    // Both credentials (step 1) and OTP verification (step 2) are part of Account Creation
                    $tab1.addClass('active');
                    $circle1.text('1');
                    $circle2.text('2');
                    $circle3.text('3');
                } else if (step === 3) {
                    // Business Details step
                    $tab1.addClass('completed');
                    $circle1.html('&#10003;');
                    $tab2.addClass('active');
                    $circle2.text('2');
                    $circle3.text('3');
                } else if (step === 4) {
                    // Finish
                    $tab1.addClass('completed');
                    $circle1.html('&#10003;');
                    $tab2.addClass('completed');
                    $circle2.html('&#10003;');
                    $tab3.addClass('active');
                    $circle3.text('3');
                }

                // Show corresponding pane
                $('#step-pane-1').hide();
                $('#step-pane-2').hide();
                $('#step-pane-3').hide();

                if (step === 1) {
                    $('#step-pane-1').fadeIn(200);
                    $('#fullname').focus();
                } else if (step === 2) {
                    $('#step-pane-2').fadeIn(200);
                    $('#email_otp').focus();
                } else if (step === 3) {
                    $('#step-pane-3').fadeIn(200);
                    $('#company').focus();
                }

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            }

            // Synchronize Name fields
            function syncNameInputs() {
                const rawName = $.trim($('#fullname').val());
                const parts = rawName.split(' ');
                const first = parts[0] || '';
                const last = parts.slice(1).join(' ') || first;
                $('#bill_firstname').val(first);
                $('#bill_lastname').val(last);
            }

            $('#fullname').on('input change blur', syncNameInputs);

            // Resend Timer Countdown
            function startResendTimer(seconds = 60) {
                if (resendTimerInterval) {
                    clearInterval(resendTimerInterval);
                    resendTimerInterval = null;
                }

                let timeLeft = seconds;
                const $btn = $('#btn-resend-code');
                const $timer = $('#resend-timer-badge');

                $btn.addClass('text-muted').css('pointer-events', 'none');
                $timer.text(`(${timeLeft}s)`);

                resendTimerInterval = setInterval(function() {
                    timeLeft--;
                    if (timeLeft <= 0) {
                        clearInterval(resendTimerInterval);
                        resendTimerInterval = null;
                        $timer.text('');
                        $btn.removeClass('text-muted').css('pointer-events', 'auto');
                    } else {
                        $timer.text(`(${timeLeft}s)`);
                    }
                }, 1000);
            }

            // =========================================================================
            // STEP 1: VALIDATION & OTP DISPATCH
            // =========================================================================
            $('#btn-step1-next').on('click', function(e) {
                e.preventDefault();

                // Reset errors
                $('.amazon-field-error').hide();
                $('.amazon-input').removeClass('is-invalid');

                const fullname = $.trim($('#fullname').val());
                const email = $.trim($('#email').val());
                const company = $.trim($('#company').val());
                const password = $('#password').val();
                const passwordConfirmation = $('#password_confirmation').val();

                let hasError = false;

                if (!fullname || fullname.length < 2) {
                    $('#err-fullname').show();
                    $('#fullname').addClass('is-invalid').focus();
                    hasError = true;
                }

                const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                if (!email || !emailRegex.test(email)) {
                    $('#err-email').text('Please enter a valid email address.').show();
                    $('#email').addClass('is-invalid');
                    if (!hasError) {
                        $('#email').focus();
                    }
                    hasError = true;
                }

                if (!company) {
                    $('#err-company').show();
                    $('#company').addClass('is-invalid');
                    if (!hasError) {
                        $('#company').focus();
                    }
                    hasError = true;
                }

                // Password rule: min 10 chars, uppercase, number, special char
                const pwdRegex = /^(?=.*[A-Z])(?=.*[0-9])(?=.*[@$!%*#?&]).{10,}$/;
                if (!password || !pwdRegex.test(password)) {
                    $('#err-password').show();
                    $('#password').addClass('is-invalid');
                    if (!hasError) {
                        $('#password').focus();
                    }
                    hasError = true;
                }

                if (password !== passwordConfirmation) {
                    $('#err-password-confirmation').show();
                    $('#password_confirmation').addClass('is-invalid');
                    if (!hasError) {
                        $('#password_confirmation').focus();
                    }
                    hasError = true;
                }

                if (hasError) {
                    return false;
                }

                syncNameInputs();

                const $btn = $(this);
                const originalText = $btn.text();
                $btn.prop('disabled', true).html(
                    '<i class="fa fa-spinner fa-spin mr-1"></i> Sending security code...');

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
                        $btn.prop('disabled', false).text(originalText);
                        $('#step2-email-display').text(email);
                        goToStep(2);
                        startResendTimer(60);

                        if (typeof toastr !== 'undefined') {
                            toastr.success('Verification code sent to ' + email);
                        }
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).text(originalText);
                        let msg = 'Failed to send verification code. Please check your email.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        $('#err-email').text(msg).show();
                        $('#email').addClass('is-invalid').focus();

                        if (typeof toastr !== 'undefined') {
                            toastr.error(msg);
                        }
                    }
                });
            });

            // =========================================================================
            // STEP 2: VERIFY OTP & ADVANCE TO STEP 3
            // =========================================================================
            $('#btn-change-email').on('click', function(e) {
                e.preventDefault();
                goToStep(1);
            });

            $('#btn-resend-code').on('click', function(e) {
                e.preventDefault();
                const email = $.trim($('#email').val());
                if (!email) {
                    goToStep(1);
                    return;
                }

                const $link = $(this);
                $link.text('Sending...');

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
                        $link.text('Resend code');
                        startResendTimer(60);
                        if (typeof toastr !== 'undefined') {
                            toastr.success('A new verification code was sent to ' + email);
                        }
                    },
                    error: function(xhr) {
                        $link.text('Resend code');
                        let msg = 'Unable to resend code right now.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        if (typeof toastr !== 'undefined') {
                            toastr.error(msg);
                        }
                    }
                });
            });

            $('#btn-step2-continue').on('click', function(e) {
                e.preventDefault();

                $('#err-email-otp').hide();
                $('#email_otp').removeClass('is-invalid');

                const otp = $.trim($('#email_otp').val());
                const email = $.trim($('#email').val());

                if (!otp || otp.length !== 4) {
                    $('#err-email-otp').text('Please enter the 4-digit security code.').show();
                    $('#email_otp').addClass('is-invalid').focus();
                    return false;
                }

                const $btn = $(this);
                const originalText = $btn.text();
                $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> Verifying...');

                $.ajax({
                    url: "{{ route('verify.otp') }}",
                    type: "POST",
                    data: {
                        email: email,
                        otp: otp,
                        otp_type: 'email',
                        _token: "{{ csrf_token() }}"
                    },
                    dataType: 'json',
                    success: function(response) {
                        $btn.prop('disabled', false).text(originalText);
                        goToStep(3);
                    },
                    error: function(xhr) {
                        $btn.prop('disabled', false).text(originalText);
                        let msg = 'Invalid verification code. Please check and try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        $('#err-email-otp').text(msg).show();
                        $('#email_otp').addClass('is-invalid').focus();

                        if (typeof toastr !== 'undefined') {
                            toastr.error(msg);
                        }
                    }
                });
            });

            // Submit Step 2 on Enter key
            $('#email_otp').on('keyup', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    $('#btn-step2-continue').click();
                }
            });

            // =========================================================================
            // STEP 3: SKIP OR COMPLETE REGISTRATION
            // =========================================================================
            function executeRegistrationSubmission($btn, loadingHtml) {
                const $form = $('#register-master-form');
                const originalHtml = $btn.html();

                syncNameInputs();

                // Lock buttons
                $('#btn-step3-submit, #btn-skip-top, #btn-skip-bottom').prop('disabled', true);
                $btn.html(loadingHtml);

                $.ajax({
                    url: $form.attr('action') || "{{ route('customregister') }}",
                    type: "POST",
                    data: $form.serialize(),
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        goToStep(4);
                        let countdown = 5;
                        let timerInterval = null;

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Registration Successful!',
                                html: '<p class="mb-2">' + (response.message ||
                                        'Your Cancard account is now ready.') +
                                    '</p>' +
                                    '<p class="text-muted small mb-0">Redirecting to dashboard in <b id="swal-redirect-timer">5</b> seconds...</p>',
                                confirmButtonText: 'Continue to Account Now',
                                confirmButtonColor: '#ffd814',
                                customClass: {
                                    confirmButton: 'text-dark font-weight-bold'
                                },
                                allowOutsideClick: false,
                                timer: 5000,
                                timerProgressBar: true,
                                didOpen: function() {
                                    const b = Swal.getHtmlContainer().querySelector(
                                        '#swal-redirect-timer');
                                    timerInterval = setInterval(function() {
                                        countdown--;
                                        if (b) {
                                            b.textContent = Math.max(0, countdown);
                                        }
                                    }, 1000);
                                },
                                willClose: function() {
                                    if (timerInterval) {
                                        clearInterval(timerInterval);
                                    }
                                }
                            }).then(function() {
                                window.location.href = response.redirect ||
                                    "{{ route('orders') }}";
                            });
                        } else {
                            window.location.href = response.redirect || "{{ route('orders') }}";
                        }
                    },
                    error: function(xhr) {
                        $('#btn-step3-submit, #btn-skip-top, #btn-skip-bottom').prop('disabled', false);
                        $btn.html(originalHtml);

                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(field, msgs) {
                                const $field = $('[name="' + field + '"]');
                                if ($field.length) {
                                    $field.addClass('is-invalid');
                                }
                                const msgText = Array.isArray(msgs) ? msgs.join('<br>') : msgs;
                                if (typeof toastr !== 'undefined') {
                                    toastr.error(msgText);
                                }
                            });
                        } else {
                            const errorMsg = (xhr.responseJSON && (xhr.responseJSON.message || xhr
                                    .responseJSON.error)) ?
                                (xhr.responseJSON.message || xhr.responseJSON.error) :
                                'Registration could not be completed. Please check your information.';
                            if (typeof toastr !== 'undefined') {
                                toastr.error(errorMsg);
                            }
                        }
                    }
                });
            }

            // Skip handler (both top and bottom skip buttons)
            $('#btn-skip-top, #btn-skip-bottom').on('click', function(e) {
                e.preventDefault();
                $('#skip_step_3').val('1');
                $('#terms_check').prop('checked', true);

                executeRegistrationSubmission($(this),
                    '<i class="fa fa-spinner fa-spin mr-1"></i> Finalizing registration...');
            });

            // Complete Registration handler
            $('#btn-step3-submit').on('click', function(e) {
                e.preventDefault();

                $('.amazon-field-error').hide();
                $('.amazon-input').removeClass('is-invalid');

                const posttitle = $.trim($('#posttitle').val());

                let hasError = false;

                if (!posttitle) {
                    $('#err-posttitle').show();
                    $('#posttitle').addClass('is-invalid').focus();
                    hasError = true;
                }

                if (!$('#terms_check').is(':checked')) {
                    $('#err-terms-check').show();
                    if (!hasError) {
                        document.getElementById('terms_check').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    hasError = true;
                }

                if (hasError) {
                    return false;
                }

                $('#skip_step_3').val('0');

                executeRegistrationSubmission($(this),
                    '<i class="fa fa-spinner fa-spin mr-1"></i> Creating Account...');
            });

            // Block accidental native form submit
            $('#register-master-form').on('submit', function(e) {
                e.preventDefault();
                return false;
            });
        });
    </script>
@endpush
