@extends('layouts.frontend')

@section('title', 'Set Your Password — Cancard Inc')
@section('description', 'Initial Password Reset for Cancard Admin Portal')

@push('styles')
<style>
    .reset-pwd-card {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.06), 0 2px 6px -1px rgba(0, 0, 0, 0.03) !important;
        background: #ffffff;
        overflow: hidden;
        max-width: 480px;
        width: 100%;
    }
    .reset-pwd-badge {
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
    .security-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 12px;
    }
    .btn-submit-reset {
        background-color: #005dab !important;
        border-color: #005dab !important;
        color: #ffffff !important;
        font-weight: 600 !important;
        border-radius: 8px !important;
        height: 44px !important;
        transition: all 0.2s ease !important;
    }
    .btn-submit-reset:hover {
        background-color: #004d8c !important;
        border-color: #004d8c !important;
    }
</style>
@endpush

@section('content')
<div class="ps-home__content maininnerpage container px-2 py-4">
    <div class="card reset-pwd-card mx-auto my-3">
        <!-- Top Accent Bar -->
        <div style="height: 4px; background: linear-gradient(90deg, #005dab, #0082cc);"></div>

        <div class="card-body p-3 p-sm-4">
            <div class="text-center mb-3">
                <div class="reset-pwd-badge">
                    <i class="icon-lock"></i>
                </div>
                <h2 class="font-weight-bold mb-1" style="font-size: 21px; color: #1e293b;">
                    Set Your Password
                </h2>
                <p class="text-muted mb-2" style="font-size: 13px; line-height: 1.45;">
                    Welcome to the Cancard Admin Portal.<br>
                    For your account security, you must set a new password before continuing.
                </p>
                <div class="d-inline-flex align-items-center px-3 py-1 rounded-pill" style="background: #f0f7fc; border: 1px solid #bae6fd;">
                    <i class="icon-user mr-2 text-primary" style="font-size: 13px;"></i>
                    <strong class="text-dark font-weight-bold" style="font-size: 13px;">{{ $admin->email }}</strong>
                </div>
            </div>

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

            <form action="{{ route('admin.password.must_reset.update') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="new_password" class="font-weight-bold small text-dark mb-1">New Password</label>
                    <input type="password" name="password" id="new_password" class="form-control" required placeholder="Enter new password" style="border-radius: 8px;">
                </div>

                <div class="form-group mb-3">
                    <label for="password_confirmation" class="font-weight-bold small text-dark mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Confirm new password" style="border-radius: 8px;">
                </div>

                <div class="security-info-box mb-3 text-muted">
                    <p class="mb-1 font-weight-bold text-dark"><i class="icon-shield-alt mr-1 text-primary"></i> Password Requirements:</p>
                    <ul class="mb-0 pl-3" style="font-size: 11.5px; line-height: 1.5;">
                        <li>At least 8 characters in length</li>
                        <li>At least one uppercase letter (A-Z) and one lowercase (a-z)</li>
                        <li>At least one number (0-9)</li>
                        <li>At least one special character (@$!%*#?&)</li>
                    </ul>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-submit-reset">
                    <i class="icon-check-circle mr-1"></i> Update Password &amp; Continue
                </button>
            </form>

            <div class="text-center mt-3 pt-2 border-top">
                <a href="{{ route('admin.logout') }}" class="text-muted small">
                    <i class="icon-sign-out-alt mr-1"></i> Sign out and continue later
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

