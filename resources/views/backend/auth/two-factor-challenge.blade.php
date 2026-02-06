<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Two-Factor Authentication - Cancard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('backend/assets/images/favicon.ico') }}">

    <!-- Bootstrap Css -->
    <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="{{ asset('backend/assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body>
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden">
                        <div class="bg-primary bg-soft">
                            <div class="row">
                                <div class="col-12">
                                    <div class="auth-logo">
                                        <a href="index.php" class="auth-logo-light">
                                            <div class="avatar-md profile-user-wid mb-4">
                                                <span class="avatar-title rounded-circle bg-light">
                                                    <img src="{{ asset('backend/assets/images/logo-light.svg') }}" alt="" class="rounded-circle" height="34">
                                                </span>
                                            </div>
                                        </a>

                                        <a href="index.php" class="auth-logo-dark">
                                            <div class="avatar-md profile-user-wid mb-4">
                                                <span class="avatar-title rounded-circle bg-light">
                                                    <img src="{{ asset('backend/assets/images/logo.svg') }}" alt="" class="rounded-circle" height="34">
                                                </span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="p-2">
                                @if (session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="text-center mb-4">
                                    <i class="fas fa-mobile-alt text-primary" style="font-size: 3rem;"></i>
                                    <h5 class="mt-3">Enter Your Authentication Code</h5>
                                    <p class="text-muted">Open your authenticator app and enter the 6-digit code.</p>
                                </div>

                                <form action="{{ route('admin.2fa.verify') }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="code" class="form-label">Authentication Code</label>
                                        <input type="text" class="form-control text-center" id="code" name="code"
                                               placeholder="Enter 6-digit code" maxlength="6" required autofocus>
                                    </div>

                                    <div class="mt-3 d-grid">
                                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                                            Verify and Login
                                        </button>
                                    </div>
                                </form>

                                <div class="mt-4 text-center">
                                    <a href="{{ url('/admin/login') }}" class="text-muted">
                                        <i class="mdi mdi-arrow-left me-1"></i> Back to Login
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('backend/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Auto-focus and auto-submit when 6 digits entered
        document.getElementById('code').addEventListener('input', function(e) {
            if (e.target.value.length === 6) {
                e.target.form.submit();
            }
        });
    </script>
</body>
</html>
