<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>@yield('title') | {{ env('APP_NAME') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('frontend/img/favicon.ico') }}">
    <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/icomoon/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .admin-login-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; background: linear-gradient(145deg, #f0f4fb 0%, #e8eef8 45%, #dce6f5 100%); }
        .admin-login-card { width: 100%; max-width: 420px; border: none; border-radius: 1rem; box-shadow: 0 0.5rem 2rem rgba(18, 38, 63, 0.08); overflow: hidden; }
        .admin-login-card .card-header-brand { padding: 2rem 1.75rem 1.75rem; text-align: center; border: none; }
        .admin-login-card .brand-logo-wrap img { max-height: 40px; width: auto; max-width: 220px; }
        .admin-login-card .brand-sub { font-size: 0.875rem; margin: 0.35rem 0 0; }
        .admin-login-card .card-body { padding: 1.75rem; }
        .admin-login-card .form-label { font-weight: 600; font-size: 0.8125rem; color: #495057; }
        .admin-login-card .btn-primary { padding: 0.65rem 1rem; font-weight: 600; border-radius: 0.5rem; }
    </style>
</head>
<body>
<div class="admin-login-page">
    <div class="card admin-login-card">
        <div class="card-header-brand bg-light">
            <div class="brand-logo-wrap"><img src="{{ asset('frontend/img/cancard-logo.png') }}" alt="Cancard"></div>
            <p class="brand-sub">@yield('subtitle')</p>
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
                <div class="alert alert-success small mb-3 py-2" role="alert">{{ session('status') }}</div>
            @endif

            @yield('content')

            <div class="text-center mt-3">
                <a href="{{ url('admin/login') }}" class="text-muted text-decoration-none small">Back to sign in</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

