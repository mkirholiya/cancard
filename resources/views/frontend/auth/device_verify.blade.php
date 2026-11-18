@extends('layouts.frontend')
@section('title', 'Verify New Device — Cancard Inc')
@section('description', 'Verify your new device with email OTP')

@section('content')
<div class="ps-page--product ps-page--product1 loginpage" style="min-height: 70vh; background: #f4f6f9; padding: 40px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-12">
                <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; background: #fff;">
                    <!-- Card Top Accent Bar -->
                    <div style="height: 5px; background: linear-gradient(90deg, #005dab, #0082cc);"></div>

                    <div class="card-body p-4 p-md-5">
                        <!-- Icon & Header -->
                        <div class="text-center mb-4">
                            <div style="width: 70px; height: 70px; margin: 0 auto 15px; border-radius: 50%; background: #e8f3fb; display: flex; align-items: center; justify-content: center; color: #005dab; font-size: 32px;">
                                <i class="icon-shield-alt"></i>
                            </div>
                            <h2 class="font-weight-bold mb-2" style="font-size: 24px; color: #1e293b;">New Device Verification</h2>
                            <p class="text-muted mb-0" style="font-size: 14px; line-height: 1.5;">
                                To protect your account, please verify your device. <br>
                                A 6-digit verification code will be sent to:
                                <strong class="text-dark d-block mt-1 font-weight-bold" style="font-size: 15px;">{{ $user->email }}</strong>
                            </p>
                        </div>

                        <!-- Detected Device Info Banner -->
                        @if($device)
                        <div class="p-3 mb-4 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 13px;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="font-weight-bold text-dark">Detected Device Details</span>
                            </div>
                            <div class="row text-muted" style="row-gap: 4px;">
                                <div class="col-6"><strong>Device:</strong> {{ $device->name ?? 'Unknown' }}</div>
                                <div class="col-6"><strong>OS:</strong> {{ $device->platform ?? 'Unknown' }}</div>
                                <div class="col-6"><strong>Browser:</strong> {{ $device->browser ?? 'Unknown' }}</div>
                                <div class="col-6"><strong>IP Address:</strong> {{ $device->last_ip ?? request()->ip() }}</div>
                            </div>
                        </div>
                        @endif


                        <!-- Send OTP Action Box (when OTP has not been sent yet) -->
                        <div id="sendOtpSection" class="p-3 mb-4 rounded text-center" style="background: #f0f7fc; border: 1px dashed #005dab; display: none;">
                            <p class="text-dark font-weight-semibold mb-2" style="font-size: 14px;">
                                <i class="icon-envelope mr-1 text-primary"></i> Step 1: Send One-Time Password (OTP)
                            </p>
                            <p class="text-muted small mb-3">
                                Click the button below to generate and email your 6-digit authorization code.
                            </p>
                            <form method="POST" action="{{ route('device.send.otp') }}" id="sendOtpForm">
                                @csrf
                                <button
                                    type="submit"
                                    id="mainSendOtpBtn"
                                    class="btn btn-primary text-white font-weight-bold py-2 px-4"
                                    style="border-radius: 8px; background-color: #005dab; border-color: #005dab; font-size: 14px;"
                                >
                                    <i class="icon-paper-plane mr-2"></i>Send Verification Code
                                </button>
                            </form>
                        </div>

                        <!-- OTP Verification Form (Step 2) -->
                        <div id="verifyFormSection">
                            <form method="POST" action="{{ route('device.verify.submit') }}" id="deviceVerifyForm">
                                @csrf
                                <div class="form-group mb-2 text-center">
                                    <label for="otp" class="font-weight-semibold text-dark mb-2" style="font-size: 14px;">
                                        Enter 6-Digit Verification Code
                                    </label>
                                    <input
                                        type="text"
                                        id="otp"
                                        name="otp"
                                        class="form-control text-center font-weight-bold"
                                        maxlength="6"
                                        pattern="[0-9]{6}"
                                        inputmode="numeric"
                                        autocomplete="one-time-code"
                                        placeholder="••••••"
                                        required
                                        style="letter-spacing: 12px; font-size: 28px; height: 56px; border-radius: 8px; border: 2px solid #cbd5e1; max-width: 280px; margin: 0 auto; transition: border-color 0.2s ease;"
                                    >
                                    <!-- Dynamic Loading Spinner -->
                                    <div id="otpLoadingSpinner" class="text-primary mt-2" style="display: none; font-size: 14px;">
                                        <i class="icon-spinner mr-1"></i> Verifying code...
                                    </div>
                                    <!-- Error message below input -->
                                    <div id="otpErrorMsg" class="text-danger font-weight-bold mt-2" style="display: {{ $errors->has('otp') ? 'block' : 'none' }}; font-size: 14px;">
                                        {{ $errors->first('otp') ?: 'Invalid code.' }}
                                    </div>
                                    <small class="text-muted d-block mt-2">Code is valid for 10 minutes</small>
                                </div>
                            </form>
                        </div>

                        <!-- Resend & Logout Options -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: #f1f5f9 !important;">
                            <!-- Resend OTP Form -->
                            <form method="POST" action="{{ route('device.send.otp') }}" id="resendOtpForm" class="d-inline">
                                @csrf
                                <button
                                    type="submit"
                                    id="resendBtn"
                                    class="btn btn-link p-0 text-decoration-none font-weight-semibold"
                                    style="color: #005dab; font-size: 13px;"
                                >
                                    <i class="icon-sync mr-1"></i>Resend Code
                                </button>
                                <span id="countdownWrap" class="text-muted small ml-1" style="display: none;">
                                    (wait <span id="countdownTimer">60</span>s)
                                </span>
                            </form>

                            <!-- Cancel / Logout Link -->
                            <a href="{{ route('user.logout') }}" class="text-muted text-decoration-none small" onclick="return confirm('Are you sure you want to sign out?');">
                                <i class="icon-power-off mr-1"></i>Sign Out
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Footer Help Note -->
                <div class="text-center mt-3 text-muted" style="font-size: 12px;">
                    Having trouble? Contact support at <a href="mailto:{{ config('mail.service_email') }}" class="text-primary">{{ config('mail.service_email') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var otpInput = document.getElementById('otp');
    var resendBtn = document.getElementById('resendBtn');
    var countdownWrap = document.getElementById('countdownWrap');
    var countdownTimer = document.getElementById('countdownTimer');
    var sendOtpSection = document.getElementById('sendOtpSection');
    var otpErrorMsg = document.getElementById('otpErrorMsg');
    var otpLoadingSpinner = document.getElementById('otpLoadingSpinner');
    var deviceVerifyForm = document.getElementById('deviceVerifyForm');

    // Central toast notification helper
    function notify(type, msg) {
        if (!msg) return;
        if (typeof toastr !== 'undefined' && typeof toastr[type] === 'function') {
            toastr[type](msg);
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'bottom-start',
                showConfirmButton: false,
                timer: 3500,
                icon: type,
                html: '<h6 style="margin:0px">' + msg + '</h6>'
            });
        }
    }

    // Show initial session messages via toastr
    @if(session('success'))
        notify('success', "{{ session('success') }}");
    @endif
    @if(session('status'))
        notify('success', "{{ session('status') }}");
    @endif
    @if(session('warning'))
        notify('warning', "{{ session('warning') }}");
    @endif
    @if(session('error'))
        notify('error', "{{ session('error') }}");
    @endif
    @if(session('info'))
        notify('info', "{{ session('info') }}");
    @endif
    @if($errors->any() && !$errors->has('otp'))
        @foreach($errors->all() as $error)
            notify('error', "{{ $error }}");
        @endforeach
    @endif

    var remainingSeconds = 0;
    @if(session('resend_seconds'))
        remainingSeconds = {{ session('resend_seconds') }};
    @elseif(!empty($resendSeconds))
        remainingSeconds = {{ $resendSeconds }};
    @endif

    function startCooldown(seconds) {
        if (seconds <= 0) return;
        if (resendBtn) {
            resendBtn.style.pointerEvents = 'none';
            resendBtn.style.opacity = '0.5';
        }
        if (countdownWrap) countdownWrap.style.display = 'inline';
        if (countdownTimer) countdownTimer.textContent = seconds;

        var timer = setInterval(function() {
            seconds--;
            if (countdownTimer) countdownTimer.textContent = seconds;
            if (seconds <= 0) {
                clearInterval(timer);
                if (resendBtn) {
                    resendBtn.style.pointerEvents = 'auto';
                    resendBtn.style.opacity = '1';
                }
                if (countdownWrap) countdownWrap.style.display = 'none';
            }
        }, 1000);
    }

    if (remainingSeconds > 0) {
        startCooldown(remainingSeconds);
    }

    @if(!empty($otpSent) || session('status'))
        if (otpInput) {
            otpInput.focus();
        }
    @else
        // Auto-focus OTP input after page load since OTP is now sent automatically
        setTimeout(function() {
            if (otpInput) {
                otpInput.focus();
            }
        }, 300);
    @endif

    // Auto-submit OTP when last (6th) digit is entered
    if (otpInput) {
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');

            // Clear error while typing
            if (otpErrorMsg) {
                otpErrorMsg.style.display = 'none';
            }
            this.style.borderColor = '#cbd5e1';

            if (this.value.length === 6) {
                submitOtpVerification(this.value);
            }
        });
    }

    if (deviceVerifyForm) {
        deviceVerifyForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (otpInput && otpInput.value.length === 6) {
                submitOtpVerification(otpInput.value);
            }
        });
    }

    function submitOtpVerification(enteredOtp) {
        if (otpLoadingSpinner) {
            otpLoadingSpinner.style.display = 'block';
        }
        if (otpErrorMsg) {
            otpErrorMsg.style.display = 'none';
        }
        if (otpInput) {
            otpInput.disabled = true;
        }

        fetch("{{ route('device.verify.submit') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ otp: enteredOtp })
        })
        .then(function(res) {
            return res.json().then(function(data) {
                return { status: res.status, body: data };
            });
        })
        .then(function(result) {
            if (otpLoadingSpinner) {
                otpLoadingSpinner.style.display = 'none';
            }
            if (otpInput) {
                otpInput.disabled = false;
            }

            if (result.status === 200 && result.body.success) {
                notify('success', result.body.message || 'Device verified successfully!');
                if (otpInput) {
                    otpInput.style.borderColor = '#198754';
                }
                window.location.href = result.body.redirect_url || "{{ route('orders') }}";
            } else {
                var message = result.body.message || 'Invalid code.';
                notify('error', message);
                if (otpInput) {
                    otpInput.style.borderColor = '#dc3545';
                    otpInput.focus();
                    otpInput.select();
                }
                if (otpErrorMsg) {
                    otpErrorMsg.textContent = message;
                    otpErrorMsg.style.display = 'block';
                }
            }
        })
        .catch(function(err) {
            if (otpLoadingSpinner) {
                otpLoadingSpinner.style.display = 'none';
            }
            if (otpInput) {
                otpInput.disabled = false;
            }
            notify('error', 'Verification request failed. Please check your connection and try again.');
        });
    }

    // AJAX Send OTP handler for immediate user feedback
    function handleSendOtp(form) {
        var submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="icon-spinner mr-2"></i>Sending...';
        }

        fetch("{{ route('device.send.otp') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(function(res) {
            return res.json().then(function(data) {
                return { status: res.status, body: data };
            });
        })
        .then(function(result) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="icon-paper-plane mr-2"></i>Send Verification Code';
            }

            if (result.status === 200 && result.body.success) {
                notify('success', result.body.message || 'Verification code sent to your email.');

                if (sendOtpSection) {
                    sendOtpSection.style.display = 'none';
                }
                if (otpInput) {
                    otpInput.focus();
                }
                startCooldown(result.body.seconds_left || 60);
            } else {
                notify('error', result.body.message || 'Error sending code.');
                if (result.body.seconds_left) {
                    startCooldown(result.body.seconds_left);
                }
            }
        })
        .catch(function(err) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="icon-paper-plane mr-2"></i>Send Verification Code';
            }
            notify('error', 'Error sending code. Please try again.');
        });
    }

    var sendOtpForm = document.getElementById('sendOtpForm');
    if (sendOtpForm) {
        sendOtpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSendOtp(this);
        });
    }

    var resendOtpForm = document.getElementById('resendOtpForm');
    if (resendOtpForm) {
        resendOtpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleSendOtp(this);
        });
    }
});
</script>
@endsection
