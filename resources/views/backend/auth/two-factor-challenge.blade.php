@extends('layouts.frontend')

@section('title', 'Two-Factor Authentication — Cancard Inc')
@section('description', 'Two-Factor Authentication for Cancard Admin Portal')

@push('styles')
<style>
    .two-factor-card {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.06), 0 2px 6px -1px rgba(0, 0, 0, 0.03) !important;
        background: #ffffff;
        overflow: hidden;
        max-width: 450px;
        width: 100%;
    }
    .two-factor-icon-badge {
        width: 52px;
        height: 52px;
        margin: 0 auto 10px;
        border-radius: 50%;
        background: #e8f3fb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #005dab;
        font-size: 24px;
        box-shadow: 0 2px 8px rgba(0, 93, 171, 0.12);
    }
    .otp-input {
        letter-spacing: 8px !important;
        font-size: 22px !important;
        font-weight: 700 !important;
        text-align: center !important;
        padding: 0.35rem 0.75rem !important;
        border-radius: 8px !important;
        border: 2px solid #cbd5e1 !important;
        font-family: 'Courier New', Courier, monospace !important;
        height: 48px !important;
        max-width: 260px !important;
        margin: 0 auto !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }
    .otp-input:focus {
        border-color: #005dab !important;
        box-shadow: 0 0 0 3px rgba(0, 93, 171, 0.15) !important;
        outline: none !important;
    }
    .security-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 12px;
    }
</style>
@endpush

@section('content')
<div class="ps-home__content maininnerpage container px-2 py-2 py-md-3">
    <div class="card two-factor-card mx-auto my-2">
        <!-- Top Accent Bar -->
        <div style="height: 4px; background: linear-gradient(90deg, #005dab, #0082cc);"></div>

        <div class="card-body p-3 p-sm-4">
            <!-- Standard Header with Shield Icon, Title and Subtitle -->
            <div class="text-center mb-3">
                <div class="two-factor-icon-badge">
                    <i class="icon-shield-alt"></i>
                </div>
                <h2 class="font-weight-bold mb-1" style="font-size: 21px; color: #1e293b;">
                    Two-Factor Authentication
                </h2>
                <p class="text-muted mb-2" style="font-size: 13px; line-height: 1.45;">
                    To protect your staff account, please verify your identity.<br>
                    A 6-digit verification code has been dispatched to:
                </p>
                <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill" style="background: #f0f7fc; border: 1px solid #bae6fd;">
                    <i class="icon-envelope mr-2 text-primary" style="font-size: 13px;"></i>
                    <strong class="text-dark font-weight-bold" style="font-size: 14px;">{{ $maskedEmail }}</strong>
                </div>
            </div>

            <!-- Standard Details Information Strip -->
            <div class="security-info-box mb-3">
                <div class="d-flex justify-content-between align-items-center text-muted">
                    <span><i class="icon-user mr-1 text-primary"></i> <strong>Portal:</strong> Staff Admin</span>
                    <span><i class="icon-clock mr-1 text-primary"></i> <strong>Validity:</strong> 10 Minutes</span>
                </div>
            </div>

            <div id="alertContainer">
                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
                        <i class="icon-check-circle mr-1"></i>{{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
                        <i class="icon-exclamation-triangle mr-1"></i>{{ session('error') }}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif
            </div>

            <!-- OTP Verification Form -->
            <form id="verifyOtpForm" action="{{ route('admin.2fa.verify') }}" method="POST">
                @csrf
                <div class="form-group mb-2 text-center">
                    <label for="code" class="font-weight-semibold text-dark mb-2" style="font-size: 13px;">
                        Enter 6-Digit Verification Code
                    </label>
                    <input type="text"
                           class="form-control otp-input @error('code') is-invalid @enderror"
                           id="code"
                           name="code"
                           placeholder="••••••"
                           maxlength="6"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           autocomplete="one-time-code"
                           required>
                </div>

                <button type="submit"
                        id="btnVerify"
                        class="btn btn-primary btn-block font-weight-bold py-2 mt-3"
                        style="background-color: #005dab; border-color: #005dab; border-radius: 8px; font-size: 14px; height: 42px;">
                    <i class="icon-shield-check mr-1"></i> Verify &amp; Sign In
                </button>
            </form>

            <!-- Resend & Back to Login Footer -->
            <div class="d-flex justify-content-between align-items-center mt-3 pt-2.5 border-top" style="border-color: #f1f5f9 !important;">
                <a href="{{ url('/admin/login') }}" class="text-muted small text-decoration-none">
                    <i class="icon-arrow-left mr-1"></i> Back to Login
                </a>
                <div>
                    <button type="button"
                            id="btnResend"
                            class="btn btn-link p-0 text-decoration-none font-weight-semibold"
                            style="color: #005dab; font-size: 12.5px;"
                            onclick="handleResendCode()">
                        <span id="resendSpinner" class="spinner-border spinner-border-sm mr-1 d-none" role="status"></span>
                        <i id="resendIcon" class="icon-sync mr-1"></i>
                        <span id="resendText">Resend Code</span>
                    </button>
                    <span id="cooldownTimer" class="text-muted small d-none ml-1">
                        (wait <strong id="countdownSeconds">60</strong>s)
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var cooldownRemaining = {{ !empty($hasCooldown) ? 60 : 0 }};
    var timerInterval = null;

    function startCooldown(seconds) {
        cooldownRemaining = seconds;
        var btn = $('#btnResend');
        var timerBox = $('#cooldownTimer');
        var secSpan = $('#countdownSeconds');

        btn.prop('disabled', true);
        timerBox.removeClass('d-none');
        secSpan.text(cooldownRemaining);

        if (timerInterval) clearInterval(timerInterval);

        timerInterval = setInterval(function() {
            cooldownRemaining--;
            secSpan.text(cooldownRemaining);

            if (cooldownRemaining <= 0) {
                clearInterval(timerInterval);
                timerInterval = null;
                btn.prop('disabled', false);
                timerBox.addClass('d-none');
            }
        }, 1000);
    }

    if (cooldownRemaining > 0) {
        startCooldown(cooldownRemaining);
    }

    function showAlert(type, message) {
        var icon = type === 'success' ? 'icon-check-circle' : 'icon-exclamation-triangle';
        var html = '<div class="alert alert-' + type + ' alert-dismissible fade show py-2 px-3 small" role="alert">' +
                   '<i class="' + icon + ' mr-2"></i>' + message +
                   '<button type="button" class="close" data-dismiss="alert">&times;</button>' +
                   '</div>';
        $('#alertContainer').html(html);
    }

    function handleResendCode() {
        var btn = $('#btnResend');
        var spinner = $('#resendSpinner');
        var icon = $('#resendIcon');
        var text = $('#resendText');

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        icon.addClass('d-none');
        text.text('Sending...');

        $.ajax({
            url: "{{ route('admin.2fa.resend') }}",
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            success: function(response) {
                spinner.addClass('d-none');
                icon.removeClass('d-none');
                text.text('Resend Code');
                showAlert('success', response.message || 'A new verification code has been dispatched.');
                startCooldown(response.cooldown || 60);
            },
            error: function(xhr) {
                spinner.addClass('d-none');
                icon.removeClass('d-none');
                text.text('Resend Code');
                btn.prop('disabled', false);

                var msg = 'Failed to resend verification code. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                showAlert('danger', msg);
            }
        });
    }

    // Auto-submit when exactly 6 numeric digits are entered
    var codeInput = document.getElementById('code');
    if (codeInput) {
        codeInput.addEventListener('input', function(e) {
            var val = e.target.value.replace(/[^0-9]/g, '');
            if (val !== e.target.value) {
                e.target.value = val;
            }
            if (val.length === 6) {
                $('#btnVerify').prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1" role="status"></span> Verifying...');
                document.getElementById('verifyOtpForm').submit();
            }
        });
    }
</script>
@endpush
