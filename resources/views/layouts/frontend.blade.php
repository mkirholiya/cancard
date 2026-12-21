<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="customer-auth" content="{{ auth()->check() ? '1' : '0' }}">
    <title>@yield('title', 'Cancard Inc. | Healthcare & Industrial Solutions')</title>
    @if(isset($categorydetail))
<meta name="description" content="{{ $categorydetail->metadescription ?: 'Cancard Inc. delivers advanced healthcare and industrial solutions, including medical carts and workstations designed for safety, mobility, and performance.' }}">
    @elseif(isset($productdetails))
<meta name="description" content="{{ $productdetails->metadescription ?: 'Cancard Inc. delivers advanced healthcare and industrial solutions, including medical carts and workstations designed for safety, mobility, and performance.' }}">
    @else
<meta name="description" content="@yield('description', 'Cancard Inc. delivers advanced healthcare and industrial solutions, including medical carts and workstations designed for safety, mobility, and performance.')">
    @endif
<meta name="keywords" content="@yield('metakeywords', '')">

    @if(isset($categorydetail))
<meta property="og:title" content="{{ $categorydetail->metatitle ?: $categorydetail->name }}">
    <meta property="og:description" content="{{ $categorydetail->metadescription ?: 'Delivering AI-powered healthcare, industrial, and medical solutions across North America.' }}">
    <meta property="og:image" content="@if(View::hasSection('banner_image') && !empty(trim($__env->yieldContent('banner_image'))))@yield('banner_image')@else{{ asset('frontend/img/cancard-logo.png') }}@endif">
    <meta property="og:url" content="{{ url()->current() }}">
    @elseif(isset($productdetails))
<meta property="og:title" content="{{ $productdetails->metatitle ?: $productdetails->productname }}">
    <meta property="og:description" content="{{ $productdetails->metadescription ?: 'Delivering AI-powered healthcare, industrial, and medical solutions across North America.' }}">
    <meta property="og:image" content="@if(View::hasSection('banner_image') && !empty(trim($__env->yieldContent('banner_image'))))@yield('banner_image')@else{{ asset('frontend/img/cancard-logo.png') }}@endif">
    <meta property="og:url" content="{{ route('productdetail', $productdetails->slug) }}">
    @else
<meta property="og:title" content="Cancard Inc. - Innovative Healthcare Solutions">
    <meta property="og:description" content="Delivering AI-powered healthcare, industrial, and medical solutions across North America.">
    <meta property="og:image" content="{{ asset('frontend/img/cancard-logo.png') }}">
    <meta property="og:url" content="https://www.cancard.com">
    @endif
<meta property="og:type" content="website">
    <meta property="og:site_name" content="Cancard Inc.">
    <link rel="canonical" href="{{ rtrim(config('app.url'), '/') . '/' . ltrim(request()->path(), '/') }}" />
    {{-- if subdomain is staging2.cancard.com --}}
    @if(request()->getHost() == 'staging2.cancard.com')
        <meta name="robots" content="noindex, nofollow">
    @endif

    @yield('robots')

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Cancard Inc.",
            "url": "https://www.cancard.com",
            "logo": "https://cancard.com/frontend/img/cancard-logo.png",
            "description": "Cancard Inc. delivers innovative healthcare, industrial, and AI solutions across North America.",
            "sameAs": [
                "https://www.linkedin.com/company/cancard-inc",
                "https://www.facebook.com/Cancard-Inc-109653311606794"
            ]
        }
    </script>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Cancard Inc.",
            "url": "https://www.cancard.com",
            "potentialAction": {
                "@type": "SearchAction",
                "target": "https://www.cancard.com/search?q={search_term_string}",
                "query-input": "required name=search_term_string"
            }
        }
    </script>

    @yield('sharingmetatag')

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



    <!-- Preload critical fonts to break the request chain and improve loading speed -->
    <link rel="preload" href="{{ asset('assets/icomoon/fonts/icomoon.woff?ulj8of') }}" as="font" type="font/woff" crossorigin>

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/icomoon/style.css') }}" rel="stylesheet">
    <link href="{{ mix('css/main.css') }}" rel="stylesheet">
    <link href="{{ mix('css/custom.css') }}" rel="stylesheet">
    <link href="{{ mix('css/currency.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/images/icons/favicon.ico') }}" rel="apple-touch-icon-precomposed">
    <link href="{{ asset('assets/images/icons/favicon.ico') }}" rel="shortcut icon" type="image/png">

    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/js/sweetalert2@11.js') }}"></script>
    <script src="{{ mix('js/script.js') }}"></script>
    <script type="text/javascript" src="{{ asset('vendor/jsvalidation/js/jsvalidation.min.js')}}"></script>
    @stack('styles')
    @stack('markup')
    <style>
        .santa-hat {
            max-width: 33px;
            position: absolute;
            top: 2px;
            right: -10px;
            transform: rotate(5deg);
            height: auto;
            pointer-events: none;
        }

        /* Frontend Common Responsive Breakpoints: Reduce side container space */
        @media (min-width: 1200px) {
            .container {
                max-width: 1180px;
            }
        }
        @media (min-width: 1280px) {
            .container {
                max-width: 1240px;
            }
        }
        @media (min-width: 1366px) {
            .container {
                max-width: 1320px;
            }
        }
        @media (min-width: 1440px) {
            .container {
                max-width: 1390px;
            }
        }
        @media (min-width: 1536px) {
            .container {
                max-width: 1470px;
            }
        }
        @media (min-width: 1600px) {
            .container {
                max-width: 1540px;
            }
        }
        @media (min-width: 1920px) {
            .container {
                max-width: 1680px;
            }
        }

        .icon-phone {
            display: inline-block;
            transform: scaleX(-1);
        }

        /* User account blocks: Ensure right content takes full column width */
        .myaccount-content-block .right-con {
            width: 100% !important;
            max-width: 100% !important;
        }

        .desktop-header .main-logo {
            width: 200px !important;
            max-width: 200px !important;
            height: auto !important;
            flex-shrink: 0 !important;
        }
        .header-contact-widget {
            gap: 10px !important;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
            flex-wrap: nowrap !important;
        }
        .header-contact-phone-box {
            gap: 6px !important;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
        }
        .header-contact-phone-icon {
            width: 26px !important;
            height: 26px !important;
            background-color: #eff6ff;
            border-radius: 50%;
            color: #0b5cab;
            flex-shrink: 0 !important;
        }
        .header-contact-phone-icon svg {
            width: 13px !important;
            height: 13px !important;
        }
        .header-contact-phone-text {
            line-height: 1.3 !important;
            white-space: nowrap !important;
        }
        .header-contact-phone-label {
            font-family: 'Inter', sans-serif;
            font-size: 9.5px !important;
            color: #6b7280;
            font-weight: 700;
            letter-spacing: 0.05em;
            white-space: nowrap !important;
            line-height: 1.1 !important;
        }
        .header-contact-phone-num {
            font-family: 'Inter', sans-serif;
            color: #0b5cab;
            font-size: 13px !important;
            font-weight: 700;
            white-space: nowrap !important;
            display: inline-block !important;
            line-height: 1.2 !important;
        }
        .header-contact-divider {
            width: 1px;
            height: 20px !important;
            background-color: #e5e7eb;
            flex-shrink: 0 !important;
        }
        .header-contact-email-list {
            line-height: 1.3 !important;
            display: flex;
            flex-direction: column;
            gap: 1px;
            flex-shrink: 0 !important;
            white-space: nowrap !important;
        }
        .header-contact-email-link {
            font-family: 'Inter', sans-serif;
            color: #374151;
            font-size: 12.5px !important;
            font-weight: 500;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            padding: 1px 4px !important;
            border-radius: 4px;
            white-space: nowrap !important;
        }
        .header-contact-email-link:hover {
            color: #0b5cab !important;
            text-decoration: none;
            background-color: #eff6ff;
        }
        .header-contact-email-link:hover svg {
            color: #0b5cab;
        }
        .header-contact-email-link svg {
            width: 13px;
            height: 13px;
            margin-right: 4px;
            color: #9ca3af;
            transition: color 0.15s ease-in-out;
        }
        .header-service-tickets-btn {
            font-family: 'Inter', sans-serif;
            background-color: #0b5cab !important;
            border-color: #0b5cab !important;
            font-weight: 600;
            height: 32px !important;
            font-size: 11px !important;
            padding: 0 10px !important;
            border-radius: 6px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
            line-height: 1 !important;
        }
        .header-service-tickets-btn:hover {
            background-color: #084887 !important;
            border-color: #084887 !important;
        }
        .header-service-tickets-btn i {
            font-size: 11px;
        }

        /* Unified navigation typography overrides */
        .desktop-header .navbar-nav .nav-item {
            padding-right: 6px;
            padding-left: 6px;
        }
        .desktop-header .navbar-nav .nav-link {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #374151 !important; /* Clean gray-700 */
            transition: color 0.15s ease-in-out;
            padding: 14px 8px;
            text-transform: none;
        }
        .desktop-header .navbar-nav .nav-link:hover,
        .desktop-header .navbar-nav .nav-link.menuactive {
            color: #0b5cab !important;
        }
        .desktop-header .dropdown-menu {
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
            padding: 8px 0;
            margin-top: 0;
        }
        .desktop-header .dropdown-menu .dropdown-item {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            font-weight: 500;
            color: #4b5563 !important;
            padding: 4px 20px;
            transition: background-color 0.15s, color 0.15s;
        }
        .desktop-header .dropdown-menu .dropdown-item:hover {
            background-color: #eff6fe;
            color: #0b5cab !important;
        }
        /* Scrollable main navigation dropdowns */
        .desktop-header .navbar-nav .dropdown-menu {
            max-height: calc(100vh - 160px);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
        }
        @media (min-width: 992px) {
            .desktop-header .navbar-nav .dropdown-submenu > .dropdown-menu,
            .desktop-header .navbar-nav .dropdown-submenu:hover > .dropdown-menu {
                position: fixed !important;
                margin-top: 0 !important;
                z-index: 1050;
                left: auto;
                top: auto;
            }
        }
    </style>
</head>

<body>
    @include('partials.impersonation-banner')
    <div class="d-lg-none">
        <div class="drawer-overlay" id="drawerOverlay"></div>
        <aside class="mobile-drawer" id="mobileDrawer">
            <div class="drawer-header d-flex align-items-center justify-content-between px-3">
                <a href="{{ route('homepage') }}"><img src="{{ asset('assets/images/logo.webp') }}" alt="Cancard Logo" width="175" height="50"></a>
                <button class="btn btn-link p-0" id="drawerClose" aria-label="Close menu"><i
                        class="icon-times fa-lg text-blue-600"></i></button>
            </div>
            <div class="drawer-body px-3 pb-4">
                <form method="POST" action="{{ route('product.search') }}" class="form-inline mb-3" id="drawer-searchform">
                    @csrf
                    <div class="input-group product-search has-voice pt-3 w-100">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white" id="drawer-search">
                                <img src="{{ asset('/assets/images/icons/search.svg')}}" alt="search" width="18" height="18" />
                            </span>
                        </div>
                        <input type="text" class="form-control bg-white" placeholder="Search for products..."
                            name="search" id="drawer-searchinput" value="{{ !empty($searchterm) ? $searchterm : '' }}"
                            aria-label="Search">
                        <div class="input-group-append">
                            <span class="input-group-text bg-white">
                                <button type="button" class="header-search-voice-btn" id="drawerVoiceSearchBtn" data-toggle="tooltip" data-placement="bottom" title="Search by voice" aria-label="Search by voice">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                                        <line x1="12" x2="12" y1="19" y2="22"/>
                                    </svg>
                                </button>
                            </span>
                        </div>
                    </div>
                </form>

                <ul class="list-unstyled mb-4">

                    {{-- Products Menu --}}
                    <li class="mb-2 has-submenu">
                        <a href="{{ route('allproductscategory') }}"
                            class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            Products <i class="icon-angle-right"></i>
                        </a>
                        <ul class="list-unstyled pl-3 submenu">
                            @foreach($headercategories as $category)
                                @if($category->parentid == null)
                                    @if($category->slug == 'ai-powered-population-health-management-solution')
                                        @continue
                                    @endif
                                    @if(!empty($category->subcategories) && $category->subcategories->count() > 0)
                                        <li class="has-submenu">
                                            <a href="{{ route('categorydetail', $category->slug) }}" class="d-block py-2">
                                                {{ ucwords(strtolower($category->name)) }}
                                                <i class="icon-angle-right float-right"></i>
                                            </a>
                                            <ul class="list-unstyled pl-3 submenu">
                                                @foreach($category->subcategories as $subcategory)
                                                    <li>
                                                        <a href="{{ route('categorydetail', $subcategory->slug) }}" class="d-block py-2">
                                                            {{ ucwords(strtolower($subcategory->name)) }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ route('categorydetail', $category->slug) }}" class="d-block py-2">
                                                {{ ucwords(strtolower($category->name)) }}
                                            </a>
                                        </li>
                                    @endif
                                @endif
                            @endforeach
                        </ul>
                    </li>

                    {{-- Application / Industry Menus --}}
                    @foreach($headerindustries as $headerindustry)
                        <li class="mb-2 has-submenu">
                            <a href="{{ route('applicationdetail', $headerindustry->slug) }}"
                                class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                                {{ $headerindustry->applicationname }}
                                <i class="icon-angle-right"></i>
                            </a>
                            <ul class="list-unstyled pl-3 submenu">
                                @foreach($headercategories as $category)
                                    @if(!empty($category->applications))
                                        @php
                                            $related = explode(',', $category->applications);
                                        @endphp
                                        @if(in_array($headerindustry->id, $related))
                                            @if(!empty($category->subcategories) && $category->subcategories->count() > 0)
                                                <li class="has-submenu">
                                                    <a href="{{ route('categorydetail', $category->slug) }}" class="d-block py-2">
                                                        {{ ucwords(strtolower($category->name)) }}
                                                        <i class="icon-angle-right float-right"></i>
                                                    </a>
                                                    <ul class="list-unstyled pl-3 submenu">
                                                        @foreach($category->subcategories as $subcategory)
                                                            <li>
                                                                <a href="{{ route('categorydetail', $subcategory->slug) }}" class="d-block py-2">
                                                                    {{ ucwords(strtolower($subcategory->name)) }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </li>
                                            @else
                                                <li>
                                                    <a href="{{ route('categorydetail', $category->slug) }}" class="d-block py-2">
                                                        {{ ucwords(strtolower($category->name)) }}
                                                    </a>
                                                </li>
                                            @endif
                                        @endif
                                    @endif
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                    <li class="mb-2">
                        <a href="{{ route('categorydetail', 'metal-tags') }}" class="d-block py-2">
                            Metal Tags
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('elevate') }}" class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            Elevate
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('ruralhealth') }}" class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            Rural Health
                        </a>
                    </li>

                    {{-- Static Menus --}}
                    <li class="mb-2">
                        <a href="{{ route('servicesupport') }}" class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            Support
                        </a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('store') }}" class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            E-Store
                        </a>
                    </li>

                    <li class="mb-2">
                        <a class="d-block py-2" href="{{ route('contactus') }}">
                            Contact Us
                        </a>
                    </li>

                    <li class="mb-2">
                        <a class="d-block py-2" href="{{ route('requestquotelist') }}">
                            <img src="{{ asset('assets/images/icons/quote.svg') }}" alt="Quote Icon" width="24" height="24">
                            My Quote <span id="myquotecount" class="myquotecount badge badge-danger">0</span>
                        </a>
                    </li>
                    @auth
                        <li class="mt-4 mb-2 border-top border-bottom text-center">
                            <a href="{{route('user.logout')}}" class="d-block py-2 text-danger"><i class="icon-power-off"></i> Logout</a>
                        </li>
                    @endauth
                </ul>
                @if(isset($currencies) && $currencies->count() > 0)
                    <div class="border-top pt-3 pb-2 mb-2">
                        <label class="small text-muted font-weight-bold mb-2 d-block" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Select Currency</label>
                        <select class="form-control form-control-sm rounded-pill mobile-curr-select" style="font-size: 13px; height: 38px; padding: 0 14px; background-color: #f8fafc; border-color: #e2e8f0; font-weight: 500;">
                            @foreach($currencies as $currency)
                                <option value="{{ $currency->code }}" {{ (isset($currentCurrency) && $currentCurrency->code == $currency->code) ? 'selected' : '' }}>
                                    {{ $currency->code }} - {{ $currency->currency_name }} ({{ $currency->currency_symbol }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @guest
                    <div class="border-top pt-3">
                        <a href="{{ route('login') }}" class="d-inline-flex align-items-center mb-2">
                            <img src="{{ asset('assets/images/icons/User.svg') }}" alt="" width="20" height="20" class="mr-1" />
                            Sign in
                        </a>
                    </div>
                @endguest
            </div>
        </aside>
    </div>
    <div class="mobile-header d-lg-none">
        <div class="container pt-2">
            <div class="row py-2">
                <div class="col-6 pr-0">
                    <button class="btn btn-link p-0" id="mobileMenuToggle" aria-label="Open menu">
                        <i class="icon-bars fa-lg text-blue-600"></i>
                    </button>
                    <a href="{{ route('homepage') }}">
                        <img src="{{ asset('assets/images/logo.webp') }}" alt="Cancard Logo" width="140" height="40" class="mt-n1" fetchpriority="high" decoding="async">
                    </a>
                </div>
                <div class="col-6 text-right pl-0">
                    <button type="button" data-lang="en" title="English" class="btn btn-link nturl notranslate locale h6 active px-1 mb-0">En</button>
                    <button type="button" data-lang="fr" title="French" class="btn btn-link nturl notranslate locale h6 px-1 mb-0">Fr</button>
                    <div id="google_translate_element2"></div>
                    <a href="#" id="mobileSearchToggle" class="pl-2" aria-controls="mobileSearch"
                        aria-expanded="false"><img src="{{ asset('/assets/images/icons/search.svg') }}" alt="Search" width="18" height="18"></a>
                    <a href="{{ route('login') }}" class="pl-2" id="mobile-profile-btn" title="Sign in" aria-label="Sign in"><img src="{{ asset('assets/images/icons/User.svg') }}" alt="" width="22" height="22"></a>
                    <button type="button" class="open-sidebar position-relative btn btn-link pl-2 pr-1" aria-label="Open shopping cart">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none" class="size-6" style="stroke: black; width: 20px; height: 20px;">
                            <path d="M4 8 H10 L16 40 H54 L59 16 H18" stroke="#000000" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="24" cy="54" r="4" stroke="#000000" stroke-width="4"/>
                            <circle cx="48" cy="54" r="4" stroke="#000000" stroke-width="4"/>
                        </svg>
                        @php
                            $mobileCartCount = \App\Models\Cart::forUserOrSession()->sum('qty');
                        @endphp
                        @if ($mobileCartCount > 0)
                        <span class="cart-count count-primary mini-cart-count">
                            {{ $mobileCartCount }}
                        </span>
                        @endif
                    </button>
                </div>
            </div>
            <div class="mobile-search collapse" id="mobileSearch">
                <form method="POST" action="{{ route('product.search') }}" class="form-inline mb-2" id="mobile-searchform">
                    @csrf
                    <div class="input-group product-search has-voice w-100">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><img src="{{ asset('/assets/images/icons/search.svg') }}"
                                    alt="search" width="18" height="18" /></span>
                        </div>
                        <input type="text" class="form-control bg-white" placeholder="Search for products..."
                            name="search" id="mobile-searchinput" value="{{ !empty($searchterm) ? $searchterm : '' }}"
                            aria-label="Search">
                        <div class="input-group-append">
                            <span class="input-group-text bg-white">
                                <button type="button" class="header-search-voice-btn" id="mobileVoiceSearchBtn" data-toggle="tooltip" data-placement="bottom" title="Search by voice" aria-label="Search by voice">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                                        <line x1="12" x2="12" y1="19" y2="22"/>
                                    </svg>
                                </button>
                            </span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <style>
        /* Custom header modifications */
        .profile-initials-badge {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #0b5cab;
            color: #fff !important;
            font-weight: bold;
            border-radius: 50%;
            font-size: 13px;
            text-align: center;
            line-height: 1;
            transition: opacity 0.2s ease;
        }
        .profile-initials-badge:hover {
            opacity: 0.9;
        }
        .desktop-header .no-caret::after {
            display: none !important;
        }
        .desktop-header .dropdown-toggle::after {
            display: none !important;
        }
        .desktop-header .navbar-nav .nav-link {
            display: inline-flex;
            align-items: center;
        }
        .desktop-header .cart-count {
            position: absolute;
            top: -4px;
            right: -4px;
            background-color: #dc2626;
            color: white !important;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            line-height: 1;
        }
        .desktop-header .cart-btn {
            width: 38px;
            height: 38px;
            background-color: #f3f4f6;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #1f2937;
            transition: all 0.2s ease;
            position: relative;
            margin-left: 4px;
        }
        .desktop-header .cart-btn:hover {
            background-color: #e5e7eb;
            border-color: #d1d5db;
            color: #0b5cab;
        }
        .desktop-header .cart-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        /* Search Form Restructuring & Expansion */
        .desktop-header .header-search-form {
            flex-grow: 0 !important;
            flex-shrink: 1 !important;
            width: 185px !important;
            max-width: 195px !important;
            margin-left: 8px !important;
            margin-right: 8px !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .desktop-header .header-search-form:focus-within {
            width: 215px !important;
            max-width: 225px !important;
        }
        .desktop-header .header-search-icon-wrapper {
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            color: #6b7280;
            pointer-events: none;
            transition: color 0.2s ease;
        }
        .desktop-header .header-search-form:focus-within .header-search-icon-wrapper {
            color: #0b5cab;
        }
        .desktop-header .header-search-icon-wrapper svg {
            width: 15px;
            height: 15px;
        }
        .desktop-header .header-search-input {
            background-color: #f3f4f6;
            border: 1.5px solid transparent;
            border-radius: 50px;
            height: 36px !important;
            font-size: 12.5px !important;
            padding-left: 32px !important;
            padding-right: 56px !important;
            color: #1f2937;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .desktop-header .header-search-input::placeholder {
            color: #9ca3af;
            font-size: 11.5px !important;
        }
        .desktop-header .header-search-input:focus {
            background-color: #ffffff;
            border-color: #0b5cab;
            box-shadow: 0 0 0 3px rgba(11, 92, 171, 0.12), 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .desktop-header .header-search-actions {
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            gap: 2px;
        }
        .header-search-spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid #e5e7eb;
            border-top-color: #0b5cab;
            border-radius: 50%;
            animation: searchSpin 0.65s linear infinite;
            margin-right: 2px;
        }
        @keyframes searchSpin {
            to { transform: rotate(360deg); }
        }
        .header-search-clear-btn {
            background: transparent;
            border: none;
            width: 22px;
            height: 22px;
            padding: 0;
            display: none;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            cursor: pointer;
            border-radius: 50%;
            transition: all 0.2s ease;
            font-size: 12px;
            line-height: 1;
        }
        .header-search-clear-btn:hover {
            color: #374151;
            background-color: rgba(0, 0, 0, 0.06);
        }
        .header-search-voice-btn {
            background: transparent;
            border: none;
            width: 28px;
            height: 28px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            cursor: pointer;
            border-radius: 50%;
            transition: all 0.2s ease;
            outline: none !important;
        }
        .header-search-voice-btn:hover {
            color: #0b5cab;
            background-color: rgba(11, 92, 171, 0.08);
        }
        .header-search-voice-btn.listening {
            color: #dc2626 !important;
            background-color: rgba(220, 38, 38, 0.15);
            animation: voicePulse 1.4s infinite ease-in-out;
        }
        @keyframes voicePulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.5);
                transform: scale(1);
            }
            50% {
                box-shadow: 0 0 0 8px rgba(220, 38, 38, 0);
                transform: scale(1.15);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
                transform: scale(1);
            }
        }
        /* Voice Search & Header Tooltip Styling */
        .tooltip {
            pointer-events: none;
            z-index: 1080 !important;
        }
        .tooltip .tooltip-inner {
            font-size: 12px;
            font-weight: 500;
            padding: 5px 11px;
            border-radius: 6px;
            background-color: #1f2937;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
            letter-spacing: 0.2px;
            font-family: inherit;
        }
        .tooltip.bs-tooltip-bottom .arrow::before,
        .tooltip.bs-tooltip-auto[x-placement^="bottom"] .arrow::before {
            border-bottom-color: #1f2937;
        }
        .tooltip.bs-tooltip-top .arrow::before,
        .tooltip.bs-tooltip-auto[x-placement^="top"] .arrow::before {
            border-top-color: #1f2937;
        }
        .ps-search--result {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            width: 680px;
            max-width: min(680px, 90vw);
            background-color: #fff;
            z-index: 1050;
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Transparent bridge to prevent gap flickers when moving mouse to dropdown */
        .ps-search--result::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 0;
            right: 0;
            height: 10px;
        }
        .ps-search--result .ps-product--horizontal {
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 8px;
            border: 1px solid #f1f3f5;
            background: #fff;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        .ps-search--result .ps-product--horizontal:hover,
        .ps-search--result .search-result-item.keyboard-selected .ps-product--horizontal {
            border-color: #0b5cab;
            background-color: #f4f8fc;
            box-shadow: 0 3px 10px rgba(11, 92, 171, 0.08);
            transform: translateY(-1px);
        }
        .quick-search-tag {
            transition: all 0.2s ease;
            font-size: 12px;
            font-weight: 500;
            color: #4b5563;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            cursor: pointer;
        }
        .quick-search-tag:hover {
            background-color: #e9f2fa !important;
            border-color: #0b5cab !important;
            color: #0b5cab !important;
        }

        /* Language Selector Redesign & Polish */
        .desktop-header .header-lang-dropdown {
            margin: 0 4px;
            display: inline-block;
        }
        .desktop-header .header-lang-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 14px;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 50px;
            color: #1f2937 !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }
        .desktop-header .header-lang-toggle:hover,
        .desktop-header .header-lang-toggle:focus {
            background-color: #e5e7eb;
            border-color: #d1d5db;
            color: #0b5cab !important;
        }
        .desktop-header .header-lang-toggle::after {
            display: none !important;
        }
        .desktop-header .header-lang-icon {
            font-size: 14px;
            color: #4b5563;
            transition: color 0.2s ease;
        }
        .desktop-header .header-lang-toggle:hover .header-lang-icon {
            color: #0b5cab;
        }
        .desktop-header .header-lang-label {
        }
        .desktop-header .header-lang-caret {
            font-size: 9px;
            color: #9ca3af;
            margin-left: 2px;
            transition: transform 0.2s ease;
        }
        .desktop-header .header-lang-dropdown.show .header-lang-caret {
            transform: rotate(180deg);
        }
        .desktop-header .header-lang-menu {
            min-width: 120px;
            padding: 6px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-top: 6px !important;
        }
        .desktop-header .header-lang-menu .dropdown-item {
            width: 100%;
            background: none;
            border: none;
            font-size: 13px;
            font-weight: 500;
            color: #4b5563;
            padding: 8px 16px;
            text-align: left;
            transition: background-color 0.15s, color 0.15s;
        }
        .desktop-header .header-lang-menu .dropdown-item:hover {
            background-color: #eff6ff;
            color: #0b5cab;
        }

        /* Currency Selector Redesign & Polish */
        .desktop-header .header-curr-dropdown {
            margin: 0 4px;
            display: inline-block;
            position: relative;
        }
        .desktop-header .header-curr-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 12px;
            background-color: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 50px;
            color: #1f2937 !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .desktop-header .header-curr-toggle:hover,
        .desktop-header .header-curr-toggle:focus {
            background-color: #e5e7eb;
            border-color: #d1d5db;
            color: #0b5cab !important;
        }
        .desktop-header .header-curr-toggle::after {
            display: none !important;
        }
        .desktop-header .header-curr-symbol-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 20px;
            padding: 0 4px;
            font-size: 11px;
            font-weight: 700;
            background-color: #e2e8f0;
            color: #334155;
            border-radius: 10px;
            line-height: 1;
            transition: all 0.2s ease;
        }
        .desktop-header .header-curr-toggle:hover .header-curr-symbol-badge {
            background-color: #dbeafe;
            color: #0b5cab;
        }
        .desktop-header .header-curr-label {
            letter-spacing: 0.2px;
        }
        .desktop-header .header-curr-caret {
            font-size: 9px;
            color: #9ca3af;
            margin-left: 2px;
            transition: transform 0.2s ease;
        }
        .desktop-header .header-curr-dropdown.show .header-curr-caret {
            transform: rotate(180deg);
        }
        .desktop-header .header-curr-menu {
            min-width: 210px;
            max-width: 240px;
            padding: 4px 0;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.09);
            margin-top: 6px !important;
        }
        .desktop-header .header-curr-menu-scroll {
            max-height: 240px;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        .desktop-header .header-curr-menu-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .desktop-header .header-curr-menu-scroll::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 4px;
        }
        .desktop-header .header-curr-menu .dropdown-item {
            width: 100%;
            background: none;
            border: none;
            font-size: 13px;
            font-weight: 500;
            color: #4b5563;
            padding: 7px 14px;
            text-align: left;
            transition: background-color 0.15s, color 0.15s;
            cursor: pointer;
        }
        .desktop-header .header-curr-menu .dropdown-item:hover {
            background-color: #eff6ff;
            color: #0b5cab;
        }
        .desktop-header .header-curr-menu .dropdown-item.active {
            background-color: #eff6ff;
            color: #0b5cab;
            font-weight: 600;
        }
        .desktop-header .header-curr-item-symbol {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 24px;
            height: 20px;
            padding: 0 4px;
            font-size: 11px;
            font-weight: 700;
            background-color: #f1f5f9;
            color: #475569;
            border-radius: 4px;
            margin-right: 8px;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .desktop-header .header-curr-menu .dropdown-item:hover .header-curr-item-symbol,
        .desktop-header .header-curr-menu .dropdown-item.active .header-curr-item-symbol {
            background-color: #dbeafe;
            color: #0b5cab;
        }
        .desktop-header .header-curr-item-code {
            font-weight: 700;
            font-size: 13px;
            margin-right: 6px;
        }
        .desktop-header .header-curr-item-name {
            font-size: 12px;
            color: #6b7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 90px;
        }
        .desktop-header .header-curr-check-icon {
            color: #0b5cab;
            flex-shrink: 0;
        }
        @keyframes currSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Sign In Button Style */
        .desktop-header .header-signin-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 8px;
            color: #1f2937 !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            transition: all 0.2s ease;
        }
        .desktop-header .header-signin-btn:hover {
            color: #0b5cab !important;
        }
        .desktop-header .header-signin-btn svg {
            width: 18px;
            height: 18px;
            color: #4b5563;
            transition: color 0.2s ease;
        }
        .desktop-header .header-signin-btn:hover svg {
            color: #0b5cab;
        }

        /* User Initials Badge & Profile Dropdown */
        .desktop-header .header-profile-dropdown {
            margin: 0 8px;
            display: inline-block;
        }
        .desktop-header .header-profile-toggle {
            display: block;
            padding: 0;
            border: none;
            background: none;
            text-decoration: none !important;
        }
        .desktop-header .header-profile-menu {
            min-width: 200px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-top: 6px !important;
            padding: 8px 0;
        }
        .desktop-header .header-profile-menu .dropdown-item {
            color: #425f9d !important;
            padding: 6px 16px;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.15s, color 0.15s;
            margin: 4px 0 !important;
        }
        .desktop-header .header-profile-menu .dropdown-item:hover {
            background-color: #eff6ff;
            color: #0b5cab !important;
        }
        .desktop-header .header-profile-menu .dropdown-item i {
            color: #0b5cab;
        }

        /* Caret for products dropdown in navbar */
        .desktop-header .navbar-dropdown-caret {
            width: 10px;
            height: 10px;
            display: inline-block;
            vertical-align: middle;
        }

        /* Fix Select2 z-index across all frontend pages so dropdowns stay below sticky header (z-index: 1030) */
        .select2-container,
        .select2-container--open,
        .select2-dropdown {
            z-index: 1020 !important;
        }
        .modal .select2-container,
        .modal .select2-container--open,
        .modal .select2-dropdown {
            z-index: 1060 !important;
        }

        /* ==========================================================================
           1024x768 Specific Overrides for Desktop Header & Topbar
           Only applies strictly to 1024 viewport (992px to 1024px).
           Other resolutions (>1024px and <992px) are completely unaffected.
           ========================================================================== */
        @media (min-width: 992px) and (max-width: 1024px) {
            .desktop-header .topbar .container {
                max-width: 100% !important;
                padding-left: 12px !important;
                padding-right: 12px !important;
            }

            .desktop-header .main-logo {
                width: 115px !important;
                height: auto !important;
            }

            /* Header Search Form */
            .desktop-header .header-search-form {
                max-width: 175px !important;
                min-width: 140px !important;
                margin-left: 6px !important;
                margin-right: 6px !important;
                flex-grow: 0 !important;
            }

            .desktop-header .header-search-form:focus-within {
                max-width: 195px !important;
            }

            .desktop-header .header-search-input {
                height: 36px !important;
                font-size: 12px !important;
                padding-left: 32px !important;
                padding-right: 48px !important;
            }

            .desktop-header .header-search-input::placeholder {
                font-size: 11.5px !important;
            }

            .desktop-header .header-search-icon-wrapper {
                left: 10px !important;
            }

            .desktop-header .header-search-icon-wrapper svg {
                width: 14px !important;
                height: 14px !important;
            }

            .desktop-header .header-search-actions {
                right: 6px !important;
            }

            .header-search-voice-btn {
                width: 24px !important;
                height: 24px !important;
            }

            .header-search-voice-btn svg {
                width: 14px !important;
                height: 14px !important;
            }

            /* Header Contact Widget */
            .header-contact-widget {
                gap: 8px !important;
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }

            .header-contact-phone-box {
                gap: 6px !important;
            }

            .header-contact-phone-icon {
                width: 24px !important;
                height: 24px !important;
            }

            .header-contact-phone-icon svg {
                width: 12px !important;
                height: 12px !important;
            }

            .header-contact-phone-label {
                font-size: 9px !important;
                line-height: 1.1 !important;
            }

            .header-contact-phone-num {
                font-size: 12px !important;
                white-space: nowrap !important;
            }

            /* Hide raw email links in topbar at 1024 to fit cleanly */
            .header-contact-email-list,
            .header-contact-email-list + .header-contact-divider {
                display: none !important;
            }

            .header-contact-divider {
                height: 20px !important;
            }

            .header-service-tickets-btn {
                height: 32px !important;
                font-size: 10.5px !important;
                padding: 0 10px !important;
                white-space: nowrap !important;
            }

            /* Right Dropdowns & Actions */
            .desktop-header .header-lang-dropdown,
            .desktop-header .header-curr-dropdown {
                margin: 0 2px !important;
            }

            .desktop-header .header-lang-toggle,
            .desktop-header .header-curr-toggle {
                height: 32px !important;
                padding: 0 8px !important;
                font-size: 11.5px !important;
                gap: 4px !important;
            }

            .desktop-header .header-lang-icon {
                width: 13px !important;
                height: 13px !important;
            }

            .desktop-header .header-curr-symbol-badge {
                min-width: 16px !important;
                height: 16px !important;
                font-size: 10px !important;
                padding: 0 3px !important;
            }

            .desktop-header .header-signin-btn {
                height: 32px !important;
                padding: 0 6px !important;
                font-size: 11.5px !important;
                gap: 4px !important;
                white-space: nowrap !important;
            }

            .desktop-header .header-signin-btn svg {
                width: 15px !important;
                height: 15px !important;
            }

            .profile-initials-badge {
                width: 30px !important;
                height: 30px !important;
                font-size: 11px !important;
            }

            .desktop-header .cart-btn {
                width: 32px !important;
                height: 32px !important;
                margin-left: 2px !important;
            }

            .desktop-header .cart-btn svg {
                width: 15px !important;
                height: 15px !important;
            }

            .desktop-header .cart-count {
                width: 16px !important;
                height: 16px !important;
                font-size: 9.5px !important;
                top: -3px !important;
                right: -3px !important;
            }

            /* Desktop Navigation Bar */
            .desktop-header nav.navbar .container {
                max-width: 100% !important;
                padding-left: 8px !important;
                padding-right: 8px !important;
            }

            .desktop-header .navbar-nav {
                width: 100% !important;
                justify-content: space-between !important;
                align-items: center !important;
            }

            .desktop-header .navbar-nav .nav-item {
                padding-right: 2px !important;
                padding-left: 2px !important;
            }

            .desktop-header .navbar-nav .nav-link {
                font-size: 12px !important;
                padding: 10px 4px !important;
                white-space: nowrap !important;
                letter-spacing: -0.1px !important;
            }

            .desktop-header .navbar-dropdown-caret,
            .desktop-header .navbar-nav .nav-link svg {
                width: 8px !important;
                height: 8px !important;
            }

            .desktop-header .navbar-nav .nav-link[href*="requestquotelist"] svg {
                width: 14px !important;
                height: 14px !important;
                margin-right: 2px !important;
            }

            /* Newsletter & Help in footer area */
            .newsletter-section {
                padding-top: 2rem !important;
                padding-bottom: 2rem !important;
            }

            .newsletter-box,
            .help-box {
                padding: 20px !important;
            }

            .help-box .help-label {
                font-size: 12.5px !important;
            }

            .help-box .help-hours {
                font-size: 11px !important;
            }
        }
    </style>
    <!-- Desktop Header -->
    <header class="desktop-header sticky-header d-none d-lg-block">
        <div class="topbar py-2">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center flex-nowrap">
                    <a href="{{ route('homepage') }}" class="d-inline-flex align-items-center flex-shrink-0 position-relative main-logo-wrapper" aria-label="Cancard Homepage">
                        <img src="{{ asset('assets/images/logo.webp') }}" class="main-logo" alt="Cancard Logo" width="118" height="34" fetchpriority="high" decoding="async">
                        <img src="{{ asset('assets/images/santa/hat.png') }}" class="position-absolute santa-hat" alt="" aria-hidden="true" width="33" height="38" fetchpriority="high" decoding="async">
                    </a>

                    <form method="POST" action="{{ route('product.search') }}" class="form-inline mb-0 ml-2 position-relative header-search-form" id="searchform">
                        @csrf
                        <div class="position-relative w-100">
                            <span class="position-absolute header-search-icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                                </svg>
                            </span>
                            <input type="text" class="form-control w-100 header-search-input" placeholder="Search for products..."
                                name="search" id="searchinput" value="{{ !empty($searchterm) ? $searchterm : '' }}"
                                aria-label="Search" autocomplete="off">
                            <input type="hidden" value="{{ url('/') }}" id="getbaseurlpath" name="getbaseurlpath">
                            <div class="header-search-actions position-absolute d-flex align-items-center">
                                <div class="header-search-spinner" id="searchSpinner" title="Searching..."></div>
                                <button type="button" class="header-search-clear-btn" id="searchClearBtn" title="Clear search" aria-label="Clear search" style="{{ !empty($searchterm) ? 'display: inline-flex;' : 'display: none;' }}">
                                    <i class="icon-times"></i>
                                </button>
                                <button type="button" class="header-search-voice-btn" id="voiceSearchBtn" data-toggle="tooltip" data-placement="bottom" title="Search by voice" aria-label="Search by voice">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/>
                                        <path d="M19 10v2a7 7 0 0 1-14 0v-2"/>
                                        <line x1="12" x2="12" y1="19" y2="22"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="ps-search--result">
                            <div class="ps-result__content"></div>
                        </div>
                    </form>

                    <div class="d-flex align-items-center justify-content-end flex-nowrap py-2 header-contact-widget">
                        <!-- Call Center Section -->
                        <div class="d-flex align-items-center header-contact-phone-box">
                            <div class="d-flex align-items-center justify-content-center header-contact-phone-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </div>
                            <div class="d-flex flex-column header-contact-phone-text lh-lg">
                                <span class="header-contact-phone-label">Call Us</span>
                                <a href="tel:+18559491110" class="text-decoration-none header-contact-phone-num">855-949-1110</a>
                            </div>
                        </div>

                        <!-- Divider Line -->
                        <div class="header-contact-divider"></div>

                        <!-- Email Section -->
                        <div class="d-flex flex-column header-contact-email-list">
                            <a href="mailto:sales@cancard.com" class="text-decoration-none header-contact-email-link notranslate">
                                sales@cancard.com
                            </a>
                            <a href="mailto:service@cancard.com" class="text-decoration-none header-contact-email-link notranslate">
                                service@cancard.com
                            </a>
                        </div>

                        <!-- Divider Line -->
                        <div class="header-contact-divider"></div>

                        <!-- Service Tickets Section -->
                        <a href="{{ route('service-ticket.index') }}" class="btn btn-primary btn-sm text-white header-service-tickets-btn">
                            <i class="icon-plus mr-1"></i>
                            Request Service
                        </a>
                    </div>

                    <div class="d-flex align-items-center flex-shrink-0">
                        <div class="dropdown header-lang-dropdown">
                            <a class="dropdown-toggle header-lang-toggle" href="#" role="button" id="languageDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="header-lang-icon" width="16" height="16">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m10.5 21 5.25-11.25L21 21m-9-3h7.5M3 5.621a48.474 48.474 0 0 1 6-.371m0 0c1.12 0 2.233.038 3.334.114M9 5.25V3m3.334 2.364C11.176 10.658 7.69 15.08 3 17.502m9.334-12.138c.896.061 1.785.147 2.666.257m-4.589 8.495a18.023 18.023 0 0 1-3.827-5.802" />
                                </svg>
                                <span id="current-lang-label" class="header-lang-label">En</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="header-lang-caret" width="10" height="10">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right header-lang-menu" aria-labelledby="languageDropdown">
                                <button type="button" data-lang="en" class="dropdown-item btn btn-link nturl notranslate locale text-left py-1">English</button>
                                <button type="button" data-lang="fr" class="dropdown-item btn btn-link nturl notranslate locale text-left py-1">Français</button>
                            </div>
                        </div>

                        @if(isset($currencies) && $currencies->count() > 0)
                        <div class="dropdown header-curr-dropdown">
                            <a class="dropdown-toggle header-curr-toggle" href="#" role="button" id="currencyDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Select Currency">
                                <span class="header-curr-symbol-badge">{{ $currentCurrency->currency_symbol ?? '$' }}</span>
                                <span id="current-curr-label" class="header-curr-label">{{ $currentCurrency->code ?? 'USD' }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="header-curr-caret" width="10" height="10">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right header-curr-menu" aria-labelledby="currencyDropdown">
                                <div class="px-3 py-1 text-muted small font-weight-bold border-bottom" style="font-size: 11px; letter-spacing: 0.5px; text-transform: uppercase;">
                                    Currency
                                </div>
                                <div class="header-curr-menu-scroll">
                                    @foreach($currencies as $currency)
                                        @php
                                            $isCurrActive = (isset($currentCurrency) && $currentCurrency->code == $currency->code);
                                        @endphp
                                        <button type="button" data-currency="{{ $currency->code }}" class="dropdown-item header-curr-item d-flex align-items-center justify-content-between {{ $isCurrActive ? 'active' : '' }}">
                                            <div class="d-flex align-items-center overflow-hidden">
                                                <span class="header-curr-item-symbol">{{ $currency->currency_symbol }}</span>
                                                <span class="header-curr-item-code">{{ $currency->code }}</span>
                                                <span class="header-curr-item-name" title="{{ $currency->currency_name }}">{{ $currency->currency_name }}</span>
                                            </div>
                                            @if($isCurrActive)
                                                <svg class="header-curr-check-icon ml-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="14" height="14">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        @guest
                        <a href="{{ route('login') }}" class="header-signin-btn" title="Sign in">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Sign in
                        </a>
                        @endguest

                        @auth
                        <div class="dropdown header-profile-dropdown">
                            <button class="dropdown-toggle header-profile-toggle no-caret" type="button" id="dropdownMenuButton"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="User profile menu">
                                <span class="profile-initials-badge">
                                    @if (auth()->user()->name)
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name)[count(explode(' ', auth()->user()->name)) - 1], 0, 1)) }}
                                    @else
                                        {{ strtoupper(substr(auth()->user()->email, 0, 1)) }}
                                    @endif
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right header-profile-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item" href="{{route('orders')}}"> <i class="icon-box-open mr-2 fa-fw"></i> Orders</a>
                                <a class="dropdown-item" href="{{route('profile')}}"> <i class="icon-user mr-2 fa-fw"></i> My Profile</a>
                                <a class="dropdown-item" href="{{route('addresses')}}"> <i class="icon-map-marker-alt mr-2 fa-fw"></i> Addresses</a>
                                <a class="dropdown-item" href="{{route('favorites')}}"> <i class="icon-heart-o mr-2 fa-fw"></i> Favorites</a>
                                <a class="dropdown-item" href="{{route('myquotes')}}"> <i class="icon-quote-right mr-2 fa-fw"></i> Quotes</a>
                                <a class="dropdown-item" href="{{route('security')}}"> <i class="icon-shield-alt mr-2 fa-fw"></i> Security</a>

                                <a class="dropdown-item" href="{{route('user.logout')}}"> <i class="icon-sign-out-alt mr-2 fa-fw"></i> Sign Out</a>
                            </div>
                        </div>
                        @endauth

                        <button type="button" class="open-sidebar position-relative cart-btn ml-1" aria-label="Open shopping cart">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none">
                                <path d="M4 8 H10 L16 40 H54 L59 16 H18" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="24" cy="54" r="4" stroke="currentColor" stroke-width="4"/>
                                <circle cx="48" cy="54" r="4" stroke="currentColor" stroke-width="4"/>
                            </svg>
                            @php
                                $desktopCartCount = \App\Models\Cart::forUserOrSession()->sum('qty');
                            @endphp
                            @if ($desktopCartCount > 0)
                            <span class="cart-count count-primary mini-cart-count">
                                {{ $desktopCartCount }}
                            </span>
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white p-0">
        <div class="container">
            <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ Request::routeIs('categorydetail') ? 'menuactive' : '' }}" href="{{ route('allproductscategory') }}">
                            Products
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="ml-1 opacity-75 navbar-dropdown-caret">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </a>
                        <div class="dropdown-menu">
                            @foreach($headercategories as $category)
                                @if($category->parentid == null)
                                    @if($category->slug == 'ai-powered-population-health-management-solution')
                                        @continue
                                    @endif
                                    @if(!empty($category->subcategories) && $category->subcategories->count() > 0)
                                        <div class="dropdown-submenu position-relative">
                                            <a class="dropdown-item dropdown-toggle d-flex align-items-center justify-content-between" href="{{ route('categorydetail', $category->slug) }}">
                                                {{ $category->name }}
                                                <i class="icon-angle-right ml-2 opacity-75" style="font-size: 11px;"></i>
                                            </a>
                                            <div class="dropdown-menu">
                                                @foreach($category->subcategories as $subcategory)
                                                    <a class="dropdown-item" href="{{ route('categorydetail', $subcategory->slug) }}">
                                                        {{ $subcategory->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @else
                                        <a class="dropdown-item" href="{{ route('categorydetail', $category->slug) }}">
                                            {{ $category->name }}
                                        </a>
                                    @endif
                                @endif
                            @endforeach
                        </div>
                    </li>

                    @foreach($headerindustries as $headerindustry)
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ (Request::segment(1) === 'application' && Request::segment(2) === $headerindustry->slug) ? 'menuactive' : '' }}"
                                href="{{ route('applicationdetail', $headerindustry->slug) }}">
                                {{ $headerindustry->applicationname }}
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 10px; height: 10px; display: inline-block; vertical-align: middle;" class="ml-1 opacity-75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </a>
                            <div class="dropdown-menu">
                                @foreach($headercategories as $category)
                                    @if(!empty($category->applications))
                                        @php
                                            $related = explode(',', $category->applications);
                                        @endphp
                                        @if(in_array($headerindustry->id, $related))
                                            @if(!empty($category->subcategories) && $category->subcategories->count() > 0)
                                                <div class="dropdown-submenu position-relative">
                                                    <a class="dropdown-item dropdown-toggle d-flex align-items-center justify-content-between" href="{{ route('categorydetail', $category->slug) }}">
                                                        {{ $category->name }}
                                                        <i class="icon-angle-right ml-2 opacity-75" style="font-size: 11px;"></i>
                                                    </a>
                                                    <div class="dropdown-menu">
                                                        @foreach($category->subcategories as $subcategory)
                                                            <a class="dropdown-item" href="{{ route('categorydetail', $subcategory->slug) }}">
                                                                {{ $subcategory->name }}
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <a class="dropdown-item" href="{{ route('categorydetail', $category->slug) }}">
                                                    {{ $category->name }}
                                                </a>
                                            @endif
                                        @endif
                                    @endif
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('categorydetail') && Request::segment(2) == 'metal-tags' ? 'menuactive' : '' }}" href="{{ url('/category/metal-tags') }}">Metal Tags</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('elevate') ? 'menuactive' : '' }}" href="{{ route('elevate') }}">Elevate</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('ruralhealth') ? 'menuactive' : '' }}" href="{{ route('ruralhealth') }}">Rural Health</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('servicesupport') ? 'menuactive' : '' }}" href="{{ route('servicesupport') }}">Support</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('store') ? 'menuactive' : '' }}" href="{{ route('store') }}">E-Store</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative {{ Request::routeIs('requestquotelist') ? 'menuactive' : '' }} d-inline-flex align-items-center" href="{{ route('requestquotelist') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 18px; height: 18px; margin-right: 4px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                            </svg>
                            My Quote <span class="notranslate">(<span id="myquotecount" class="myquotecount">0</span>)</span>
                        </a>
                    </li>
                    {{-- AI Product Request — re-enable nav + @include('frontend.partials.request_product') + search_product button when ready
                    <li class="nav-item">
                        <a class="nav-link position-relative " href="#" data-toggle="modal" data-target="#requestProductModal">
                            AI Product Request
                        </a>
                    </li>
                    --}}
                    @auth
                    <li class="nav-item">
                        <a href="#" data-toggle="modal" data-target="#uploadPOModal" class="btn btn-primary text-white rounded-pill py-1 px-2" style="font-size: 14px; margin:14px 0 14px 0">Upload PO</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    </header>

    <link href="{{ mix('css/homepage.css') }}" rel="stylesheet">

    @yield('content')


    <!-- newsletter section -->
    <section class="newsletter-section py-5 w-100">
        <div class="container">
            <div class="row">
                    <!-- Newsletter Subscription -->
                    <div class="col-md-6 mb-4 mb-md-0">
                        <div class="newsletter-box">
                            <h3 class="newsletter-title mb-2">Join Our Newsletter</h3>
                            <form class="newsletter-form" route="{{ route('subscribe') }}" id="newsletter-form">
                                @csrf
                                <div class="input-group">
                                    <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
                                    <div class="input-group-append bg-white">
                                        <button class="btn btn-primary rounded-pill">Subscribe</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <script>
                        $("#newsletter-form").on("submit", function(e) {
                            e.preventDefault();
                            if ($('#newsletter-form').valid()) {
                                $.ajax({
                                    data:$('#newsletter-form').serialize(),
                                    dataType: "json",
                                    url : "{{ route('subscribe') }}",
                                    method : 'post',
                                    success:function(response){
                                        if(response.success) {
                                            $("#newsletter-form input[name='email']").val('');
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Success!',
                                                text: response.success,
                                                timer: 2000,
                                                showConfirmButton: false
                                            });

                                        } else {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Error!',
                                                text: response.errors,
                                                timer: 2000,
                                                showConfirmButton: false
                                            });
                                        }
                                    },
                                    error: function(xhr, status, error) {
                                        $.each(xhr.responseJSON.errors, function(key, value) {
                                            toastr.error(value);
                                        });
                                    },
                                });
                            }
                        });
                    </script>

                    {!! JsValidator::formRequest('App\Http\Requests\Frontend\NewsletterSubscribeRequest', '#newsletter-form')->ignore(':hidden.custom-hide') !!}

                    <!-- Need Help -->
                    <div class="col-md-6">
                        <div class="help-box">
                            <h4 class="help-title mb-2">Need Help</h4>
                            <div class="">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div>
                                            <a href="tel:+18559491110" class="help-label"><i class="icon-phone"></i>&nbsp;&nbsp; 855-949-1110</a>
                                            <p class="help-hours mb-0">Monday - Friday: 8:30-17:00</p>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div>
                                            <a href="mailto:service@cancard.com" class="help-label notranslate"><i class="icon-envelope"></i>&nbsp; service@cancard.com</a>
                                        </div>
                                        <div>
                                            <a href="mailto:sales@cancard.com" class="help-label notranslate"><i class="icon-envelope"></i>&nbsp; sales@cancard.com</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Upload PO Modal -->
    <div class="modal fade mt-5 pt-5" id="uploadPOModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="modal-title" style="color: #2f5cbe !important;font-weight:600">Upload Purchase Order</p>
                    <button data-dismiss="modal" style="font-weight: bold;position: absolute;right: 10px;top: 4px;border: none;background-color: transparent;cursor: pointer;font-size: 22px;">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('checkoutstore') }}" method="POST" enctype="multipart/form-data" id="upload_po_form">
                        @csrf
                        <input type="hidden" name="purchaseno" id="purchaseno" value="{{ '' }}">
                        <input type="hidden" name="from_po_upload" id="from_po_upload" value="from_po_upload">
                        <input type="hidden" name="payment_type" id="payment_type" value="Purchase Order">
                        <label style="color: #2f5cbe !important;" for="po_file">Select PO</label>
                        <div class="row">
                            <div class="col-12">
                                <input class="form-control form-control-sm" type="file" required name="purchasedoc" id="po_file" accept="application/pdf">
                                <div class="text-danger" style="font-size: 14px;">* Only PDF format acceptable</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary mt-4">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Us Popup Modal -->
    <style>
        #contactuspopup .modal-dialog {
            max-width: 500px;
            margin: 0.75rem auto;
        }
        #contactuspopup .modal-content {
            border: none;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 24px 48px rgba(16, 49, 120, 0.22);
            font-family: 'Inter', sans-serif;
        }
        #contactuspopup .contactus-modal-header {
            background: linear-gradient(135deg, #0b5cab 0%, #103178 100%);
            color: #ffffff;
            padding: 14px 22px 12px;
            position: relative;
        }
        #contactuspopup .contactus-modal-header h4 {
            color: #ffffff !important;
            font-size: 18px !important;
            font-weight: 700;
            margin: 0 0 2px;
            letter-spacing: -0.01em;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #contactuspopup .contactus-modal-header .contactus-icon-badge {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }
        #contactuspopup .contactus-modal-header p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 12px;
            margin: 0;
            line-height: 1.35;
        }
        #contactuspopup .contactus-close-btn {
            position: absolute;
            top: 12px;
            right: 14px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-size: 18px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.15s ease;
            opacity: 1;
            text-shadow: none;
            padding: 0;
        }
        #contactuspopup .contactus-close-btn:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: scale(1.05);
            color: #ffffff;
        }
        #contactuspopup .contactus-modal-body {
            padding: 16px 22px 14px;
            background: #ffffff;
        }
        #contactuspopup .contactus-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 4px;
        }
        #contactuspopup .contactus-label .req {
            color: #dc2626;
            margin-left: 2px;
        }
        #contactuspopup .form-group {
            margin-bottom: 10px;
        }
        #contactuspopup .form-control {
            height: 36px;
            padding: 6px 11px;
            font-size: 13.5px;
            color: #1f2937;
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            box-shadow: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }
        #contactuspopup .form-control::placeholder {
            color: #9ca3af;
            font-size: 13px;
        }
        #contactuspopup .form-control:focus {
            background-color: #ffffff;
            border-color: #0b5cab;
            box-shadow: 0 0 0 3px rgba(11, 92, 171, 0.14);
            outline: none;
        }
        #contactuspopup textarea.form-control {
            height: auto;
            min-height: 64px;
            resize: vertical;
            line-height: 1.4;
        }
        #contactuspopup #contactuspopup-recaptcha {
            margin-top: 2px;
        }
        #contactuspopup .contactus-submit-btn {
            width: 100%;
            height: 38px;
            border: none;
            border-radius: 7px;
            background: linear-gradient(135deg, #0b5cab 0%, #103178 100%);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.01em;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
            box-shadow: 0 4px 12px rgba(11, 92, 171, 0.24);
        }
        #contactuspopup .contactus-submit-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(11, 92, 171, 0.34);
            color: #ffffff;
        }
        #contactuspopup .contactus-submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        #contactuspopup #ajaxcontacterrors:empty,
        #contactuspopup #ajaxcontactresults:empty {
            display: none;
        }
        #contactuspopup #ajaxcontacterrors {
            margin-top: 8px;
            padding: 8px 12px;
            border-radius: 7px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 12.5px;
            line-height: 1.4;
        }
        #contactuspopup #ajaxcontactresults {
            margin-top: 8px;
            padding: 8px 12px;
            border-radius: 7px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 12.5px;
            line-height: 1.4;
        }
        #contactuspopup .contactus-modal-footer-note {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-size: 12px;
            color: #6b7280;
        }
        #contactuspopup .contactus-modal-footer-note a {
            color: #0b5cab;
            font-weight: 600;
            text-decoration: none;
        }
        #contactuspopup .contactus-modal-footer-note a:hover {
            text-decoration: underline;
        }
        @media (max-width: 575.98px) {
            #contactuspopup .modal-dialog {
                margin: 0.5rem;
            }
            #contactuspopup .contactus-modal-header {
                padding: 12px 16px 10px;
            }
            #contactuspopup .contactus-modal-body {
                padding: 14px 16px 12px;
            }
        }
    </style>
    <div class="modal fade" id="contactuspopup" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="contactus-modal-header">
                    <button class="contactus-close-btn" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4>
                        <span class="contactus-icon-badge"><i class="icon-envelope"></i></span>
                        Contact Us
                    </h4>
                    <p>Send us a message and our team will respond promptly.</p>
                </div>
                <div class="contactus-modal-body">
                    <form method="post" action="{{route('ajaxcontactrequest')}}" id="ajaxcontactus">
                        @csrf
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="contactus-label" for="popup_fullname">Full Name<span class="req">*</span></label>
                                <input class="form-control" id="popup_fullname" type="text" name="fullname" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="contactus-label" for="popup_company">Company</label>
                                <input class="form-control" id="popup_company" type="text" name="company" placeholder="Optional">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="contactus-label" for="popup_email">Email Address<span class="req">*</span></label>
                                <input class="form-control" id="popup_email" type="email" name="email" placeholder="you@company.com" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="contactus-label" for="popup_phoneno">Phone Number</label>
                                <input class="form-control" id="popup_phoneno" type="tel" name="phoneno" placeholder="Optional">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="contactus-label" for="popup_message">Message<span class="req">*</span></label>
                            <textarea class="form-control textarea" id="popup_message" name="message" rows="2" placeholder="How can we help you?" required></textarea>
                        </div>
                        @php
                            $showContactPopupCaptcha = config('app.env') === 'production'
                                && !in_array(request()->getHost(), ['localhost', '127.0.0.1'], true);
                        @endphp
                        @if ($showContactPopupCaptcha)
                            <div class="form-group">
                                <div id="contactuspopup-recaptcha"></div>
                            </div>
                        @endif
                        <div class="form-group mb-0">
                            <button class="contactus-submit-btn" type="submit" id="ajaxcontactsubmitbtn">
                                <span class="btn-label">Send Message</span>
                            </button>
                        </div>
                        <div id='ajaxcontacterrors'></div>
                        <div id='ajaxcontactresults'></div>
                    </form>
                    <div class="contactus-modal-footer-note">
                        <span>Need immediate help?</span>
                        <span>
                            <a href="tel:+18559491110"><i class="icon-phone"></i> 855-949-1110</a>
                            &nbsp;&middot;&nbsp;
                            <a href="mailto:sales@cancard.com" class="notranslate">sales@cancard.com</a>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Contact Button -->
    <div class="homeinquirybtn"><a style="border-radius: 10px; border: 0px;" href="#" class="btn btn-secondary" data-toggle="modal" data-target="#contactuspopup"><i class="icon-envelope"></i> Contact Us</a></div>

    <!-- Footer -->
    <footer class="footer text-white w-100">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-6 col-md mb-4 order-4 order-md-1">
                    <h5 class="footer-heading text-light">Company</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('aboutus') }}">About Us</a></li>
                        {{-- <li><a href="{{ route('requestquotelist') }}">My Quote</a></li> --}}
                        <li><a href="{{ route('servicesupport') }}">Support</a></li>
                        {{-- <li><a href="{{ route('store') }}">E-Service</a></li> --}}
                        {{-- <li><a href="{{ route('store') }}">E-Stores</a></li> --}}
                        {{-- <li><a href="{{ route('news') }}">News & Events</a></li> --}}
                        <li><a href="{{ route('blog') }}">Blog</a></li>
                        <li><a href="{{ route('contactus') }}">Career</a></li>
                        <li><a href="{{ route('contactus') }}">Contact Us</a></li>
                    </ul>
                </div>
                {{-- <div class="col-12 col-md mb-4 order-1 order-md-2">
                    <h5 class="footer-heading text-light">Products</h5>
                    <ul class="footer-links">
                        @foreach($headercategories as $category)
                            @if($category->parentid == null)
                                <li>
                                    <a href="{{ route('categorydetail', $category->slug) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>

                            @endif
                        @endforeach
                    </ul>
                </div> --}}

                @foreach($headerindustries as $headerindustry)
                    <div class="col-6 col-md order-2 order-md-3">
                        <h5 class="footer-heading text-light">
                            {{ $headerindustry->applicationname }}
                        </h5>
                        <ul class="footer-links">
                            @foreach($headercategories as $category)
                                @if(!empty($category->applications))
                                    @php
                                        $related = explode(',', $category->applications);
                                    @endphp
                                    @if(in_array($headerindustry->id, $related))
                                        <li>
                                            <a href="{{ route('categorydetail', $category->slug) }}"
                                                class="text-decoration-none">
                                                {{ $category->name }}
                                            </a>
                                        </li>
                                    @endif
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div class="col-6 col-md mb-4 order-4 order-md-5">
                    <h5 class="footer-heading text-light">Policy</h5>
                    <ul class="footer-links">
                        {{-- <li><a href="#">Delivery Information</a></li> --}}
                        <li><a href="{{ route('privacypolicy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('termsandconditions') }}">Terms & Conditions</a></li>
                    </ul>
                    @if(isset($currencies) && $currencies->count() > 0)
                    <div class="currency-dropdown">
                        <label for="currency-selector">Select Currency</label>
                        <select id="currency-selector" class="form-control form-control">
                            @foreach($currencies as $currency)
                                <option value="{{ $currency->code }}"
                                    @if(auth()->check() && auth()->user()->currency == $currency->code)
                                        selected="selected"
                                    @elseif(!auth()->check() && isset($currentCurrency) && $currentCurrency->code == $currency->code)
                                        selected="selected"
                                    @endif>
                                    {{ $currency->currency_name }} ({{ $currency->currency_symbol }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>

                <div class="col-12 col-md mb-4 order-4 order-md-5">
                    <h5 class="footer-heading text-light">Our Offices</h5>
                    <div class="row">
                        <div class="col-6 col-md-12">
                            <p class="d-block text-light mb-0">Canada (HQ)</p>
                            <span class="text-gray-300 contact-addresses">90 Nolan Court, Unit 14,<br>Markham, ON L3R4L9</span>
                        </div>
                        <div class="col-6 col-md-12 mt-3">
                            <p class="d-block text-light mb-0">USA Office</p>
                            <span class="text-gray-300 contact-addresses">1350 Avenue of the Americas, <br>FL 2, New York, NY 10019</span>
                        </div>
                    </div>

                    <h5 class="footer-heading text-light">Follow us</h5>
                    <div class="share-icons d-flex align-items-center" style="gap:8px;">
                        <a class="footer-social-icon" target="_blank" href="https://www.facebook.com/Cancard-Inc-109653311606794" aria-label="Follow us on Facebook">
                            <i class="icon-facebook-f"></i>
                        </a>
                        <a class="footer-social-icon" target="_blank" href="https://www.linkedin.com/company/cancard-inc-" aria-label="Follow us on LinkedIn">
                            <i class="icon-linkedin-in"></i>
                        </a>
                        <a class="footer-social-icon" target="_blank" href="https://www.youtube.com/@cancardinc.7857" aria-label="Follow us on YouTube">
                            <i class="icon-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/logo-white.png') }}" alt="Cancard Logo" width="140" height="40"
                        class="footer-logo">
                    <p class="copyright-text mb-0">Copyright © 2026 Tracking and Identity Solutions - Cancard Inc.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Sidebar Cart Backdrop -->
    <div id="sidebar-cart-backdrop"></div>

    <!-- Sidebar Drawer -->
    <div id="sidebar">
        <div class="cart-contents h-100">
            @include('partials.sidebar-cart-contents')
        </div>
    </div>

    <style>
        /* Ensure toast notifications (SweetAlert2 & Toastr) ALWAYS display above mini cart drawer, backdrop, and modals */
        .swal2-container,
        .swal2-container.no-margin-toast,
        body.swal2-toast-shown .swal2-container,
        #toast-container {
            z-index: 2147483647 !important;
        }
        .swal2-container.no-margin-toast,
        body.swal2-toast-shown .swal2-container {
            background-color: transparent !important;
            pointer-events: none !important;
        }
        .swal2-container.no-margin-toast .swal2-popup,
        body.swal2-toast-shown .swal2-container .swal2-popup {
            pointer-events: auto !important;
        }
        .swal2-popup.swal2-toast {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2), 0 8px 10px -6px rgba(0, 0, 0, 0.15) !important;
            border: 1px solid rgba(226, 232, 240, 0.9) !important;
            border-radius: 10px !important;
        }

        /* Mini Cart Modern Drawer */
        #sidebar-cart-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            z-index: 999998;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.28s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.28s;
        }
        #sidebar-cart-backdrop.show {
            opacity: 1;
            visibility: visible;
        }
        body.mini-cart-open {
            overflow: hidden;
        }
        #sidebar {
            position: fixed;
            top: 0;
            right: -430px;
            width: 400px;
            max-width: 92vw;
            height: 100vh;
            background: #ffffff;
            box-shadow: -8px 0 32px rgba(15, 23, 42, 0.16);
            z-index: 999999;
            transition: right 0.32s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            overflow: hidden;
        }
        #sidebar.show {
            right: 0 !important;
        }
        .mini-cart-container {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 100%;
            overflow: hidden;
            background: #ffffff;
        }

        /* Header */
        .mini-cart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            flex-shrink: 0;
        }
        .mini-cart-header-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.08rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .mini-cart-count-badge {
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
        }
        .mini-cart-close-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            line-height: 1;
            cursor: pointer;
            transition: all 0.18s ease;
            padding: 0;
        }
        .mini-cart-close-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
            transform: rotate(90deg);
        }

        /* Shipping Progress Bar */
        .mini-cart-shipping-notice {
            padding: 10px 20px 12px;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
            flex-shrink: 0;
        }
        .mini-cart-shipping-text {
            font-size: 0.78rem;
            color: #334155;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .mini-cart-progress-wrap {
            height: 6px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .mini-cart-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #0284c7, #0958a3);
            border-radius: 10px;
            transition: width 0.4s ease;
        }
        .mini-cart-progress-bar.unlocked {
            background: linear-gradient(90deg, #10b981, #059669);
        }

        /* Items List */
        .mini-cart-items-list {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 14px 18px;
            margin: 0;
        }
        .mini-cart-items-list::-webkit-scrollbar {
            width: 5px;
        }
        .mini-cart-items-list::-webkit-scrollbar-track {
            background: transparent;
        }
        .mini-cart-items-list::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .mini-cart-items-list::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Item Card */
        .mini-cart-item-card {
            display: flex;
            gap: 12px;
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
            background: #ffffff;
            margin-bottom: 12px;
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .mini-cart-item-card:hover {
            border-color: #e2e8f0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .mini-cart-item-thumb {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            border: 1px solid #f1f5f9;
            background: #f8fafc;
            flex-shrink: 0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .mini-cart-item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .mini-cart-item-info {
            flex: 1 1 auto;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .mini-cart-item-title-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }
        .mini-cart-item-title {
            font-size: 0.88rem;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.35;
            text-decoration: none;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.15s ease;
        }
        .mini-cart-item-title:hover {
            color: #0958a3;
            text-decoration: none;
        }
        .mini-cart-item-meta {
            font-size: 0.74rem;
            color: #64748b;
            margin-top: 2px;
        }
        .mini-cart-item-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }
        .mini-cart-action-btn {
            color: #94a3b8;
            background: transparent;
            border: none;
            padding: 4px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            line-height: 1;
            transition: color 0.15s ease, background 0.15s ease;
        }
        .mini-cart-action-btn:hover {
            color: #ef4444;
            background: #fee2e2;
        }
        .mini-cart-action-btn.save-for-later-btn:hover {
            color: #0958a3;
            background: #e0f2fe;
        }
        .mini-cart-item-pricing-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-top: 6px;
        }
        .mini-cart-qty-price-label {
            font-size: 0.82rem;
            color: #475569;
            font-weight: 500;
        }
        .mini-cart-line-subtotal {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0958a3;
        }
        .mini-cart-tier-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            color: #15803d;
            background: #dcfce7;
            padding: 1px 6px;
            border-radius: 4px;
            margin-top: 3px;
        }

        /* Footer */
        .mini-cart-footer {
            flex-shrink: 0;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 16px 20px 20px;
        }
        .mini-cart-summary-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.88rem;
            color: #475569;
            margin-bottom: 6px;
        }
        .mini-cart-summary-line strong {
            color: #0f172a;
            font-weight: 600;
        }
        .mini-cart-summary-total {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            padding-top: 8px;
            margin-top: 8px;
            border-top: 1px dashed #cbd5e1;
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
        }
        .mini-cart-total-amount {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0958a3;
        }
        .mini-cart-subtext {
            color: #94a3b8;
            text-align: center;
            margin: 8px 0 12px;
        }
        .mini-cart-btn-checkout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #ffffff !important;
            background: #0958a3;
            border: none;
            border-radius: 30px;
            box-shadow: 0 4px 12px rgba(9, 88, 163, 0.25);
            text-decoration: none !important;
            transition: transform 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
        }
        .mini-cart-btn-checkout:hover {
            background: #074582;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(9, 88, 163, 0.35);
        }
        .mini-cart-btn-viewcart {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #475569 !important;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 30px;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }
        .mini-cart-btn-viewcart:hover {
            background: #f1f5f9;
            color: #0f172a !important;
            border-color: #94a3b8;
        }
        .mini-cart-trust-badge {
            text-align: center;
            font-size: 0.74rem;
            color: #94a3b8;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        /* Empty State */
        .mini-cart-empty-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
            text-align: center;
            height: 100%;
        }
        .mini-cart-empty-icon-wrap {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            font-size: 2rem;
            margin-bottom: 16px;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Open sidebar drawer
            $(document).on('click', '.open-sidebar', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $('#sidebar').addClass('show');
                $('#sidebar-cart-backdrop').addClass('show');
                $('body').addClass('mini-cart-open');
            });

            // Close sidebar drawer
            $(document).on('click', '#close-sidebar, #sidebar-cart-backdrop', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $('#sidebar').removeClass('show');
                $('#sidebar-cart-backdrop').removeClass('show');
                $('body').removeClass('mini-cart-open');
            });

            // Press ESC to close mini cart
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $('#sidebar').hasClass('show')) {
                    $('#sidebar').removeClass('show');
                    $('#sidebar-cart-backdrop').removeClass('show');
                    $('body').removeClass('mini-cart-open');
                }
            });

            // Hide sidebar when clicking outside
            $(document).on('click', function(e) {
                if ($('#sidebar').hasClass('show')) {
                    if (!$(e.target).closest('#sidebar').length && !$(e.target).closest('.open-sidebar').length) {
                        $('#sidebar').removeClass('show');
                        $('#sidebar-cart-backdrop').removeClass('show');
                        $('body').removeClass('mini-cart-open');
                    }
                }
            });
        });
    </script>

    {{-- @include('frontend.partials.request_product') --}}

    <script type="text/javascript">
        var vsid = "si275232896dfb8";
        (function() {
            var vsjs = document.createElement('script'); vsjs.type = 'text/javascript'; vsjs.async = true; vsjs.setAttribute('defer', 'defer');
            vsjs.src = 'https://www.virtualspirits.com/vsa/chat.js';
            var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(vsjs, s);
        })();
    </script>

    <!-- Search Form Submit Handler -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle desktop search form
            const desktopSearchInput = document.getElementById('searchinput');
            if (desktopSearchInput) {
                desktopSearchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const form = document.getElementById('searchform');
                        if (form && this.value.trim() !== '') {
                            form.submit();
                        }
                    }
                });
            }

            // Handle drawer search form
            const drawerSearchInput = document.getElementById('drawer-searchinput');
            if (drawerSearchInput) {
                drawerSearchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const form = document.getElementById('drawer-searchform');
                        if (form && this.value.trim() !== '') {
                            form.submit();
                        }
                    }
                });
            }

            // Handle mobile search form
            const mobileSearchInput = document.getElementById('mobile-searchinput');
            if (mobileSearchInput) {
                mobileSearchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        const form = document.getElementById('mobile-searchform');
                        if (form && this.value.trim() !== '') {
                            form.submit();
                        }
                    }
                });
            }

            // Popular searches suggestions template
            const popularSuggestionsHtml = `
                <div class="ps-quick-suggestions p-3">
                    <div class="text-muted small font-weight-bold text-uppercase mb-2 d-flex align-items-center" style="font-size: 11px; letter-spacing: 0.5px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger mr-1" style="vertical-align: -2px;"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 3z"/></svg>
                        Popular Searches
                    </div>
                    <div class="d-flex flex-wrap" style="gap: 6px;">
                        <button type="button" class="btn btn-sm rounded-pill quick-search-tag" data-query="Card Printer">Card Printer</button>
                        <button type="button" class="btn btn-sm rounded-pill quick-search-tag" data-query="Embosser">Embosser</button>
                        <button type="button" class="btn btn-sm rounded-pill quick-search-tag" data-query="Wristbands">Wristbands</button>
                        <button type="button" class="btn btn-sm rounded-pill quick-search-tag" data-query="Workstation Cart">Workstation Cart</button>
                        <button type="button" class="btn btn-sm rounded-pill quick-search-tag" data-query="Ribbon">Ribbon</button>
                    </div>
                </div>
            `;

            // Live search on keyup with debounce & spinner
            let debounceTimer;
            let currentSearchXhr = null;

            $("#searchinput").on("input change paste keyup", function (e) {
                // Ignore navigation keys
                if (['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight', 'Enter', 'Escape'].includes(e.key)) {
                    return;
                }

                const searchValue = $(this).val().trim();

                // Toggle dynamic clear button
                if (searchValue.length > 0) {
                    $('#searchClearBtn').css('display', 'inline-flex');
                } else {
                    $('#searchClearBtn').hide();
                    $('#searchSpinner').hide();
                    $('.ps-result__content').html(popularSuggestionsHtml);
                    $('.ps-search--result').addClass('active');
                    return;
                }

                // Clear existing debounce timer and pending AJAX
                clearTimeout(debounceTimer);
                if (currentSearchXhr) {
                    currentSearchXhr.abort();
                }

                // Show spinner
                $('#searchSpinner').show();

                // Set new debounce timer
                debounceTimer = setTimeout(function() {
                    var searchtext = $("#searchinput").val();
                    var getbaseurlpath = $("#getbaseurlpath").val();

                    currentSearchXhr = $.ajax({
                        data: $('#searchform').serialize(),
                        url: getbaseurlpath + "/search-product",
                        method: 'post',
                        success: function(result) {
                            $(".ps-result__content").html(result);
                            $('.ps-search--result').addClass('active');
                        },
                        complete: function() {
                            $('#searchSpinner').hide();
                        }
                    });
                }, 280);
            });

            // Dynamic clear button handler
            $('#searchClearBtn').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $('#searchinput').val('').focus();
                $(this).hide();
                $('#searchSpinner').hide();
                $('.ps-result__content').html(popularSuggestionsHtml);
                $('.ps-search--result').addClass('active');
            });

            // Quick search tags click
            $(document).on('click', '.quick-search-tag', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const query = $(this).data('query');
                $('#searchinput').val(query).trigger('input').focus();
            });

            // Re-open dropdown on focus or click
            $("#searchinput").on("focus click", function () {
                const val = $(this).val().trim();
                if (val.length > 0) {
                    if ($(".ps-result__content").children().length > 0) {
                        $('.ps-search--result').addClass('active');
                    } else {
                        $(this).trigger('input');
                    }
                } else {
                    $('.ps-result__content').html(popularSuggestionsHtml);
                    $('.ps-search--result').addClass('active');
                }
            });

            // Close search dropdown on click outside
            $(document).on("click", function (e) {
                if (!$(e.target).closest("#searchform, .ps-search--result").length) {
                    $('.ps-search--result').removeClass('active');
                    $('.search-result-item').removeClass('keyboard-selected');
                }
            });

            // Keyboard navigation (ArrowDown, ArrowUp, Enter, Escape)
            $("#searchinput").on("keydown", function (e) {
                const isDropdownActive = $('.ps-search--result').hasClass('active');
                const items = $('.ps-search--result .search-result-item');

                if (e.key === 'Escape' || e.key === 'Esc') {
                    $('.ps-search--result').removeClass('active');
                    items.removeClass('keyboard-selected');
                    return;
                }

                if (isDropdownActive && items.length > 0) {
                    let currentIndex = items.index(items.filter('.keyboard-selected'));

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        items.removeClass('keyboard-selected');
                        currentIndex = (currentIndex + 1 < items.length) ? currentIndex + 1 : 0;
                        const selectedItem = items.eq(currentIndex);
                        selectedItem.addClass('keyboard-selected');
                        if (selectedItem[0]) {
                            selectedItem[0].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                        }
                        return;
                    }

                    if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        items.removeClass('keyboard-selected');
                        currentIndex = (currentIndex - 1 >= 0) ? currentIndex - 1 : items.length - 1;
                        const selectedItem = items.eq(currentIndex);
                        selectedItem.addClass('keyboard-selected');
                        if (selectedItem[0]) {
                            selectedItem[0].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                        }
                        return;
                    }

                    if (e.key === 'Enter' || e.keyCode === 13) {
                        const selected = items.filter('.keyboard-selected');
                        if (selected.length > 0 && selected.attr('href')) {
                            e.preventDefault();
                            window.location.href = selected.attr('href');
                            return;
                        }
                    }
                }

                // If Enter pressed and no item is selected, submit the form normally
                if (e.key === 'Enter' || e.keyCode === 13) {
                    if ($(this).val().trim() !== '') {
                        e.preventDefault();
                        $('#searchform').submit();
                    }
                }
            });

            // Voice Search Implementation
            function initVoiceSearch(btnSelector, inputSelector, formSelector) {
                const btn = document.querySelector(btnSelector);
                const input = document.querySelector(inputSelector);
                const form = document.querySelector(formSelector);
                if (!btn || !input) return;

                const $btn = $(btn);
                if (typeof $btn.tooltip === 'function') {
                    $btn.tooltip({
                        placement: 'bottom',
                        trigger: 'hover',
                        container: 'body'
                    });
                }

                const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

                if (!SpeechRecognition) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        toastr.info('Voice search is not supported by your browser. Please try Google Chrome or Microsoft Edge.');
                    });
                    return;
                }

                let recognition;
                try {
                    recognition = new SpeechRecognition();
                } catch (e) {
                    return;
                }

                recognition.continuous = false;
                recognition.interimResults = true;
                recognition.lang = document.documentElement.lang || 'en-US';

                let isListening = false;
                const originalPlaceholder = input.getAttribute('placeholder') || 'Search for products';

                function stopListening() {
                    if (isListening) {
                        try {
                            recognition.stop();
                        } catch (err) {}
                        isListening = false;
                        btn.classList.remove('listening');
                        input.setAttribute('placeholder', originalPlaceholder);
                        if (typeof $btn.tooltip === 'function') {
                            $btn.attr('data-original-title', 'Search by voice');
                        }
                    }
                }

                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    if (typeof $btn.tooltip === 'function') {
                        $btn.tooltip('hide');
                    }

                    if (isListening) {
                        stopListening();
                        return;
                    }

                    try {
                        recognition.start();
                        isListening = true;
                        btn.classList.add('listening');
                        input.setAttribute('placeholder', 'Listening... Speak now');
                        if (typeof $btn.tooltip === 'function') {
                            $btn.attr('data-original-title', 'Listening... Click to stop');
                        }
                        input.focus();
                    } catch (err) {
                        stopListening();
                    }
                });

                recognition.onresult = function(event) {
                    let interimTranscript = '';
                    let finalTranscript = '';

                    for (let i = event.resultIndex; i < event.results.length; ++i) {
                        if (event.results[i].isFinal) {
                            finalTranscript += event.results[i][0].transcript;
                        } else {
                            interimTranscript += event.results[i][0].transcript;
                        }
                    }

                    const transcript = finalTranscript || interimTranscript;
                    if (transcript) {
                        input.value = transcript;
                        $(input).trigger('keyup');
                    }

                    if (finalTranscript && finalTranscript.trim() !== '') {
                        stopListening();
                        setTimeout(function() {
                            if (form && input.value.trim() !== '') {
                                form.submit();
                            }
                        }, 500);
                    }
                };

                recognition.onspeechend = function() {
                    stopListening();
                };

                recognition.onerror = function(event) {
                    stopListening();
                    if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                        if (typeof toastr !== 'undefined') {
                            toastr.warning('Microphone access was denied. Please allow microphone access in your browser settings.');
                        } else {
                            alert('Microphone access was denied. Please allow microphone access in your browser settings.');
                        }
                    }
                };

                recognition.onend = function() {
                    stopListening();
                };
            }
            window.initVoiceSearch = initVoiceSearch;

            // Initialize Voice Search for Desktop, Drawer, and Mobile
            initVoiceSearch('#voiceSearchBtn', '#searchinput', '#searchform');
            initVoiceSearch('#drawerVoiceSearchBtn', '#drawer-searchinput', '#drawer-searchform');
            initVoiceSearch('#mobileVoiceSearchBtn', '#mobile-searchinput', '#mobile-searchform');

            // Make search icon clickable to submit form
            const searchForms = document.querySelectorAll('#searchform, #drawer-searchform, #mobile-searchform');
            searchForms.forEach(form => {
                const searchIcon = form.querySelector('.input-group-text img');
                if (searchIcon) {
                    searchIcon.style.cursor = 'pointer';
                    searchIcon.addEventListener('click', function(e) {
                        e.preventDefault();
                        const input = form.querySelector('input[name="search"]');
                        if (input && input.value.trim() !== '') {
                            form.submit();
                        }
                    });
                }
            });
        });
    </script>

    <!-- Google Translate -->
    <script type="text/javascript">
        function googleTranslateElementInit2() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: false
            }, 'google_translate_element2');
        }

        function doGTranslate(lang_pair) {
            if (lang_pair.value) lang_pair = lang_pair.value;
            if (lang_pair == '') return;
            var lang = lang_pair.split('|')[1];
            var teCombo;
            var sel = document.getElementsByTagName('select');
            for (var i = 0; i < sel.length; i++) {
                if (sel[i].className.indexOf('goog-te-combo') != -1) {
                    teCombo = sel[i];
                    break;
                }
            }
            if (teCombo) {
                teCombo.value = lang;
                teCombo.dispatchEvent(new Event('change'));
            }
        }

        // jQuery event delegation for translation buttons
        $(document).on('click', 'button[data-lang]', function(e) {
            e.preventDefault();
            var lang = $(this).data('lang');
            doGTranslate('en|' + lang);

            // Update active state
            $('button[data-lang]').removeClass('active');
            $(this).addClass('active');
            $('#current-lang-label').text(lang === 'fr' ? 'Fr' : 'En');
        });

        // Set active language button on page load
        $(document).ready(function() {
            // Try multiple times with increasing delays
            var attempts = 0;
            var maxAttempts = 5;
            var delays = [500, 1000, 2000, 3000, 4000];

            function checkLanguage() {
                var currentLang = getCurrentLanguage();

                if (currentLang) {
                    $('button[data-lang]').removeClass('active');
                    var $targetButton = $('button[data-lang="' + currentLang + '"]');
                    if ($targetButton.length > 0) {
                        $targetButton.addClass('active');
                        $('#current-lang-label').text(currentLang === 'fr' ? 'Fr' : 'En');
                        return true; // Success
                    }
                }

                attempts++;
                if (attempts < maxAttempts) {
                    setTimeout(checkLanguage, delays[attempts]);
                } else {
                    $('button[data-lang]').removeClass('active');
                    $('button[data-lang="en"]').addClass('active');
                    $('#current-lang-label').text('En');
                }
                return false;
            }

            // Start checking
            setTimeout(checkLanguage, delays[0]);
        });

        // Function to get current language from Google Translate
        function getCurrentLanguage() {
            var lang = null;
            var teCombo;
            var sel = document.getElementsByTagName('select');

            for (var i = 0; i < sel.length; i++) {
                if (sel[i].className.indexOf('goog-te-combo') != -1) {
                    teCombo = sel[i];
                    if (teCombo && teCombo.value && teCombo.value !== 'en') {
                        lang = teCombo.value;
                    } else if (teCombo && teCombo.value === 'en') {
                        lang = 'en';
                    }
                    break;
                }
            }

            return lang;
        }
    </script>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit2"></script>

    <!-- Contact Us Form Script -->
    @if (!empty($showContactPopupCaptcha))
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <script>
        var contactPopupRecaptchaWidgetId = null;

        function renderContactPopupRecaptcha() {
            var container = document.getElementById('contactuspopup-recaptcha');
            if (!container || contactPopupRecaptchaWidgetId !== null) {
                return;
            }
            if (typeof grecaptcha !== 'undefined' && typeof grecaptcha.ready === 'function') {
                grecaptcha.ready(function () {
                    if (contactPopupRecaptchaWidgetId === null && container.innerHTML.trim() === '') {
                        contactPopupRecaptchaWidgetId = grecaptcha.render(container, {
                            'sitekey': @json(config('services.recaptcha.site_key'))
                        });
                    }
                });
            } else {
                setTimeout(renderContactPopupRecaptcha, 300);
            }
        }

        if (document.getElementById('contactuspopup-recaptcha')) {
            $('#contactuspopup').on('shown.bs.modal', function () {
                renderContactPopupRecaptcha();
            });
        }

        $("#ajaxcontactus").on("submit", function(e) {
            e.preventDefault();
            $("#ajaxcontactresults").html('');
            $("#ajaxcontacterrors").html('');
            if (document.getElementById('contactuspopup-recaptcha') && typeof grecaptcha !== 'undefined' && contactPopupRecaptchaWidgetId !== null && !grecaptcha.getResponse(contactPopupRecaptchaWidgetId)) {
                $("#ajaxcontacterrors").html('Please complete the reCAPTCHA verification.');
                return;
            }
            var $submitBtn = $("#ajaxcontactsubmitbtn");
            $submitBtn.prop('disabled', true).find('.btn-label').text('Sending...');
            $.ajax({
                data:$('#ajaxcontactus').serialize(),
                dataType: "json",
                url : "{{ url('/ajaxcontactrequest') }}",
                method : 'post',
                success:function(response){
                    if(response.errors) {
                        $("#ajaxcontactresults").html('');
                        $("#ajaxcontacterrors").html(response.errors);
                        $submitBtn.prop('disabled', false).find('.btn-label').text('Send Message');
                        if (typeof grecaptcha !== 'undefined' && contactPopupRecaptchaWidgetId !== null) {
                            grecaptcha.reset(contactPopupRecaptchaWidgetId);
                        }
                    }
                    if(response.success) {
                        $("#ajaxcontactresults").html(response.success);
                        window.location.href = response.redirecturl;
                    }
                },
                error:function(){
                    $("#ajaxcontacterrors").html('Something went wrong. Please try again');
                    $submitBtn.prop('disabled', false).find('.btn-label').text('Send Message');
                    if (typeof grecaptcha !== 'undefined' && contactPopupRecaptchaWidgetId !== null) {
                        grecaptcha.reset(contactPopupRecaptchaWidgetId);
                    }
                }
            });
        });

        function ClearForm() {
            if (confirm("Do you want to Cancel the file ?") == true) {
                $("#upload_po_form")[0].reset();
            }
        }
    </script>

    <script>
        function productoptionprice(){
            var price = $('#productoptionid option:selected').data('price');
            var option_description = $('#productoptionid option:selected').data('option_description');
            price = parseFloat(price).toFixed(2);

            var discountPrice = parseFloat($('#productdiscountprice').data('price')).toFixed(2);
            var price = parseFloat(price).toFixed(2);
            var totalDiscountPrice = parseFloat(discountPrice) + parseFloat(price);
            $('#productdiscountprice').html(formatAmount(totalDiscountPrice));
            if (option_description != '') {
                $('#product_description').html(option_description);
            }
            var originalPrice = parseFloat($('#productprice').data('price')).toFixed(2);
            var totalOriginalPrice = parseFloat(originalPrice) + parseFloat(price);
            $('#productprice').html(formatAmount(totalOriginalPrice));

        }
        $(document).ready(function () {
            if($('#productoptionid').length > 0){
                productoptionprice();
            }
        })
    </script>

    <!-- Quote Management Scripts -->
    <script type="text/javascript">
        function addToQuote() {
            var id = $('#pid').val();
            var $qty = $('#qty');
            var raw = $qty.length ? $qty.val() : '1';
            var q = parseInt(raw, 10);
            if (!Number.isFinite(q) || q < 1) {
                q = 1;
            }
            if (q > 100000) {
                q = 100000;
            }
            if ($qty.length) {
                $qty.val(q);
            }
            $.ajax({
                type: "POST",
                dataType: 'json',
                data:$('#productaddtocart').serialize(),
                url: "{{ url('/quote/data/store') }}/"+id,
                success:function(data){
                    myquotecount()
                    if ($.isEmptyObject(data.error)) {
                        toastr.success(data.success)

                        // Redirect to quote list page if redirect URL is provided
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        }
                    }else{
                        toastr.error(data.error)
                    }
                }
            })
        }

        function addToCart(id, qty = 1) {
            var optionId = $('#productoptionid').val() || null;
            var safeQty = parseInt(qty, 10);
            if (!Number.isFinite(safeQty) || safeQty < 1) {
                safeQty = 1;
            }
            if (safeQty > 100000) {
                safeQty = 100000;
            }
            var cartData = {
                    id,
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    qty: safeQty,
                    optionid: optionId,
                };
            var $accJson = $('#accessories_json');
            if ($accJson.length) {
                if (typeof syncProductAccessoriesJson === 'function') {
                    syncProductAccessoriesJson();
                }
                cartData.accessories_json = $accJson.val() || '[]';
            }
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: cartData,
                url: "{{ url('/cart/data/store') }}/"+id,
                success:function(data){
                    if (data.success) {
                        toastr.success( data.message );
                    } else {
                        toastr.error( data.message );
                    }
                    if (data.redirect) {
                        if (/^\/(cart|checkout)(\/|$)/.test(window.location.pathname)) {
                            location.reload();
                        } else {
                            window.location.href = data.redirect;
                        }
                    }
                },
                error:function(xhr){
                    var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error))
                        ? (xhr.responseJSON.message || xhr.responseJSON.error)
                        : 'Could not add to cart.';
                    toastr.error(msg);
                }
            })
        }

        $(document).on('click', '.remove-cartitem, .remove-cart-item', function(e) {
            e.preventDefault();
            var rowId = $(this).data('row-id') || $(this).data('id');
            if (!rowId) {
                return;
            }
            var cartItem = $(this).closest('[data-cartproduct]');
            var productId = cartItem.length ? cartItem.data('cartproduct') : null;

            $.ajax({
                type: "GET",
                dataType: 'json',
                data:{},
                url: "/cart/removecartitem/"+rowId,
                success:function(data){
                    if (data.success) {
                        toastr.success( data.success );
                        refreshcart(data);

                        if (productId) {
                            // Remove corresponding data-storeproduct element from store page
                            $('[data-storeproduct="' + productId + '"]').remove();

                            // Hide corresponding data-productdetailid element from product detail page
                            $('[data-productdetailid="' + productId + '"]').hide();
                        }

                        if (/^\/(cart|checkout)(\/|$)/.test(window.location.pathname)) {
                            location.reload();
                        }
                    }else{
                        toastr.error( data.error || 'Could not remove item' );
                    }
                },
                error: function(xhr) {
                    toastr.error('Error occurred while removing item');
                }
            })
        });

        $(document).on('click', '.save-for-later-btn', function(e) {
            e.preventDefault();
            if ($('meta[name="customer-auth"]').attr('content') !== '1') {
                toastr.info('Please log in to save items for later.');
                return;
            }
            var cartId = $(this).data('id');
            if (!cartId) {
                return;
            }
            $.ajax({
                url: "{{ url('/cart/save-for-later') }}/" + cartId,
                type: "POST",
                dataType: 'json',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.success);
                        refreshcart({ cartCount: response.cartCount });
                        $('#cartitemcount').text(response.cartCount);
                        $.ajax({
                            url: "{{ route('cart.mini') }}",
                            type: "GET",
                            dataType: 'json',
                            success: function(mini) {
                                var html = mini.html || mini.carts;
                                if (html && $('#minicartresults').length) {
                                    $('#minicartresults').html(html);
                                }
                            }
                        });
                        if (/^\/(cart|checkout)(\/|$)/.test(window.location.pathname)) {
                            location.reload();
                        }
                    } else {
                        toastr.error(response.message || 'Could not save for later');
                    }
                },
                error: function(xhr) {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Error occurred while saving item for later';
                    toastr.error(msg);
                }
            });
        });

        function refreshcart(data) {
            var count = parseInt(data.cartCount, 10) || 0;
            $(".cart-count").html(count);
            if (count > 0) {
                $(".cart-count").show();
            } else {
                $(".cart-count").hide();
            }
            if ($('#cartitemcount').length) {
                if (count > 0) {
                    $('#cartitemcount').text(count).show();
                } else {
                    $('#cartitemcount').hide();
                }
            }
            $('.cart-contents').load("{{ route('cart.contents') }}");
            try {
                localStorage.setItem('cancard_cart_updated_at', Date.now().toString());
            } catch (e) {}
        }

        // Cross-device / cross-browser sync on window focus (e.g. Chrome <-> Firefox / Mobile)
        var lastKnownCartCount = parseInt($(".cart-count").first().text().trim(), 10) || 0;
        function syncCartOnFocus() {
            $.ajax({
                type: 'GET',
                url: "{{ route('cart.count') }}",
                dataType: 'json',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(res) {
                    if (res && res.count !== undefined) {
                        var serverCount = parseInt(res.count, 10) || 0;
                        if (serverCount !== lastKnownCartCount) {
                            lastKnownCartCount = serverCount;
                            refreshcart({ cartCount: serverCount });
                            if (/^\/(cart|checkout)(\/|$)/.test(window.location.pathname)) {
                                location.reload();
                            }
                        }
                    }
                }
            });
        }
        $(window).on('focus', syncCartOnFocus);
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                syncCartOnFocus();
            }
        });

        function myquotecount(){
            $.ajax({
                type: 'GET',
                url: "{{ url('/quote-count') }}",
                dataType:'json',
                success:function(response){
                    $(".myquotecount").html(response);
                }
            })
        }
        myquotecount()
    </script>
    <!-- Currency Switcher Script -->
    <script>
        $(document).ready(function() {
            // Set initial currency selection based on user authentication status
            var currentCurrencyCode;
            @if(auth()->check())
                currentCurrencyCode = '{{ auth()->user()->currency ? auth()->user()->currency : "USD" }}';
            @else
                currentCurrencyCode = '{{ isset($currentCurrency) && $currentCurrency ? $currentCurrency->code : "USD" }}';
            @endif

            $('#currency-selector').val(currentCurrencyCode);
            $('.mobile-curr-select').val(currentCurrencyCode);

            function switchCurrencyAjax(currencyCode, errorCallback) {
                $.ajax({
                    url: "{{ route('currency.switch') }}",
                    method: 'POST',
                    data: {
                        '_token': '{{ csrf_token() }}',
                        'currency_code': currencyCode
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Currency switched to ' + response.currency.code);
                            setTimeout(function() {
                                location.reload();
                            }, 400);
                        } else {
                            toastr.error(response.message || 'Failed to switch currency');
                            if (typeof errorCallback === 'function') errorCallback();
                        }
                    },
                    error: function(xhr) {
                        var errorMessage = 'Failed to switch currency';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).join(', ');
                        }
                        toastr.error(errorMessage);
                        if (typeof errorCallback === 'function') errorCallback();
                    }
                });
            }

            // Handle header currency dropdown item click
            $(document).on('click', '.header-curr-item', function(e) {
                e.preventDefault();
                var currencyCode = $(this).data('currency');
                var currentCode = $('#current-curr-label').text().trim();

                if (currencyCode === currentCode) {
                    $('#currencyDropdown').dropdown('toggle');
                    return;
                }

                var originalLabel = $('#current-curr-label').html();
                $('#current-curr-label').html('<svg width="12" height="12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="animation: currSpin 0.7s linear infinite; display: inline-block; vertical-align: middle;"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" stroke-opacity="0.25"/><path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>');

                switchCurrencyAjax(currencyCode, function() {
                    $('#current-curr-label').html(originalLabel);
                });
            });

            // Handle mobile drawer currency change
            $(document).on('change', '.mobile-curr-select', function() {
                var currencyCode = $(this).val();
                switchCurrencyAjax(currencyCode);
            });

            // Handle footer currency change
            $(document).on('change', '#currency-selector', function() {
                var currencyCode = $(this).val();
                var $select = $(this);
                var originalText = $select.find('option:selected').text();
                $select.find('option:selected').text('Loading...');

                switchCurrencyAjax(currencyCode, function() {
                    $select.find('option[value="' + currencyCode + '"]').text(originalText);
                });
            });

            // Position fixed submenus next to their trigger inside scrollable desktop dropdowns
            function positionDesktopSubmenu($submenuItem) {
                if (window.innerWidth < 992) {
                    return;
                }
                var $submenu = $submenuItem.children('.dropdown-menu');
                if (!$submenu.length) {
                    return;
                }

                var itemRect = $submenuItem[0].getBoundingClientRect();
                var submenuEl = $submenu[0];
                var prevVisibility = submenuEl.style.visibility;

                if (window.getComputedStyle(submenuEl).display === 'none') {
                    submenuEl.style.visibility = 'hidden';
                    submenuEl.style.display = 'block';
                }

                // Measure containing block offset (viewport vs ancestor with backdrop-filter like .navbar-scrolled)
                submenuEl.style.top = '0px';
                submenuEl.style.left = '0px';
                var baseRect = submenuEl.getBoundingClientRect();
                var submenuWidth = submenuEl.offsetWidth || 200;
                var submenuHeight = submenuEl.offsetHeight || 0;

                var viewportWidth = window.innerWidth;
                var viewportHeight = window.innerHeight;
                var margin = 12;

                var targetLeft = itemRect.right - 1;
                if (targetLeft + submenuWidth > viewportWidth - margin) {
                    targetLeft = Math.max(margin, itemRect.left - submenuWidth + 1);
                }

                var targetTop = itemRect.top;
                if (targetTop + submenuHeight > viewportHeight - margin) {
                    targetTop = Math.max(margin, viewportHeight - margin - submenuHeight);
                }

                submenuEl.style.top = (targetTop - baseRect.top) + 'px';
                submenuEl.style.left = (targetLeft - baseRect.left) + 'px';
                submenuEl.style.visibility = prevVisibility;
            }

            $('.desktop-header .navbar-nav').on('mouseenter', '.dropdown-submenu', function() {
                positionDesktopSubmenu($(this));
            });

            $('.desktop-header .navbar-nav .nav-item.dropdown > .dropdown-menu').on('scroll', function() {
                var parentRect = this.getBoundingClientRect();
                var $hovered = $(this).find('.dropdown-submenu:hover');
                if ($hovered.length) {
                    var itemRect = $hovered[0].getBoundingClientRect();
                    if (itemRect.bottom > parentRect.top && itemRect.top < parentRect.bottom) {
                        positionDesktopSubmenu($hovered);
                    } else {
                        $hovered.children('.dropdown-menu').hide();
                    }
                } else {
                    $(this).find('.dropdown-submenu > .dropdown-menu').hide();
                }
            });

            $(window).on('scroll resize', function() {
                var $hovered = $('.desktop-header .navbar-nav .dropdown-submenu:hover');
                if ($hovered.length) {
                    positionDesktopSubmenu($hovered);
                }
            });
        });
    </script>

    <script>
        var currencies = {!! json_encode(\App\Models\Currency::active()->ordered()->select('code', 'currency_symbol', 'exchange_rate')->get()) !!};
        function formatAmount(amount) {
            var currencyCode = $('#currency-selector').val();
            var currency = currencies.find(function(currency) {
                return currency.code === currencyCode;
            });
            return currency.currency_symbol + (amount * currency.exchange_rate).toFixed(2);
        }
    </script>

    @stack('scripts')
</body>

</html>


</html>
