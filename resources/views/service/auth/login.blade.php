@extends('layouts.service')

@php
    $hide_sidebar = false;
    $hide_header = false;
@endphp

@section('title', 'Login')
@section('page_title', 'Access Service Portal')

@push('styles')
@if(request()->getHost() !== 'localhost' && request()->getHost() !== '127.0.0.1')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
<style>
    .login-container {
        max-width: 500px;
        margin: 40px auto;
    }

    .form-control.is-valid, .was-validated .form-control:valid, .form-control.is-invalid, .was-validated .form-control:invalid {
        background-image:none;
    }
    
    .card-login {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .login-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: #ffffff;
        padding: 30px;
        text-align: center;
    }
    
    .login-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .login-header p {
        font-size: 0.85rem;
        opacity: 0.8;
        margin: 0;
    }
    
    .login-body {
        padding: 35px;
        background-color: #ffffff;
    }

    .form-step {
        display: none;
    }
    
    .form-step.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .otp-input-group {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin: 20px 0;
    }
    
    .otp-field {
        width: 45px;
        height: 50px;
        font-size: 1.5rem;
        font-weight: 700;
        text-align: center;
        border: 2px solid var(--border);
        border-radius: 8px;
        transition: var(--transition);
    }
    
    .otp-field:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        outline: none;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: #ffffff;
        font-weight: 600;
        padding: 12px;
        border-radius: 8px;
        border: none;
        width: 100%;
        margin-top: 15px;
        transition: var(--transition);
        box-shadow: 0 4px 6px -1px rgba(15, 46, 90, 0.15);
    }
    
    .btn-submit:hover {
        background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
        box-shadow: 0 10px 15px -3px rgba(15, 46, 90, 0.25);
    }
    
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 25px 0;
        color: var(--text-muted);
        font-size: 0.85rem;
    }
    
    .divider::before, .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid var(--border);
    }
    
    .divider:not(:empty)::before {
        margin-right: .5em;
    }
    
    .divider:not(:empty)::after {
        margin-left: .5em;
    }

    .form-control {
        border-radius: 8px;
        padding: 12px;
        border: 2px solid var(--border);
        height: auto;
        font-size: 0.95rem;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .form-group label {
        font-weight: 500;
        font-size: 0.9rem;
        color: var(--text-main);
        margin-bottom: 6px;
    }
    
    .btn-guest {
        background-color: #f8fafc;
        border: 2px dashed var(--border);
        color: var(--text-main);
        font-weight: 600;
        padding: 12px;
        border-radius: 8px;
        width: 100%;
        display: inline-block;
        text-align: center;
        text-decoration: none;
        transition: var(--transition);
    }
    
    .btn-guest:hover {
        background-color: #f1f5f9;
        border-color: var(--text-muted);
        color: var(--text-main);
        text-decoration: none;
    }

    .resend-timer {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 15px;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="login-container">
    <div class="card card-login">
        <div class="login-header">
            <div class="mb-3">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Cancard Logo" style="max-height: 50px; width: auto;">
            </div>
            <h2 class="text-white">Support Portal</h2>
            <p>Enter your email to verify and manage your service tickets</p>
        </div>
        <div class="login-body">
            
            <!-- Step 1: Email Entry -->
            <div id="step-email" class="form-step active">
                <form id="form-email" method="POST" action="{{ route('service.login.send-otp') }}">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="email_input">Email Address</label>
                        <input type="email" class="form-control" id="email_input" name="email" placeholder="name@company.com" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" id="btn-email-submit">
                            Verify Email
                        </button>
                    </div>
                </form>
                
                <div class="divider">OR</div>
                
                <a href="javascript:void(0)" onclick="goToStep('register')" class="btn-guest">
                    <i class="fas fa-user-plus mr-2"></i> Register / Create Account
                </a>
            </div>

            <!-- Step 2: Verification Code (OTP) -->
            <div id="step-otp" class="form-step">
                <div class="text-center mb-4">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h4>Verify Your Identity</h4>
                    <p class="text-muted small">We've sent a 6-digit access code to <strong id="display-email"></strong></p>
                </div>
                
                <form id="form-otp">
                    @csrf
                    <input type="hidden" id="otp_email" name="email">
                    
                    <div class="form-group">
                        <label class="text-center d-block" for="otp_input">Enter 6-Digit Code</label>
                        <div class="d-flex justify-content-center">
                            <input type="text" class="form-control text-center font-weight-bold" id="otp_input" name="otp" maxlength="6" style="width: 200px; font-size: 1.5rem; letter-spacing: 5px; height: 50px;" placeholder="000000" autocomplete="one-time-code" required>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" id="btn-otp-submit">
                            <i class="fas fa-check-circle mr-2"></i> Verify & Log In
                        </button>
                    </div>
                </form>

                <div class="resend-timer">
                    Didn't receive the email? <span id="timer-text">Resend in <span id="countdown">60</span>s</span>
                    <a href="javascript:void(0)" id="resend-link" style="display: none;" class="text-primary font-weight-bold">Resend Code</a>
                </div>
                
                <div class="text-center mt-3">
                    <a href="javascript:void(0)" onclick="goToStep('email')" class="small text-muted"><i class="fas fa-arrow-left"></i> Change Email Address</a>
                </div>
            </div>

            <!-- Step 3: Inline Registration Form -->
            <div id="step-register" class="form-step">
                <div class="mb-4">
                    <h4>Create Service Profile</h4>
                    <p class="text-muted small">It looks like you are new here! Please fill in your contact information to submit and track requests.</p>
                </div>
                
                <form id="form-register" method="POST" action="{{ route('service.login.register-otp') }}">
                    @csrf
                    
                    <div class="form-group mb-3">
                        <label for="reg_email">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="reg_email" name="email" placeholder="name@company.com" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="reg_name">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reg_name" name="name" placeholder="John Doe" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="reg_phone">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reg_phone" name="phone" placeholder="e.g., +1 555-0199" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="reg_company">Company Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reg_company" name="company_name" placeholder="Acme Corporation" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="reg_address">Service Location Address <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="reg_address" name="service_address" rows="2" placeholder="Street Address, City, Postal Code" required></textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="reg_updates" name="phone_updates" value="1" checked>
                        <label class="form-check-label" for="reg_updates">
                            I accept receive email / mobile notifications related to my service requests
                        </label>
                    </div>

                    @if(request()->getHost() !== 'localhost' && request()->getHost() !== '127.0.0.1')
                        <div class="form-group mb-3 text-center">
                            <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" style="display: inline-block;"></div>
                            @error('g-recaptcha-response')
                                <div class="text-danger small mt-1 d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                    
                    <button type="submit" class="btn btn-primary" id="btn-register-submit">
                        <i class="fas fa-user-plus mr-2"></i> Register & Send Code
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <a href="javascript:void(0)" onclick="goToStep('email')" class="small text-muted"><i class="fas fa-arrow-left"></i> Back to Login</a>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let timerInterval;

    function goToStep(step) {
        $('.form-step').removeClass('active');
        $('#step-' + step).addClass('active');
    }

    function startTimer() {
        clearInterval(timerInterval);
        let seconds = 60;
        $('#countdown').text(seconds);
        $('#timer-text').show();
        $('#resend-link').hide();

        timerInterval = setInterval(function() {
            seconds--;
            $('#countdown').text(seconds);
            if (seconds <= 0) {
                clearInterval(timerInterval);
                $('#timer-text').hide();
                $('#resend-link').show();
            }
        }, 1000);
    }

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    function submitEmailAjax() {
        let email = $('#email_input').val();
        let $btn = $('#btn-email-submit');
        let originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Verifying...');
        
        $.ajax({
            url: "{{ route('service.login.send-otp') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                email: email
            },
            success: function(response) {
                $btn.prop('disabled', false).html(originalHtml);
                if (response.status === 'otp_sent') {
                    $('#otp_email').val(email);
                    $('#display-email').text(email);
                    goToStep('otp');
                    startTimer();
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                } else if (response.status === 'new_user') {
                    $('#reg_email').val(email);
                    goToStep('register');
                    Toast.fire({
                        icon: 'info',
                        title: response.message
                    });
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                let msg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Something went wrong.';
                Toast.fire({
                    icon: 'error',
                    title: msg
                });
            }
        });
    }

    function submitRegisterAjax() {
        let email = $('#reg_email').val();
        let name = $('#reg_name').val();
        let phone = $('#reg_phone').val();
        let company = $('#reg_company').val();
        let address = $('#reg_address').val();
        let updates = $('#reg_updates').is(':checked') ? 1 : 0;
        let recaptcha = $('#form-register [name="g-recaptcha-response"]').val();

        let postData = {
            _token: "{{ csrf_token() }}",
            name: name,
            email: email,
            phone: phone,
            company_name: company,
            service_address: address,
            phone_updates: updates
        };

        if (recaptcha !== undefined) {
            postData['g-recaptcha-response'] = recaptcha;
        }

        let $btn = $('#btn-register-submit');
        let originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Registering...');

        $.ajax({
            url: "{{ route('service.login.register-otp') }}",
            method: "POST",
            data: postData,
            success: function(response) {
                $btn.prop('disabled', false).html(originalHtml);
                if (response.status === 'otp_sent') {
                    $('#otp_email').val(email);
                    $('#display-email').text(email);
                    goToStep('otp');
                    startTimer();
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                let msg = 'Registration failed.';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.error) {
                        msg = xhr.responseJSON.error;
                    } else if (xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                }
                Toast.fire({
                    icon: 'error',
                    title: msg
                });
            }
        });
    }

    $(document).ready(function() {
        // Step 2: Verify OTP
        $('#form-otp').on('submit', function(e) {
            e.preventDefault();
            let email = $('#otp_email').val();
            let otp = $('#otp_input').val();
            let $btn = $('#btn-otp-submit');
            let originalHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Verifying...');

            $.ajax({
                url: "{{ route('service.login.verify-otp') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email,
                    otp: otp
                },
                success: function(response) {
                    $btn.prop('disabled', false).html(originalHtml);
                    if (response.status === 'success') {
                        Toast.fire({
                            icon: 'success',
                            title: response.message
                        });
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(originalHtml);
                    let msg = xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Invalid Verification Code.';
                    Toast.fire({
                        icon: 'error',
                        title: msg
                    });
                }
            });
        });

        // Resend OTP
        $('#resend-link').on('click', function(e) {
            e.preventDefault();
            let email = $('#otp_email').val();
            let $link = $(this);
            if ($link.hasClass('disabled')) return;
            $link.addClass('disabled').text('Resending...');

            $.ajax({
                url: "{{ route('service.login.send-otp') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    email: email
                },
                success: function(response) {
                    $link.removeClass('disabled').text('Resend Code');
                    startTimer();
                    Toast.fire({
                        icon: 'success',
                        title: 'A new verification code has been sent to your email.'
                    });
                },
                error: function(xhr) {
                    $link.removeClass('disabled').text('Resend Code');
                    Toast.fire({
                        icon: 'error',
                        title: 'Failed to resend code.'
                    });
                }
            });
        });

        // Dynamic email validation check as user types or moves focus
        var emailDebounceTimeout;
        $('#reg_email').on('keyup', function() {
            clearTimeout(emailDebounceTimeout);
            var $el = $(this);
            emailDebounceTimeout = setTimeout(function() {
                if ($el.val().indexOf('@') !== -1) {
                    var validator = $('#form-register').data('validator');
                    if (validator) {
                        validator.element('#reg_email');
                    }
                }
            }, 600);
        });

        $('#reg_email').on('focusout change', function() {
            var validator = $('#form-register').data('validator');
            if (validator) {
                validator.element('#reg_email');
            }
        });
    });
</script>

<script src="{{ asset('vendor/jsvalidation/js/jsvalidation.js') }}"></script>
<script>
    if (typeof jQuery !== 'undefined' && typeof jQuery.validator !== 'undefined') {
        jQuery.validator.addMethod("not_disposable", function(value, element) {
            if (this.optional(element)) {
                return true;
            }
            var email = value.toLowerCase().trim();
            var domain = email.substring(email.lastIndexOf("@") + 1);
            var blockedDomains = [
                'mailinator.com', 'yopmail.com', '10minutemail.com', 'tempmail.org',
                'guerrillamail.com', 'maildrop.cc', 'throwaway.email', 'temp-mail.org',
                'mailnesia.com', 'mailcatch.com', 'dispostable.com', 'mailnull.com',
                'spamgourmet.com', 'trashmail.com', 'tempmailaddress.com', 'yopmail.fr',
                'coolmail.com', 'mailinator.net', 'mailinator.org', 'mailinator.info',
                'yopmail.net', 'yopmail.org', 'jetable.org', 'spambog.com'
            ];
            return blockedDomains.indexOf(domain) === -1;
        }, "Disposable email addresses are not allowed.");
    }
</script>
{!! JsValidator::formRequest('App\Http\Requests\ServicePortal\LoginRequest', '#form-email') !!}
{!! JsValidator::formRequest('App\Http\Requests\ServicePortal\RegisterRequest', '#form-register') !!}
<script>
    $(document).ready(function() {
        var emailValidator = $('#form-email').data('validator');
        if (emailValidator) {
            emailValidator.settings.submitHandler = function (form) {
                submitEmailAjax();
                return false;
            };
        }
        var registerValidator = $('#form-register').data('validator');
        if (registerValidator) {
            registerValidator.settings.submitHandler = function (form) {
                submitRegisterAjax();
                return false;
            };
        }
    });
</script>
@endpush
