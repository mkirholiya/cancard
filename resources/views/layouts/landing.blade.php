<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cancard Inc. | Healthcare & Industrial Solutions')</title>
    <meta name="description" content="@yield('description', 'Cancard Inc. delivers advanced healthcare and industrial solutions across North America.')">
    @hasSection('metakeywords')
        <meta name="keywords" content="@yield('metakeywords')">
    @endif
    <link rel="canonical" href="{{ rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/') }}" />
    @yield('robots')


    <link href="{{ asset('assets/images/icons/favicon.ico') }}" rel="apple-touch-icon-precomposed">
    <link href="{{ asset('assets/images/icons/favicon.ico') }}" rel="shortcut icon" type="image/png">

    <!-- Match the main website typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Microsoft Clarity -->
    @if(request()->getHost() == 'cancard.com')
        <script type="text/javascript">
            (function(c,l,a,r,i,t,y){
                c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
                t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
                y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
            })(window, document, "clarity", "script", "vesdlyd4tv");
        </script>
    @endif

    <!-- Google Analytics -->
    @if(request()->getHost() == 'cancard.com')
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-L3WPDVKZH3"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-L3WPDVKZH3');
            @stack('gtag_config')
        </script>
        @stack('gtag_events')
    @endif

    <style>
        html { scroll-behavior: smooth; }
        body { margin: 0; background: #FFFFFF; font-family: 'Inter', system-ui, -apple-system, sans-serif; color: #0B2545; }
        a { color: #0E6E6D; }
        a:hover { color: #0B2545; }
        h1, h2, h3 { font-family: 'Poppins', 'Inter', sans-serif; }
        input, select, textarea { font-family: 'Inter', system-ui, -apple-system, sans-serif; font-size: 15px; color: #0B2545; }
        input:focus, select:focus, textarea:focus { outline: 2px solid #0E7C7B; outline-offset: 1px; border-color: #0E7C7B; }
        .mbar { display: none; }
        .landing-logo { position: relative; display: inline-flex; }
        .landing-santa-hat { position: absolute;
            top: 5px;
            right: -8px;
            width: 24px;
            height: auto;
            transform: rotate(5deg);
            pointer-events: none;
        }
        .lp-alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; border-radius: 8px; padding: 12px 14px; font-size: 14px; line-height: 1.5; }
        .lp-alert-error ul { margin: 4px 0 0; padding-left: 18px; }
        .invalid-feedback, .error-help-block { display: block; color: #DC2626; font-size: 12.5px; font-weight: 400; margin-top: 2px; line-height: 1.4; }
        .is-invalid { border-color: #DC2626 !important; }
        .is-valid { border-color: #0E7C7B !important; }
        @media (max-width: 700px) {
            .mbar { display: flex; }
            .hdr-phone { display: none !important; }
            .pgwrap { padding-bottom: 76px; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="pgwrap" style="width:100%;min-height:100vh;box-sizing:border-box;background:#FFFFFF">

        <!-- Landing Page Header -->
        <header style="background:#FFFFFF;border-bottom:1px solid #E3EAF0">
            <div style="max-width:1200px;margin:0 auto;padding:12px 20px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px">
                <a href="{{ route('homepage') }}" class="landing-logo" aria-label="Cancard Home">
                    <img src="{{ asset('frontend/img/lp/carebooth/cancard-logo.png') }}" alt="Cancard" style="height:clamp(30px, 5vw, 38px);width:auto;display:block">
                    <img src="{{ asset('assets/images/santa/hat.png') }}" class="landing-santa-hat" alt="" aria-hidden="true">
                </a>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:16px">
                    <a href="tel:8559491110" class="hdr-phone" style="text-decoration:none;font-weight:600;font-size:15px;color:#0B2545">Call 855-949-1110</a>
                    <a href="@yield('header_cta_href', '#quote')" style="text-decoration:none;background:#0E7C7B;color:#FFFFFF;font-weight:600;font-size:15px;padding:12px 20px;border-radius:8px;min-height:44px;box-sizing:border-box;display:inline-flex;align-items:center">@yield('header_cta_text', 'Get a Quote')</a>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Landing Page Footer -->
        <footer style="background:#0B2545">
            <div style="max-width:1200px;margin:0 auto;padding:28px 24px;display:flex;flex-wrap:wrap;gap:12px 24px;justify-content:space-between;font-size:14px;color:#C9D6E2">
                <span style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                    <img src="{{ asset('frontend/img/lp/carebooth/cancard-logo-white.png') }}" alt="Cancard" style="height:30px;width:auto;display:block">
                    © Cancard Inc. · New York, NY
                </span>
                <span>
                    <a href="{{ route('privacypolicy') }}" style="color:#C9D6E2">Privacy Policy</a> ·
                    <a href="{{ route('termsandconditions') }}" style="color:#C9D6E2">Terms &amp; Conditions</a>
                </span>
            </div>
        </footer>

        <!-- Mobile Sticky Contact Bar -->
        <nav class="mbar" aria-label="Quick contact" style="position:fixed;left:0;right:0;bottom:0;z-index:50;gap:10px;padding:10px 12px;background:#FFFFFF;border-top:1px solid #D5E0E8;box-shadow:0 -6px 18px rgba(11,37,69,0.08)">
            <a href="tel:8559491110" style="flex:1 1 0;text-decoration:none;border:1.5px solid #0B2545;color:#0B2545;font-weight:600;font-size:16px;min-height:48px;border-radius:8px;box-sizing:border-box;display:flex;align-items:center;justify-content:center">Call Now</a>
            <a href="@yield('header_cta_href', '#quote')" style="flex:1.4 1 0;text-decoration:none;background:#0E7C7B;color:#FFFFFF;font-weight:600;font-size:16px;min-height:48px;border-radius:8px;box-sizing:border-box;display:flex;align-items:center;justify-content:center">@yield('header_cta_text', 'Get a Quote')</a>
        </nav>
    </div>

    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('frontend/js/sweetalert2@11.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js') }}"></script>
    <script>
        window.Swaltoastr = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: function (toast) {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
        window.toastr = {
            show: function (type, text) {
                return Swaltoastr.fire({ icon: type, html: text });
            },
            success: function (text) { return this.show('success', text); },
            error: function (text) { return this.show('error', text); },
            warning: function (text) { return this.show('warning', text); },
            info: function (text) { return this.show('info', text); }
        };
    </script>
    @stack('scripts')
</body>
</html>
