@extends('layouts.frontend')
@section('title', 'Sign In — Cancard Inc')
@section('description', 'Sign in to your Cancard account to manage orders, tracking, and quotations.')

@push('styles')
    <style>
        .login-card {
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.06), 0 2px 6px -1px rgba(0, 0, 0, 0.03) !important;
            border-radius: 12px !important;
            background: #ffffff;
            max-width: 440px;
        }

        .login-icon-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #e0f2fe;
            color: #0284c7;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .form-control-sm {
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
            font-weight: 500 !important;
            height: 36px !important;
            font-size: 13.5px !important;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out !important;
        }

        .form-control-sm:focus {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.18) !important;
            outline: none !important;
        }

        .input-group-prepend .input-group-text {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
            height: 36px;
            border-top-left-radius: 6px;
            border-bottom-left-radius: 6px;
            font-size: 13px;
            padding: 0 10px;
        }

        .password-eye .input-group-text {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #64748b !important;
            cursor: pointer;
            transition: all 0.15s ease-in-out !important;
            border-top-right-radius: 6px !important;
            border-bottom-right-radius: 6px !important;
            height: 36px;
            padding: 0 10px;
        }

        .password-eye:hover .input-group-text {
            color: #0284c7 !important;
            background-color: #e0f2fe !important;
            border-color: #0284c7 !important;
        }

        .btn-primary-saas {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.25) !important;
            transition: all 0.2s ease-in-out !important;
            height: 38px;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-primary-saas:hover {
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 6px 14px rgba(2, 132, 199, 0.35) !important;
            color: #ffffff !important;
        }

        .custom-control-label {
            font-size: 12.5px;
            color: #475569;
            cursor: pointer;
            line-height: 1.4;
        }

        .custom-control-label::before,
        .custom-control-label::after {
            top: 2px !important;
        }

        .custom-control-input:checked~.custom-control-label::before {
            background-color: #0284c7 !important;
            border-color: #0284c7 !important;
        }
    </style>
@endpush

@section('content')
    <div class="ps-home__content maininnerpage container px-2 py-3 py-md-4">
        <div class="login-card mx-auto p-4 p-sm-4 my-2">
            <!-- Header -->
            <div class="text-center mb-3">
                <h3 class="font-weight-bold text-dark mb-1 d-flex align-items-center justify-content-center" style="font-size: 1.35rem;">
                    <span class="login-icon-badge"><i class="icon-lock"></i></span>
                    <span>Sign In</span>
                </h3>
                <p class="text-muted small mb-0">Enter your credentials to access your account</p>
            </div>

            <!-- Flash & Session Alerts -->
            @if (Session::has('success'))
                <div class="alert alert-success d-flex align-items-center rounded border-0 p-2 mb-3 small shadow-sm" style="background-color: #ecfdf5; border-left: 3px solid #10b981 !important;">
                    <i class="icon-check-circle text-success mr-2" style="font-size: 16px;"></i>
                    <span class="text-dark">{{ Session::get('success') }}</span>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-info d-flex align-items-center rounded border-0 p-2 mb-3 small shadow-sm" style="background-color: #eff6ff; border-left: 3px solid #3b82f6 !important;">
                    <i class="icon-info-circle text-primary mr-2" style="font-size: 16px;"></i>
                    <span class="text-muted">{{ session('status') }}</span>
                </div>
            @endif

            @if (session()->has('notification'))
                <div class="alert alert-warning d-flex align-items-center rounded border-0 p-2 mb-3 small shadow-sm" style="background-color: #fffbeb; border-left: 3px solid #f59e0b !important;">
                    <i class="icon-exclamation-triangle text-warning mr-2" style="font-size: 16px;"></i>
                    <span class="small">{!! session('notification') !!}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded border-0 p-2 mb-3 small shadow-sm" style="background-color: #fef2f2; border-left: 3px solid #ef4444 !important;">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="customer-login-form" method="POST" action="{{ route('customlogin') }}" novalidate>
                @csrf

                <!-- Email / Customer ID -->
                <div class="form-group mb-2">
                    <label for="email" class="font-weight-bold text-dark mb-1 small">
                        Email Address or Customer ID*
                    </label>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="icon-user"></i></span>
                        </div>
                        <input type="text"
                               class="form-control form-control-sm text-dark @error('email') is-invalid @enderror"
                               name="email"
                               id="email"
                               value="{{ old('email') }}"
                               placeholder="name@company.com or CID-12345"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="font-weight-bold text-dark mb-0 small">
                            Password*
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small font-weight-bold text-primary">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="icon-lock"></i></span>
                        </div>
                        <input type="password"
                               class="form-control form-control-sm text-dark @error('password') is-invalid @enderror"
                               name="password"
                               id="password"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               required>
                        <div class="input-group-append password-eye">
                            <span class="input-group-text"><i class="icon-eye-slash"></i></span>
                        </div>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me Checkbox -->
                <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="remember_me" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="remember_me">
                            Remember me
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary-saas btn-block font-weight-bold shadow-sm d-flex align-items-center justify-content-center" id="login-submit-btn">
                    <span>Sign In</span> <i class="icon-arrow-right ml-2"></i>
                </button>

                <!-- Footer Registration Link -->
                @if (Route::has('register'))
                    <div class="text-center pt-2 mt-3 border-top">
                        <span class="text-muted small">Don't have an account?</span>
                        <a href="{{ route('register') }}" class="font-weight-bold text-primary ml-1 small">
                            Register now
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const CustomerLogin = {
    init() {
        this.bindPasswordEye();
        this.bindForm();
    },

    bindPasswordEye() {
        $(document).on('click', '.password-eye', function () {
            const $input = $(this).closest('.input-group').find('input');
            const $icon = $(this).find('i');
            const isPassword = $input.attr('type') === 'password';

            $input.attr('type', isPassword ? 'text' : 'password');
            $icon.toggleClass('icon-eye-slash', !isPassword).toggleClass('icon-eye', isPassword);
        });
    },

    bindForm() {
        $('#customer-login-form').on('submit', function (e) {
            e.preventDefault();
            const $form = $(this);
            const $btn = $('#login-submit-btn');
            const originalHtml = $btn.html();

            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Signing in...');

            const ordersUrl = @json(route('orders'));

            $.ajax({
                url: $form.attr('action'),
                method: 'POST',
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'application/json',
                },
                data: $form.serialize(),
            })
            .done(function (response) {
                if (response.success) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(response.message || 'You have signed in successfully.');
                    }
                    setTimeout(() => {
                        window.location.href = response.redirect_url || ordersUrl;
                    }, 800);
                } else {
                    if (typeof toastr !== 'undefined') {
                        toastr.error(response.message || 'Sign in failed.');
                    }
                    $btn.prop('disabled', false).html(originalHtml);
                }
            })
            .fail(function (xhr) {
                let msg = 'Invalid credentials. Please try again.';
                if (xhr.responseJSON) {
                    if (xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON.errors) {
                        const errs = xhr.responseJSON.errors;
                        const key = Object.keys(errs)[0];
                        if (key && errs[key] && errs[key][0]) {
                            msg = errs[key][0];
                        }
                    }
                }
                if (typeof toastr !== 'undefined') {
                    if (xhr.responseJSON && xhr.responseJSON.pending_approval) {
                        toastr.info(msg);
                    } else {
                        toastr.error(msg);
                    }
                }
                $btn.prop('disabled', false).html(originalHtml);
            });
        });
    },
};

$(() => CustomerLogin.init());
</script>
@endpush
