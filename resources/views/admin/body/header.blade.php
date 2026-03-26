@php
    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getName();
@endphp
<div id="layout-wrapper">
    <header id="page-topbar">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box">
                    <a href="{{ route('admin.dashboard') }}" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="{{ asset('frontend/img/favicon.ico') }}" alt="" height="30">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset('frontend/img/cancard-logo.png') }}" alt="" height="40">
                        </span>
                    </a>

                    <a href="index.php" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="{{ asset('frontend/img/favicon.ico') }}" alt="" height="30">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset('frontend/img/cancard-logo.png') }}" alt="" height="40">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect" id="vertical-menu-btn">
                    <i class="fa fa-fw fa-bars"></i>
                </button>

            </div>

            <div class="d-flex">

                <div class="dropdown d-none d-lg-inline-block ms-1">
                    <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                        <i class="bx bx-fullscreen"></i>
                    </button>
                </div>

                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="bx bx-user font-size-16 align-middle me-1"></i>
                        <span class="d-none d-xl-inline-block ms-1"
                            key="t-henry">{{ Str::ucfirst(auth()->user()->name) }}</span>
                        <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <a class="dropdown-item" href="{{ route('admin.profile') }}"><i
                                class="bx bx-user font-size-16 align-middle me-1"></i> <span
                                key="t-profile">Profile</span></a>
                        <a class="dropdown-item" href="{{ route('admin.profile') }}"><i
                                class="bx bx-user font-size-16 align-middle me-1"></i> <span key="t-profile">Change
                                Password</span></a>
                        <!--<a class="dropdown-item" href="#"><i class="bx bx-wallet font-size-16 align-middle me-1"></i> <span key="t-my-wallet">My Wallet</span></a>
                                <a class="dropdown-item d-block" href="#"><span class="badge bg-success float-end">11</span><i class="bx bx-wrench font-size-16 align-middle me-1"></i> <span key="t-settings">Settings</span></a>
                                <a class="dropdown-item" href="#"><i class="bx bx-lock-open font-size-16 align-middle me-1"></i> <span key="t-lock-screen">Lock screen</span></a>-->
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="{{ route('admin.logout') }}"><i
                                class="bx bx-power-off font-size-16 align-middle me-1 text-danger"></i> <span
                                key="t-logout">Logout</span></a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ========== Left Sidebar Start ========== -->
    <div class="vertical-menu">

        <div data-simplebar class="h-100">

            <!--- Sidemenu -->
            <div id="sidebar-menu">
                <!-- Left Menu Start -->
                <ul class="metismenu list-unstyled" id="side-menu">
                    @can('admin.dashboard.index')
                        <li class="{{ $route == 'admin.dashboard' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="waves-effect">
                                <i class="bx bx-home-circle"></i>
                                <span key="t-dashboards">Dashboard</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.vendors.index')
                        <li class="{{ $route == 'allvendors' ? 'mm-active' : '' }}">
                            <a href="{{ route('allvendors') }}" class="waves-effect">
                                <i class="bx bx-building-house"></i>
                                <span key="t-ecommerce">Vendors</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.products.index')
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-box"></i>
                                <span key="t-ecommerce">Products</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                @can('admin.products.index')
                                    <li class="{{ $route == 'allproduct' ? 'mm-active' : '' }}"><a href="{{ route('allproduct') }}">Products</a></li>
                                @endcan
                                @can('admin.productcategory.index')
                                    <li class="{{ $route == 'allcategory' ? 'mm-active' : '' }}"><a href="{{ route('allcategory') }}">Category</a></li>
                                @endcan
                                @can('admin.application.index')
                                    <li class="{{ $route == 'allapplications' ? 'mm-active' : '' }}"><a href="{{ route('allapplications') }}">Applications</a></li>
                                @endcan
                                @can('admin.products.import')
                                    <li class="{{ $route == 'productpricingimport' ? 'mm-active' : '' }}"><a href="{{ route('productpricingimport') }}">Pricing Import</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan
                    @can('admin.admins.index')
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-user"></i>
                                <span key="t-ecommerce">Admins</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                @can('admin.admins.index')
                                <li class="{{ $route == 'admin.admins.index' ? 'mm-active' : '' }}"><a href="{{ route('admin.admins.index') }}">List</a></li>
                                @endcan
                                @can('admin.admins.create')
                                    <li class="{{ $route == 'admin.admins.create' ? 'mm-active' : '' }}"><a href="{{ route('admin.admins.create') }}">Add Admin</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan
                    @canany(['admin.customers.index', 'admin.customertype.index', 'admin.customers.import'])
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-group"></i>
                                <span key="t-ecommerce">Customers</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li class="{{ $route == 'allcustomers' ? 'mm-active' : '' }}"><a href="{{ route('allcustomers') }}">Customer</a></li>
                                @can('admin.customertype.index')
                                    <li class="{{ $route == 'allcustomertypes' ? 'mm-active' : '' }}"><a href="{{ route('allcustomertypes') }}">Customer Types</a></li>
                                @endcan
                                @can('admin.customers.import')
                                    <li class="{{ $route == 'customerimport' ? 'mm-active' : '' }}"><a href="{{ route('customerimport') }}">Customer Import</a></li>
                                @endcan
                                @can('admin.customers.import')
                                    <li class="{{ $route == 'customerpricingimport' ? 'mm-active' : '' }}"><a href="{{ route('customerpricingimport') }}">Customer Price Import</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @can('admin.orders.index')
                        <li class="{{ in_array($route, ['adminorders', 'adminorderdetail', 'admin.refunds.index', 'admin.refund.show']) ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-cart"></i>
                                <span key="t-ecommerce">Orders</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li class="{{ $route == 'adminorders' ? 'mm-active' : '' }}">
                                    <a href="{{ route('adminorders') }}">All Orders</a>
                                </li>
                                <li class="{{ in_array($route, ['admin.refunds.index', 'admin.refund.show']) ? 'mm-active' : '' }}">
                                    <a href="{{ route('admin.refunds.index') }}">Refunds</a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    @can('admin.quotes.index')
                        <li class="{{ $route == 'adminmyquotes' ? 'mm-active' : '' }}">
                            <a href="{{ route('adminmyquotes') }}" class="waves-effect">
                                <i class="bx bx-message-dots"></i>
                                <span key="t-ecommerce">Quotes</span>
                            </a>
                        </li>
                    @endcan
                    {{-- <li class="{{ ($route == 'allnews')? 'mm-active' : '' }}">
                                <a href="{{ route('allnews') }}" class="waves-effect">
                                    <i class="bx bx-news"></i>
                                    <span key="t-ecommerce">News</span>
                                </a>
                            </li> --}}

                    @canany(['admin.blog.index', 'admin.blogcategory.index'])
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-news"></i>
                                <span key="t-ecommerce">Blog</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li class="{{ $route == 'allnews' ? 'mm-active' : '' }}"><a href="{{ route('allnews') }}">List</a></li>
                                @can('admin.blogcategory.index')
                                    <li class="{{ $route == 'allblogcategory' ? 'mm-active' : '' }}"><a href="{{ route('allblogcategory') }}">Blog Category</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan
                    @canany(['admin.roles.index', 'admin.roles.create', 'admin.permissions.index'])
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-fingerprint"></i>
                                <span key="t-ecommerce">Roles</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                <li class="{{ $route == 'admin.roles.index' ? 'mm-active' : '' }}"><a href="{{ route('admin.roles.index') }}">List</a></li>
                                @can('admin.roles.create')
                                    <li class="{{ $route == 'admin.roles.create' ? 'mm-active' : '' }}"><a href="{{ route('admin.roles.create') }}">Add Role</a></li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @can('admin.productadvice.index')
                        <li class="{{ $route == 'admin.productadvice.index' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.productadvice.index') }}" class="waves-effect">
                                <i class="bx bx-bulb"></i>
                                <span key="t-ecommerce">Product Request</span>
                            </a>
                        </li>
                    @endcan

                    @can('admin.reviews.index')
                        <li class="{{ $route == 'admin.reviews.index' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.reviews.index') }}" class="waves-effect">
                                <i class="bx bx-star"></i>
                                <span key="t-ecommerce">Reviews</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.testimonials.index')
                        <li class="{{ $route == 'admin.testimonials.index' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.testimonials.index') }}" class="waves-effect">
                                <i class="bx bx-message-square-dots"></i>
                                <span key="t-ecommerce">Testimonials</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.subscribers.index')
                        <li class="{{ $route == 'admin.subscribers.index' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.subscribers.index') }}" class="waves-effect">
                                <i class="bx bx-bell"></i>
                                <span key="t-ecommerce">Newsletter Subscribers</span>
                            </a>
                        </li>
                    @endcan
                    @canany(['admin.currencies.index', 'admin.order-statuses.index', 'admin.settings.index'])
                        <li class="{{ in_array($route, ['admin.currencies.index', 'admin.order-statuses.index', 'admin.settings.index'], true) ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bx-cog"></i>
                                <span key="t-ecommerce">Settings</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                                @can('admin.currencies.index')
                                    <li class="{{ $route == 'admin.currencies.index' ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.currencies.index') }}">Currencies</a>
                                    </li>
                                @endcan
                                @can('admin.order-statuses.index')
                                    <li class="{{ $route == 'admin.order-statuses.index' ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.order-statuses.index') }}">Order status</a>
                                    </li>
                                @endcan
                                @can('admin.settings.index')
                                    <li class="{{ $route == 'admin.settings.index' ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.settings.index') }}">Application settings</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany
                    @can('admin.coupons.index')
                        <li class="{{ $route == 'admin.coupons.index' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.coupons.index') }}" class="waves-effect">
                                <i class="bx bx-package"></i>
                                <span key="t-ecommerce">Promo Codes</span>
                            </a>
                        </li>
                    @endcan

                    {{-- @can('admin.permissions.index')
                        <li>
                            <a href="{{ route('admin.permissions.index') }}"
                                class="waves-effect {{ $route == 'admin.permissions.index' ? 'mm-active' : '' }}">
                                <i class="bx bx-shield"></i>
                                <span key="t-ecommerce">Permissions</span>
                            </a>
                        </li>
                    @endcan --}}
                </ul>
                <?php /*
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-store"></i>
                                    <span key="t-ecommerce">Products</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('productlist') }}" key="t-default">All Products</a></li>
                                    <li><a href="{{ route('addproduct') }}" key="t-saas">Add Product</a></li>
                                    <li><a href="{{ route('categorylist') }}">Categories</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-store"></i>
                                    <span key="t-ecommerce">Orders</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('orderslist') }}" key="t-default">All Orders</a></li>

                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-store"></i>
                                    <span key="t-ecommerce">Customers</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{ route('customerlist') }}" key="t-default">All Customers</a></li>
                                   <li><a href="{{ route('customertypelist') }}" key="t-default">Customer Types</a></li>
                                </ul>
                            </li>
                        </ul>
                         **/
                ?>
            </div>
            <!-- Sidebar -->
        </div>
    </div>
    <!-- Left Sidebar End -->

    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
