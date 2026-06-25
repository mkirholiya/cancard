<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="customer-auth" content="{{ auth()->check() ? '1' : '0' }}">
    <title>@yield('title', 'Cancard Inc. | Healthcare & Industrial Solutions')</title>
    <meta name="description" content="@yield('description', 'Cancard Inc. delivers advanced healthcare and industrial solutions, including medical carts and workstations designed for safety, mobility, and performance.')">
    <meta name="keywords" content="@yield('metakeywords', '')">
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
        </script>
    @endif

    <meta property="og:title" content="Cancard Inc. - Innovative Healthcare Solutions">
    <meta property="og:description" content="Delivering AI-powered healthcare, industrial, and medical solutions across North America.">
    <meta property="og:image" content="https://www.cancard.com/images/social-preview.jpg">
    <meta property="og:url" content="https://www.cancard.com">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Cancard Inc.">

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/fontawesome.min.css') }}" rel="stylesheet">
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
</head>

<body>
    <div class="d-lg-none">
        <div class="drawer-overlay" id="drawerOverlay"></div>
        <aside class="mobile-drawer" id="mobileDrawer">
            <div class="drawer-header d-flex align-items-center justify-content-between px-3">
                <a href="{{ route('homepage') }}"><img src="{{ asset('assets/images/logo.webp') }}" alt="Cancard Logo" width="175" height="50"></a>
                <button class="btn btn-link p-0" id="drawerClose" aria-label="Close menu"><i
                        class="fa fa-times fa-lg text-blue-600"></i></button>
            </div>
            <div class="drawer-body px-3 pb-4">
                <form method="POST" action="{{ route('product.search') }}" class="form-inline mb-3" id="drawer-searchform">
                    @csrf
                    <div class="input-group product-search pt-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white" id="drawer-search">
                                <img src="{{ asset('/assets/images/icons/search.svg')}}" alt="search" />
                            </span>
                        </div>
                        <input type="text" class="form-control rounded-pill bg-white" placeholder="Search for products"
                            name="search" id="drawer-searchinput" value="{{ !empty($searchterm) ? $searchterm : '' }}"
                            aria-label="Search">
                    </div>
                </form>

                <ul class="list-unstyled mb-4">

                    {{-- Products Menu --}}
                    <li class="mb-2 has-submenu">
                        <a href="{{ route('allproductscategory') }}"
                            class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            Products <i class="fa fa-angle-right"></i>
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
                                                <i class="fa fa-angle-right float-right"></i>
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
                                <i class="fa fa-angle-right"></i>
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
                                                        <i class="fa fa-angle-right float-right"></i>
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
                        <a href="{{ route('ruralhealth') }}" class="d-flex justify-content-between align-items-center py-2 font-weight-medium">
                            Rural Health
                        </a>
                    </li>

                    <li class="mb-2">
                        <a class="d-block py-2" href="{{ route('contactus') }}">
                            Contact Us
                        </a>
                    </li>

                    <li class="mb-2">
                        <a class="d-block py-2" href="{{ route('requestquotelist') }}">
                            <img src="{{ asset('assets/images/icons/quote.svg') }}" alt="Quote Icon">
                            My Quote <span id="myquotecount" class="myquotecount badge badge-danger">0</span>
                        </a>
                    </li>
                    @auth
                        <li class="mt-4 mb-2 border-top border-bottom text-center">
                            <a href="{{route('user.logout')}}" class="d-block py-2 text-danger"><i class="fa fa-power-off"></i> Logout</a>
                        </li>
                    @endauth
                </ul>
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
                        <i class="fa fa-bars fa-lg text-blue-600"></i>
                    </button>
                    <a href="{{ route('homepage') }}">
                        <img src="{{ asset('assets/images/logo.webp') }}" alt="Cancard Logo" width="140" height="40" class="mt-n1">
                    </a>
                </div>
                <div class="col-6 text-right pl-0">
                    <button type="button" data-lang="en" title="English" class="btn btn-link nturl notranslate locale h6 active px-1 mb-0">En</button>
                    <button type="button" data-lang="fr" title="French" class="btn btn-link nturl notranslate locale h6 px-1 mb-0">Fr</button>
                    <div id="google_translate_element2"></div>
                    <button type="button" class="open-sidebar position-relative btn btn-link px-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke-width="1.5" stroke="currentColor" class="size-6" style="stroke: black;width: 20px;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"></path>
                        </svg>
                        <span class="cart-count count-primary mini-cart-count">
                            {{ \App\Models\Cart::where('sessionid', session()->getId())->count() }}
                        </span>
                    </button>
                    <a href="#" id="mobileSearchToggle" class="pl-2" aria-controls="mobileSearch"
                        aria-expanded="false"><img src="{{ asset('/assets/images/icons/search.svg') }}" alt="Search" height="18"></a>
                    <a href="{{ route('login') }}" class="pl-1" title="Sign in" aria-label="Sign in"><img src="{{ asset('assets/images/icons/User.svg') }}" alt="" height="22"></a>
                </div>
            </div>
            <div class="mobile-search collapse" id="mobileSearch">
                <form method="POST" action="{{ route('product.search') }}" class="form-inline mb-2" id="mobile-searchform">
                    @csrf
                    <div class="input-group product-search w-100">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-white"><img src="{{ asset('/assets/images/icons/search.svg') }}"
                                    alt="search" /></span>
                        </div>
                        <input type="text" class="form-control rounded-pill bg-white" placeholder="Search for products"
                            name="search" id="mobile-searchinput" value="{{ !empty($searchterm) ? $searchterm : '' }}"
                            aria-label="Search">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Desktop Header -->
    <header class="desktop-header sticky-header d-none d-lg-block">
        <div class="topbar py-2">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('homepage') }}">
                        <img src="{{ asset('assets/images/logo.webp') }}" class="main-logo" alt="Cancard Logo" width="140" height="40">
                    </a>
                    <form method="POST" action="{{ route('product.search') }}" class="form-inline mb-0 ml-2 position-relative" id="searchform">
                        @csrf
                        <div class="input-group product-search">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white" id="basic-addon1">
                                    <img src="{{ asset('/assets/images/icons/search.svg') }}" alt="search" />
                                </span>
                            </div>
                            <input type="text" class="form-control rounded-pill bg-white" placeholder="Search for products"
                                name="search" id="searchinput" value="{{ !empty($searchterm) ? $searchterm : '' }}"
                                aria-label="Search" aria-describedby="basic-addon1" autocomplete="off">
                            <input type="hidden" value="{{ url('/') }}" id="getbaseurlpath" name="getbaseurlpath">
                            @if(!empty($searchterm))
                                <a class="position-absolute p-1 pr-2 end-0 top-0" title="clear search" href="{{ url('/') }}">
                                    <i class="fas fa-times text-muted"></i>
                                </a>
                            @endif

                        </div>
                        <div class="ps-search--result">
                            <div class="ps-result__content"></div>
                        </div>
                    </form>
                    <div class="mr-2">
                        <a href="tel:+18559491110" class="small mb-0"><span class="text-gray">Contact Sales</span>
                            {{-- <i class="fa fa-phone text-primary mr-1"></i> --}}
                            <div translate="no">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                                855-949-1110
                            </div>
                        </a>
                        <a href="mailto:sales@cancard.com" class="small mb-0">
                            {{-- <i class="fa fa-envelope text-primary mr-1"></i>  --}}
                            <div translate="no">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                sales@cancard.com
                            </div>
                        </a>
                    </div>
                    <div class="mr-2">
                        <a href="tel:+18559491110" class="small mb-0"><span class="text-gray">Contact Service</span>
                            {{-- <i class="fa fa-phone text-primary mr-1"></i> --}}
                            <div translate="no">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                                855-949-1110
                            </div>
                        </a>
                        <a href="mailto:service@cancard.com" class="small mb-0">
                            <div translate="no">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width:16px;" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                service@cancard.com
                            </div>
                        </a>
                    </div>

                    <div class="d-flex align-items-center flex-shrink-0">
                        @guest
                        <a href="{{ route('login') }}" class="d-inline-flex align-items-center p-2 text-body text-decoration-none" title="Sign in">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 mr-1 flex-shrink-0" style="width:18px;" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            Sign in
                        </a>
                        @endguest

                        <span class="d-inline-flex align-items-center">
                            <button type="button" data-lang="en" title="English" class="btn btn-link nturl notranslate locale active p-2">En</button>
                            <span class="text-gray-200 align-self-center"> | </span>
                            <button type="button" data-lang="fr" title="French" class="btn btn-link nturl notranslate locale p-2">Fr</button>
                        </span>

                        <button type="button" class="open-sidebar position-relative btn btn-link p-2 d-inline-flex align-items-center" aria-label="Open shopping cart">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 flex-shrink-0" style="stroke: black;width: 28px;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"></path>
                            </svg>
                            <span class="cart-count count-primary">
                                {{ \App\Models\Cart::where('sessionid', session()->getId())->sum('qty') }}
                            </span>
                        </button>
                    </div>
                    @auth
                        <div class="dropdown d-inline-block">
                            <a class="dropdown-toggle mr-1 no-caret" type="button" id="dropdownMenuButton"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="badge rounded-circle bg-primary text-white py-2 px-1 mr-2 profile-icon-hover">
                                    @if (auth()->user()->name)
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', auth()->user()->name)[count(explode(' ', auth()->user()->name)) - 1], 0, 1)) }}
                                    @else
                                        {{ strtoupper(substr(auth()->user()->email, 0, 1)) }}
                                    @endif
                                </span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('profile')}}"> <i class="fas fa-user mr-2 fa-fw"></i> My Profile</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('addresses')}}"> <i class="fas fa-map-marker-alt mr-2 fa-fw"></i> Addresses</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('favorites')}}"> <i class="fas fa-heart mr-2 fa-fw"></i> Favorites</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('orders')}}"> <i class="fas fa-sticky-note mr-2 fa-fw"></i> Orders</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('myquotes')}}"> <i class="fas fa-quote-right mr-2 fa-fw"></i> Quotes</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('paymentsetting')}}"> <i class="fas fa-fw fa-money-bill-1 mr-2 fa-fw"></i> Payment Settings</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('security')}}"> <i class="fas fa-shield-alt mr-2 fa-fw"></i> Security</a>
                                <a class="dropdown-item" style="color:#425f9d !important;margin: 8px 0px;" href="{{route('user.logout')}}"> <i class="fas fa-sign-out-alt mr-2 fa-fw"></i> Sign Out</a>
                            </div>
                        </div>
                    @endauth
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
                        <a class="nav-link dropdown-toggle {{ Request::routeIs('categorydetail') ? 'menuactive' : '' }}" href="{{ route('allproductscategory') }}">Products</a>
                        <div class="dropdown-menu">
                            @foreach($headercategories as $category)
                                @if($category->parentid == null)
                                    @if($category->slug == 'ai-powered-population-health-management-solution')
                                        @continue
                                    @endif
                                    @if(!empty($category->subcategories) && $category->subcategories->count() > 0)
                                        <div class="dropdown-submenu position-relative">
                                            <a class="dropdown-item dropdown-toggle" href="{{ route('categorydetail', $category->slug) }}">
                                                {{ $category->name }}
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
                                                    <a class="dropdown-item dropdown-toggle" href="{{ route('categorydetail', $category->slug) }}">
                                                        {{ $category->name }}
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
                        <a class="nav-link {{ Request::routeIs('servicesupport') ? 'menuactive' : '' }}" href="{{ route('servicesupport') }}">Support</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('store') ? 'menuactive' : '' }}" href="{{ route('store') }}">E-Store</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('ruralhealth') ? 'menuactive' : '' }}" href="{{ route('ruralhealth') }}">Rural Health</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('categorydetail') && Request::segment(2) == 'metal-tags' ? 'menuactive' : '' }}" href="{{ url('/category/metal-tags') }}">Metal Tags</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative {{ Request::routeIs('requestquotelist') ? 'menuactive' : '' }}" href="{{ route('requestquotelist') }}">
                            <img src="{{ asset('assets/images/icons/quote.svg') }}" alt="Quote Icon">
                            My Quote (<span id="myquotecount" class="myquotecount" style="right:-12px">0</span>)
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
                        <a href="#" data-toggle="modal" data-target="#uploadPOModal" class="btn btn-primary text-white rounded-pill py-1 px-2 mt-2" style="font-size: 14px">Upload PO</a>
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
                            <h3 class="newsletter-title mb-3">Join Our Newsletter</h3>
                            <form class="newsletter-form" route="{{ route('subscribe') }}" id="newsletter-form">
                                @csrf
                                <div class="input-group">
                                    <input type="email" name="email" class="form-control form-control-lg p-4" placeholder="Enter your email address" required>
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
                            <h4 class="help-title mb-3">Need Help</h4>
                            <div class="">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div>
                                            <a href="tel:+18559491110" class="help-label"><i class="fa fa-phone"></i>&nbsp;&nbsp; 855-949-1110</a>
                                            <p class="help-hours mb-0">Monday - Friday: 8:30-17:00</p>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div>
                                            <a href="mailto:service@cancard.com" class="help-label"><i class="far fa-envelope"></i>&nbsp;&nbsp; service@cancard.com</a>
                                        </div>
                                        <div>
                                            <a href="mailto:sales@cancard.com" class="help-label"><i class="fas fa-envelope"></i>&nbsp;&nbsp; sales@cancard.com</a>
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
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="modal-title" style="color: #2f5cbe !important;">Upload Purchase Order</p>
                    <button data-dismiss="modal" style="font-weight: bold;position: absolute;right: 10px;top: 4px;border: none;background-color: transparent;cursor: pointer;font-size: 22px;">&times;</button>
                </div>
                <div class="modal-body py-5 pl-5">
                    <form action="{{ route('checkoutstore') }}" method="POST" enctype="multipart/form-data" id="upload_po_form">
                        @csrf
                        <input type="hidden" name="purchaseno" id="purchaseno" value="{{ '' }}">
                        <input type="hidden" name="from_po_upload" id="from_po_upload" value="from_po_upload">
                        <input type="hidden" name="payment_type" id="payment_type" value="Purchase Order">
                        <label style="color: #2f5cbe !important;">Select PO</label>
                        <div class="row">
                            <div class="col-7 ">
                                <input type="file" required name="purchasedoc" id="po_file" accept="application/pdf">
                                <span class="text-muted" style="font-size: 14px;position: absolute;left: 19px;top: 45px;">-----Only PDF format acceptable-----</span>
                            </div>
                            <div class="col-1"></div>
                            <div class="col-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="row pt-4">
                    <div class="col-7"></div>
                    <div class="col-1"></div>
                    <div class="col-4">
                        <button type="button" class="btn" onclick="ClearForm()">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Us Popup Modal -->
    <div class="modal fade" id="contactuspopup" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ps-quickview">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="wrap-modal-slider container-fluid ps-quickview__body p-0">
                        <button class="close ps-quickview__close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <div class="ps-product--detail">
                            <div class="row">
                                <div class="col-12 col-xl-12 contactuspopupform">
                                    <h4>Contact Us</h4>
                                    <div class="text contact-form-block">
                                        <div class="contactform">
                                            <form method="post" action="{{route('ajaxcontactrequest')}}" id="ajaxcontactus">
                                                @csrf
                                                <div class="form-group">
                                                    <input class="form-control" type="text" name="fullname" placeholder="Your name*" required>
                                                </div>
                                                <div class="form-group">
                                                    <input class="form-control" type="email" name="email" placeholder="Your email*" required>
                                                </div>
                                                <div class="form-group">
                                                    <input class="form-control" type="tel" name="phoneno" placeholder="Your Phone">
                                                </div>
                                                <div class="form-group">
                                                    <textarea class="form-control textarea" name="message" placeholder="Your message*" required></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <input class="btn btn-primary contact-btn" type="submit" name="" value="Submit">
                                                </div>
                                                <div id='ajaxcontacterrors'></div>
                                                <div id='ajaxcontactresults'></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Contact Button -->
    <div class="homeinquirybtn"><a style="border-radius: 10px; border: 0px;" href="#" class="btn btn-secondary" data-toggle="modal" data-target="#contactuspopup"><i class="fa fa-envelope"></i> Contact Us</a></div>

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
                        <div class="col-6 col-md-12">
                            <p class="d-block text-light mb-0">USA Office</p>
                            <span class="text-gray-300 contact-addresses">1350 Avenue of the Americas, <br>FL 2, New York, NY 10019</span>
                        </div>
                    </div>

                    <h5 class="footer-heading text-light">Follow us</h5>
                    <div class="share-icons">
                        <a class="mr-2 bg-white text-dark rounded-circle d-inline-block px-1 py-2 text-center" target="_blank" href="https://www.facebook.com/Cancard-Inc-109653311606794" aria-label="Follow us on Facebook">
                            <i class="fab fa-facebook-f fa-fw"></i>
                        </a>
                        <a class="mr-2 bg-white text-dark rounded-circle d-inline-block px-1 py-2 text-center" target="_blank" href="https://www.linkedin.com/company/cancard-inc-" aria-label="Follow us on LinkedIn">
                            <i class="fab fa-linkedin-in fa-fw"></i>
                        </a>
                        <a class="mr-2 bg-white text-dark rounded-circle d-inline-block px-1 py-2 text-center" target="_blank" href="https://www.youtube.com/@cancardinc.7857" aria-label="Follow us on YouTube">
                            <i class="fab fa-youtube fa-fw"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <img src="{{ asset('assets/images/logo-white.png') }}" alt="Cancard Logo" height="40"
                        class="footer-logo">
                    <p class="copyright-text mb-0">Copyright © 2026 Tracking and Identity Solutions - Cancard Inc.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Sidebar -->
    <div id="sidebar" class="p-2">
        <div class="bg-white border py-3 px-4" style="border-radius: 24px;">
            <div class="sidebar-heading text-white d-flex justify-content-between align-items-center pb-2 border-bottom">
                <h5>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="stroke: black;width: 30px;vertical-align: bottom;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"></path>
                    </svg>
                    Shopping Cart
                </h5>
                <button type="button" class="text-dark px-2 btn btn-link p-0" id="close-sidebar" aria-label="Close shopping cart">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="cart-contents">
                @include('partials.sidebar-cart-contents')
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.open-sidebar').on('click', function (e) {
                e.stopPropagation();
                $('#sidebar').addClass('show');
            });
            $('#close-sidebar').on('click', function (e) {
                e.stopPropagation();
                $('#sidebar').removeClass('show');
            });

            // Hide sidebar when clicking outside
            $(document).on('click', function(e) {
                // Check if click is outside the sidebar and not on the cart button
                if (!$(e.target).closest('#sidebar').length && !$(e.target).closest('.open-sidebar').length) {
                    $('#sidebar').removeClass('show');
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

            // Live search on keyup with debounce
            let debounceTimer;
            $("#searchinput").on("change paste keyup", function () {
                // Clear existing debounce timer
                clearTimeout(debounceTimer);

                const searchValue = $(this).val().trim();

                // Set new debounce timer
                debounceTimer = setTimeout(function() {
                    if (searchValue.length > 0) {
                        $('.ps-search--result').addClass('active');
                        var searchtext = $("#searchinput").val();
                        var getbaseurlpath = $("#getbaseurlpath").val();

                        $.ajax({
                            data: $('#searchform').serialize(),
                            url: getbaseurlpath + "/search-product",
                            method: 'post',
                            success: function(result) {
                                $(".ps-result__content").html(result);
                            }
                        });
                    } else {
                        $('.ps-search--result').removeClass('active');
                    }
                }, 300); // 300ms debounce delay
            });

            // Hide results when mouse leaves
            $('.ps-search--result').on('mouseleave', function (e) {
                $(this).removeClass('active');
            });

            // Submit form on Enter key
            $("#searchinput").on('keypress', function(e) {
                if (e.key === 'Enter' || e.keyCode === 13) {
                    e.preventDefault();
                    if ($(this).val().trim() !== '') {
                        $('#searchform').submit();
                    }
                }
            });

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
                        return true; // Success
                    }
                }

                attempts++;
                if (attempts < maxAttempts) {
                    setTimeout(checkLanguage, delays[attempts]);
                } else {
                    $('button[data-lang]').removeClass('active');
                    $('button[data-lang="en"]').addClass('active');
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
    <script>
        $("#ajaxcontactus").on("submit", function(e) {
            e.preventDefault();
            $("#ajaxcontactresults").html('');
            $("#ajaxcontacterrors").html('');
            $.ajax({
                data:$('#ajaxcontactus').serialize(),
                dataType: "json",
                url : "{{ url('/ajaxcontactrequest') }}",
                method : 'post',
                success:function(response){
                    if(response.errors) {
                        $("#ajaxcontactresults").html('');
                        $("#ajaxcontacterrors").html(response.errors);
                    }
                    if(response.success) {
                        $("#ajaxcontactresults").html(response.success);
                        window.location.href = response.redirecturl;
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
            if (q > 999) {
                q = 999;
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
            if (safeQty > 999) {
                safeQty = 999;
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
                        window.location.href = data.redirect;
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

        $(document).on('click', '.remove-cartitem', function(e) {
            e.preventDefault();
            var rowId = $(this).data('row-id');
            var cartItem = $(this).closest('[data-cartproduct]');
            var productId = cartItem.data('cartproduct');

            $.ajax({
                type: "GET",
                dataType: 'json',
                data:{},
                url: "/cart/removecartitem/"+rowId,
                success:function(data){
                    if (data.success) {
                        toastr.success( data.success );
                        refreshcart(data);

                        // Remove corresponding data-storeproduct element from store page
                        $('[data-storeproduct="' + productId + '"]').remove();

                        // Hide corresponding data-productdetailid element from product detail page
                        $('[data-productdetailid="' + productId + '"]').hide();
                    }else{
                        toastr.error( data.error );
                    }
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
                        if (/\/cart\/?$/.test(window.location.pathname)) {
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
            $(".cart-count").html(data.cartCount);
            $('.cart-contents').load("{{ route('cart.contents') }}");
        }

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

            // Handle currency change
            $(document).on('change', '#currency-selector', function() {
                var currencyCode = $(this).val();

                // Show loading state
                var $select = $(this);
                var originalText = $select.find('option:selected').text();
                $select.find('option:selected').text('Loading...');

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
                            // Show success message
                            toastr.success('Currency switched to ' + response.currency.code);

                            // Reload page to update all prices
                            setTimeout(function() {
                                location.reload();
                            }, 500);
                        } else {
                            toastr.error(response.message || 'Failed to switch currency');
                            // Restore original text on error
                            $select.find('option[value="' + currencyCode + '"]').text(originalText);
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
                        // Restore original text on error
                        $select.find('option[value="' + currencyCode + '"]').text(originalText);
                    }
                });
            });
        });
    </script>

    <script>
        var currencies = {!! json_encode(\App\Models\Currency::select('code', 'currency_symbol', 'exchange_rate')->get()) !!};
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
