<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Admin sign in | {{ env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Cancard administration sign in" />
    <link rel="shortcut icon" href="{{ asset('frontend/img/favicon.ico') }}">

    <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/libs/toastr/build/toastr.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .admin-login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: linear-gradient(145deg, #f0f4fb 0%, #e8eef8 45%, #dce6f5 100%);
        }
        .admin-login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 2rem rgba(18, 38, 63, 0.08), 0 0 1px rgba(18, 38, 63, 0.06);
            overflow: hidden;
        }
        .admin-login-card .card-header-brand {
            padding: 2rem 1.75rem 1.75rem;
            text-align: center;
            border: none;
        }
        .admin-login-card .brand-logo-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .admin-login-card .brand-logo-wrap img {
            max-height: 40px;
            width: auto;
            max-width: 220px;
            object-fit: contain;
            vertical-align: middle;
        }
        .admin-login-card .brand-title {
            font-size: 1.25rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            margin: 0;
        }
        .admin-login-card .brand-sub {
            font-size: 0.875rem;
            margin: 0.35rem 0 0;
        }
        .admin-login-card .card-body {
            padding: 1.75rem 1.75rem 1.5rem;
        }
        .admin-login-card .form-label {
            font-weight: 600;
            font-size: 0.8125rem;
            color: #495057;
            margin-bottom: 0.4rem;
        }
        .admin-login-card .input-group-text {
            background: #f8f9fa;
            border-color: #e9ecef;
            color: #74788d;
        }
        .admin-login-card .form-control {
            border-color: #e9ecef;
        }
        .admin-login-card .form-control:focus {
            border-color: #a6b7f7;
            box-shadow: 0 0 0 0.2rem rgba(85, 110, 230, 0.15);
        }
        .admin-login-card .btn-toggle-password {
            border-color: #e9ecef;
            background: #f8f9fa;
            color: #74788d;
        }
        .admin-login-card .btn-toggle-password:hover {
            background: #eef1f5;
            color: #556ee6;
        }
        .admin-login-card .btn-primary {
            padding: 0.65rem 1rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }
        .admin-login-card .form-check-label {
            font-size: 0.875rem;
            color: #495057;
        }
        .admin-login-footer {
            text-align: center;
            border-top: 1px solid #f1f3f5;
            margin: 0 -1.75rem;
            padding-top: 1rem;
        }
        .admin-login-footer a {
            font-size: 0.875rem;
        }
    </style>
</head>

<body class="admin-login-body">
    <div class="admin-login-page">
        <div class="card admin-login-card">
            <div class="card-header-brand bg-light">
                <div class="brand-logo-wrap">
                    <img src="{{ asset('frontend/img/cancard-logo.png') }}" alt="Cancard">
                </div>
                <p class="brand-sub">Sign in with your staff account</p>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger small mb-3 py-2" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success small mb-3 py-2" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form id="admin-login-form" method="POST" action="{{ route('admin.login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="email">{{ __('Email') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="icon-mdi-email-outline"></i></span>
                            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}"
                                   required autofocus autocomplete="username" placeholder="you@company.com">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">{{ __('Password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="icon-mdi-lock-outline"></i></span>
                            <input id="password" class="form-control" type="password" name="password" required
                                   autocomplete="current-password" placeholder="••••••••" aria-label="Password">
                            <button class="btn btn-toggle-password" type="button" id="admin-password-toggle"
                                    aria-label="Show password">
                                <i class="icon-mdi-eye-outline"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember_me" value="1">
                            <label class="form-check-label" for="remember_me">{{ __('Remember me') }}</label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" id="admin-login-submit" class="btn btn-primary waves-effect waves-light">
                            {{ __('Sign in') }}
                        </button>
                    </div>
                </form>

                <div class="admin-login-footer">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-muted text-decoration-none">
                            <i class="icon-mdi-lock-reset me-1"></i>{{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('backend/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/app.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/toastr/build/toastr.min.js') }}"></script>
    <script>
        const AdminLoginPage = {
            init() {
                toastr.options = {
                    closeButton: true,
                    progressBar: true,
                    positionClass: 'toast-top-right',
                    timeOut: 5000
                };

                const $pass = $('#password');
                const $toggle = $('#admin-password-toggle');
                $toggle.on('click', function () {
                    const isPwd = $pass.attr('type') === 'password';
                    $pass.attr('type', isPwd ? 'text' : 'password');
                    $(this).find('i').attr('class', isPwd ? 'icon-mdi-eye-off-outline' : 'icon-mdi-eye-outline');
                });

                const $submit = $('#admin-login-submit');
                const submitLabel = $submit.text();
                const signingInText = {!! json_encode(__('Signing in…')) !!};

                $('#admin-login-form').on('submit', function (e) {
                    e.preventDefault();
                    const $form = $(this);
                    const url = $form.attr('action');
                    $submit.prop('disabled', true).text(signingInText);

                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: $form.serialize(),
                        dataType: 'json',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                        .done(function (res) {
                            if (res && res.success) {
                                if (res.message) {
                                    toastr.success(res.message);
                                }
                                if (res.redirect) {
                                    window.location.href = res.redirect;
                                } else {
                                    window.location.reload();
                                }
                            } else if (res && res.message) {
                                toastr.error(res.message);
                            }
                        })
                        .fail(function (xhr) {
                            const j = xhr.responseJSON;
                            if (j && j.success === false && j.message) {
                                toastr.error(j.message);
                                return;
                            }
                            if (xhr.status === 422 && j) {
                                if (j.errors && typeof j.errors === 'object') {
                                    Object.keys(j.errors).forEach(function (k) {
                                        const arr = j.errors[k];
                                        if (Array.isArray(arr)) {
                                            arr.forEach(function (m) {
                                                toastr.error(m);
                                            });
                                        }
                                    });
                                    return;
                                }
                                if (j.message) {
                                    toastr.error(j.message);
                                    return;
                                }
                            }
                            if (xhr.status === 419) {
                                toastr.error('Session expired. Please refresh the page and try again.');
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                                return;
                            }
                            toastr.error('Something went wrong. Please try again.');
                        })
                        .always(function () {
                            $submit.prop('disabled', false).text(submitLabel);
                        });
                });
            }
        };
        $(function () {
            AdminLoginPage.init();
        });
    </script>
</body>
</html>
