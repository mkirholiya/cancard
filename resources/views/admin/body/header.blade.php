@php
    $route = Route::current() ? Route::current()->getName() : '';

    $isCatalog = request()->routeIs(
        'allproduct',
        'addproduct',
        'editproduct',
        'storeproduct',
        'updateproduct',
        'deleteproduct',
        'exportproducts',
        'productpricingimport',
        'productpricingimportprocess',
        'products.search',
        'allcategory',
        'addcategory',
        'editcategory',
        'insertcategory',
        'updatecategory',
        'deletecategory',
        'allapplications',
        'addapplication',
        'editapplication',
        'updateapplication',
        'deleteapplication',
    );
    $isVendors = request()->routeIs('allvendors', 'editvendor', 'updatevendor', 'addvendor', 'deletevendor');
    $isSales = request()->routeIs(
        'adminorders',
        'adminorderdetail',
        'admin.invoice',
        'adminorderupdate',
        'admin.refunds.index',
        'admin.refund.show',
        'admin.refund.process',
        'adminOrderInvoiceTypeUpdate',
        'updatetrackingdetails',
    );
    $isQuotes = request()->routeIs('adminmyquotes', 'adminmyquotedetail', 'deletequote', 'admin.quotes.upload');
    $isCustomers = request()->routeIs(
        'allcustomers',
        'addcustomer',
        'storecustomer',
        'editcustomer',
        'updatecustomer',
        'customerimport',
        'customerimportprocess',
        'customerpricing',
        'updatecustomerpricing',
        'customerpricingimport',
        'customerpricingimportprocess',
        'customers.search',
        'allcustomertypes',
        'addcustomertype',
        'editcustomertype',
        'updatecustomertype',
        'deletecustomertype',
        'admin.credit-approvals.*',
    );
    $isBlog = request()->routeIs(
        'allnews',
        'addnews',
        'storenews',
        'editnews',
        'updatenews',
        'deletenews',
        'allblogcategory',
        'addblogcategory',
        'insertblogcategory',
        'editblogcategory',
        'updateblogcategory',
        'deleteblogcategory',
    );
    $isAccess = request()->routeIs('admin.admins.*', 'admin.roles.*', 'admin.permissions.*');
    $isSettings = request()->routeIs(
        'admin.currencies.*',
        'admin.order-statuses.*',
        'admin.settings.*',
        'admin.email-templates.*',
    );

    $productCategoryRoutes = [
        'allcategory',
        'addcategory',
        'editcategory',
        'insertcategory',
        'updatecategory',
        'deletecategory',
        'checkcategoryslug',
        'getsubcategories',
        'categories.search',
    ];
    $applicationRoutes = [
        'allapplications',
        'addapplication',
        'editapplication',
        'updateapplication',
        'deleteapplication',
        'checkapplicationslug',
    ];
    $homepageSliderRoutes = [
        'allhomepagesliders',
        'addhomepageslider',
        'edithomepageslider',
        'updatehomepageslider',
        'deletehomepageslider',
    ];
    $blogCategoryRoutes = [
        'allblogcategory',
        'addblogcategory',
        'insertblogcategory',
        'editblogcategory',
        'updateblogcategory',
        'deleteblogcategory',
        'checkblogcategoryslug',
    ];
    $customerTypeRoutes = [
        'allcustomertypes',
        'addcustomertype',
        'editcustomertype',
        'updatecustomertype',
        'deletecustomertype',
    ];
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

                    <a href="{{ route('admin.dashboard') }}" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="{{ asset('frontend/img/favicon.ico') }}" alt="" height="30">
                        </span>
                        <span class="logo-lg">
                            <img src="{{ asset('frontend/img/cancard-logo.png') }}" alt="" height="40">
                        </span>
                    </a>
                </div>

                <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect"
                    id="vertical-menu-btn">
                    <i class="fa fa-fw icon-bars"></i>
                </button>

            </div>

            <div class="d-flex">
                {{-- view website button --}}

                <div class="dropdown d-inline-block ms-1">
                    <a href="{{ route('homepage') }}" target="_blank"
                        class="btn header-item noti-icon waves-effect admin-notif-bell-wrap" title="View website">
                        <i class="icon-mdi-open-in-new font-size-20"></i> &nbsp; Website
                    </a>
                </div>

                @auth('admin')
                    @php
                        $_admin = auth('admin')->user();
                        $_adminNotifications = $_admin->notifications()->latest()->limit(15)->get();
                        $_adminUnreadCount = $_admin->unreadNotifications()->count();
                    @endphp
                    <div class="dropdown d-inline-block ms-1">
                        <button type="button" class="btn header-item noti-icon waves-effect admin-notif-bell-wrap"
                            id="admin-header-notifications" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false" title="Notifications">
                            <i class="icon-mdi-bell-outline font-size-20"></i>
                            @if ($_adminUnreadCount > 0)
                                <span
                                    class="badge rounded p-0 bg-danger admin-notif-badge">{{ $_adminUnreadCount > 99 ? '99+' : $_adminUnreadCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-0 shadow-lg admin-notif-dropdown"
                            aria-labelledby="admin-header-notifications">
                            <div
                                class="admin-notif-header d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                <span class="fw-semibold small text-dark mb-0">Notifications</span>
                                @if ($_adminUnreadCount > 0)
                                    <form method="post" action="{{ route('admin.notifications.mark-all-read') }}"
                                        class="mb-0">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-link btn-sm text-primary p-0 small text-decoration-none">
                                            Mark all read
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <div class="admin-notif-scroll">
                                @forelse ($_adminNotifications as $n)
                                    @php
                                        $d = $n->data ?? [];
                                        $type = $d['type'] ?? '';
                                        $title = $d['title'] ?? (($type === 'brochure_request') ? ('Brochure Request' . (!empty($d['product_name']) ? ': ' . $d['product_name'] : '')) : 'Notification');
                                        $body = $d['body'] ?? ($d['message'] ?? '');
                                        $isUnread = $n->read_at === null;
                                        $icon = 'icon-mdi-bell-outline';
                                        if ($type === 'customer_registered') {
                                            $icon = 'icon-mdi-account-plus-outline';
                                        } elseif ($type === 'quote_submitted') {
                                            $icon = 'icon-mdi-file-document-outline';
                                        } elseif ($type === 'brochure_request' || str_contains(strtolower($title), 'brochure')) {
                                            $icon = 'icon-mdi-file-pdf-box';
                                        } elseif ($type === 'service_ticket_created' || $type === 'service_ticket' || str_contains(strtolower($title), 'service ticket')) {
                                            $icon = 'icon-mdi-tools';
                                        }
                                    @endphp
                                    <a href="{{ route('admin.notifications.read', ['id' => $n->id]) }}"
                                        class="admin-notif-item {{ $isUnread ? 'admin-notif-item--unread' : '' }}">
                                        <span class="admin-notif-icon" aria-hidden="true"><i
                                                class="mdi {{ $icon }}"></i></span>
                                        <span class="admin-notif-body">
                                            <span class="d-block small fw-semibold text-dark">{{ $title }}</span>
                                            @if ($body !== '')
                                                <span
                                                    class="d-block text-muted small mt-1">{{ \Illuminate\Support\Str::limit($body, 140) }}</span>
                                            @endif
                                            <span
                                                class="admin-notif-meta d-block">{{ $n->created_at ? $n->created_at->diffForHumans() : '' }}</span>
                                        </span>
                                    </a>
                                @empty
                                    <div class="py-5 px-3 text-center text-muted small">
                                        <i class="icon-mdi-bell-off-outline d-block mb-2 font-size-24 text-muted"></i>
                                        No notifications yet
                                    </div>
                                @endforelse
                            </div>
                            <div class="admin-notif-footer text-center border-top py-2 bg-light">
                                <a href="{{ route('admin.notifications.index') }}"
                                    class="small text-primary text-decoration-none fw-medium">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth

                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="icon-mdi-account-circle-outline font-size-18 align-middle me-1"></i>
                        <span class="d-none d-xl-inline-block"
                            key="t-henry">{{ Str::ucfirst((auth('admin')->user() ?? auth()->user())->name ?? 'Admin') }}</span>
                        <i class="icon-mdi-chevron-down d-none d-xl-inline-block"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <a class="dropdown-item" href="{{ route('admin.profile') }}"><i
                                class="icon-mdi-account-outline font-size-16 align-middle me-1"></i> <span
                                key="t-profile">Profile</span></a>
                        <a class="dropdown-item" href="{{ route('admin.profile') }}"><i
                                class="icon-mdi-lock-reset font-size-16 align-middle me-1"></i> <span
                                key="t-profile">Change
                                Password</span></a>
                        @can('admin.settings.index')
                            <a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i
                                    class="icon-mdi-cog-outline font-size-16 align-middle me-1"></i>
                                <span>Settings</span></a>
                        @endcan
                        @auth('admin')
                            <a class="dropdown-item" href="{{ route('admin.notifications.index') }}"><i
                                    class="icon-mdi-bell-outline font-size-16 align-middle me-1"></i>
                                <span>Notifications</span></a>
                        @endauth
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="{{ route('admin.logout') }}"><i
                                class="icon-mdi-logout font-size-16 align-middle me-1 text-danger"></i> <span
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
            <div id="sidebar-menu" class="sidebar-menu-renewed">
                <ul class="metismenu list-unstyled" id="side-menu">

                    @can('admin.dashboard.index')
                        <li class="menu-title">Overview</li>
                        <li class="{{ $route == 'admin.dashboard' ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="waves-effect">
                                <i class="icon-mdi-view-dashboard-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                    @endcan

                    {{-- @canany(['admin.vendors.index', 'admin.products.index', 'admin.productcategory.index', 'admin.application.index', 'admin.products.import'])
                        <li class="menu-title">Catalog</li>
                    @endcanany --}}
                    {{-- @can('admin.vendors.index')
                        <li class="{{ $isVendors ? 'mm-active' : '' }}">
                            <a href="{{ route('allvendors') }}" class="waves-effect">
                                <i class="icon-mdi-domain sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Vendors</span>
                            </a>
                        </li>
                    @endcan --}}
                    @can('admin.products.index')
                        <li class="{{ $isCatalog ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-sitemap sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Products &amp; taxonomy</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ $isCatalog ? 'true' : 'false' }}">
                                @can('admin.products.index')
                                    <li
                                        class="{{ in_array($route, ['allproduct', 'addproduct', 'editproduct', 'storeproduct', 'updateproduct', 'deleteproduct', 'exportproducts', 'products.search'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allproduct') }}">All products</a>
                                    </li>
                                @endcan
                                @can('admin.productcategory.index')
                                    <li class="{{ in_array($route, $productCategoryRoutes, true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allcategory') }}">Categories</a>
                                    </li>
                                @endcan
                                @can('admin.application.index')
                                    <li class="{{ in_array($route, $applicationRoutes, true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allapplications') }}">Applications</a>
                                    </li>
                                @endcan
                                @can('admin.products.import')
                                    <li
                                        class="{{ in_array($route, ['productpricingimport', 'productpricingimportprocess'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('productpricingimport') }}">Pricing import</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcan

                    @canany(['admin.customers.index', 'admin.customertype.index', 'admin.customers.import'])
                        @php
                            $_pendingCreditCount =
                                \App\Models\CreditApproval::where('status', 'pending')->count() ?:
                                \App\Models\User::where('is_credit_approve', 'pending')->count();
                        @endphp
                        <li class="{{ $isCustomers ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-account-group-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Customers</span>
                                @if ($_pendingCreditCount > 0)
                                    <span class="badge rounded-pill bg-warning text-dark font-size-11"
                                        style="margin-left: 8px; vertical-align: middle;">{{ $_pendingCreditCount }}</span>
                                @endif
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ $isCustomers ? 'true' : 'false' }}">
                                @can('admin.customers.index')
                                    <li
                                        class="{{ in_array($route, ['allcustomers', 'addcustomer', 'storecustomer', 'editcustomer', 'updatecustomer', 'customerpricing', 'updatecustomerpricing', 'admin.customer.orders', 'admin.customer.quotes'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allcustomers') }}">All customers</a>
                                    </li>
                                    <li
                                        class="{{ in_array($route, ['admin.credit-approvals.index'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.credit-approvals.index') }}">Credit Approvals</a>
                                    </li>
                                @endcan
                                @can('admin.customertype.index')
                                    <li class="{{ in_array($route, $customerTypeRoutes, true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allcustomertypes') }}">Customer types</a>
                                    </li>
                                @endcan
                                @can('admin.customers.import')
                                    <li
                                        class="{{ in_array($route, ['customerimport', 'customerimportprocess'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('customerimport') }}">Customer import</a>
                                    </li>
                                @endcan
                                @can('admin.customers.import')
                                    <li
                                        class="{{ in_array($route, ['customerpricingimport', 'customerpricingimportprocess'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('customerpricingimport') }}">Customer price import</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    @canany(['admin.service-tickets.index'])
                        <li class="{{ request()->routeIs('admin.service-tickets.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.service-tickets.index') }}" class="waves-effect">
                                <i class="icon-mdi-tools sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Service Tickets</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['admin.orders.index', 'admin.quotes.index', 'admin.coupons.index',
                        'admin.brochure-requests.index'])
                        <li class="menu-title">Sales</li>
                    @endcanany
                    @can('admin.orders.index')
                        <li class="{{ $isSales ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-cart-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Orders</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ $isSales ? 'true' : 'false' }}">
                                <li
                                    class="{{ in_array($route, ['adminorders', 'adminorderdetail', 'admin.invoice', 'adminorderupdate'], true) ? 'mm-active' : '' }}">
                                    <a href="{{ route('adminorders') }}">All orders</a>
                                </li>
                                <li
                                    class="{{ in_array($route, ['admin.refunds.index', 'admin.refund.show'], true) ? 'mm-active' : '' }}">
                                    <a href="{{ route('admin.refunds.index') }}">Refunds</a>
                                </li>
                            </ul>
                        </li>
                    @endcan
                    @can('admin.quotes.index')
                        <li class="{{ $isQuotes ? 'mm-active' : '' }}">
                            <a href="{{ route('adminmyquotes') }}" class="waves-effect">
                                <i class="icon-mdi-file-document-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Quotes</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.coupons.index')
                        <li class="{{ request()->routeIs('admin.coupons.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.coupons.index') }}" class="waves-effect">
                                <i class="icon-mdi-ticket-percent-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Promo codes</span>
                            </a>
                        </li>
                    @endcan
                    @canany(['admin.brochure-requests.index', 'admin.brochure-requests.delete',
                        'admin.brochure-requests.export'])
                        <li class="{{ request()->routeIs('admin.brochure.requests') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.brochure.requests') }}" class="waves-effect">
                                <i class="icon-mdi-file-document-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Brochure requests</span>
                            </a>
                        </li>
                    @endcanany

                    @canany(['admin.blog.index', 'admin.blogcategory.index', 'admin.productadvice.index',
                        'admin.reviews.index', 'admin.testimonials.index', 'admin.subscribers.index'])
                        <li class="menu-title">Content &amp; engagement</li>
                    @endcanany
                    @canany(['admin.blog.index', 'admin.blogcategory.index'])
                        <li class="{{ $isBlog ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-newspaper-variant-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Blog</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ $isBlog ? 'true' : 'false' }}">
                                @can('admin.blog.index')
                                    <li
                                        class="{{ in_array($route, ['allnews', 'addnews', 'storenews', 'editnews', 'updatenews', 'deletenews', 'checknewsslug'], true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allnews') }}">Posts</a>
                                    </li>
                                @endcan
                                @can('admin.blogcategory.index')
                                    <li class="{{ in_array($route, $blogCategoryRoutes, true) ? 'mm-active' : '' }}">
                                        <a href="{{ route('allblogcategory') }}">Categories</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany
                    @can('admin.productadvice.index')
                        <li class="{{ request()->routeIs('admin.productadvice.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.productadvice.index') }}" class="waves-effect">
                                <i class="icon-mdi-lightbulb-on-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Product requests</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.application.index')
                        <li class="{{ in_array($route, $homepageSliderRoutes, true) ? 'mm-active' : '' }}">
                            <a href="{{ route('allhomepagesliders') }}" class="waves-effect">
                                <i class="icon-mdi-image-multiple-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Homepage sliders</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.reviews.index')
                        <li class="{{ request()->routeIs('admin.reviews.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.reviews.index') }}" class="waves-effect">
                                <i class="icon-mdi-star-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Reviews</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.testimonials.index')
                        <li class="{{ request()->routeIs('admin.testimonials.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.testimonials.index') }}" class="waves-effect">
                                <i class="icon-mdi-comment-quote-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Testimonials</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.subscribers.index')
                        <li class="{{ request()->routeIs('admin.subscribers.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.subscribers.index') }}" class="waves-effect">
                                <i class="icon-mdi-email-multiple-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Newsletter subscribers</span>
                            </a>
                        </li>
                    @endcan
                    @can('admin.email-templates.index')
                        <li class="{{ request()->routeIs('admin.email-templates.*') ? 'mm-active' : '' }}">
                            <a href="{{ route('admin.email-templates.index') }}" class="waves-effect">
                                <i class="icon-mdi-email-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Email templates</span>
                            </a>
                        </li>
                    @endcan

                    @canany(['admin.admins.index', 'admin.roles.index', 'admin.roles.create',
                        'admin.permissions.index'])
                        <li class="menu-title">Access control</li>
                    @endcanany
                    @can('admin.admins.index')
                        <li class="{{ request()->routeIs('admin.admins.*') ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-account-cog-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Administrators</span>
                            </a>
                            <ul class="sub-menu"
                                aria-expanded="{{ request()->routeIs('admin.admins.*') ? 'true' : 'false' }}">
                                <li
                                    class="{{ request()->routeIs('admin.admins.index', 'admin.admins.edit', 'admin.admins.show') ? 'mm-active' : '' }}">
                                    <a href="{{ route('admin.admins.index') }}">All admins</a>
                                </li>
                                @can('admin.admins.create')
                                    <li class="{{ $route == 'admin.admins.create' ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.admins.create') }}">Add admin</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcan
                    @canany(['admin.roles.index', 'admin.roles.create', 'admin.permissions.index'])
                        <li class="{{ $isAccess && !request()->routeIs('admin.admins.*') ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-shield-key-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Roles &amp; permissions</span>
                            </a>
                            <ul class="sub-menu"
                                aria-expanded="{{ $isAccess && !request()->routeIs('admin.admins.*') ? 'true' : 'false' }}">
                                @can('admin.roles.index')
                                    <li
                                        class="{{ request()->routeIs('admin.roles.index') || request()->routeIs('admin.roles.edit') || request()->routeIs('admin.roles.show') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.roles.index') }}">Roles</a>
                                    </li>
                                @endcan
                                @can('admin.roles.create')
                                    <li class="{{ $route == 'admin.roles.create' ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.roles.create') }}">Add role</a>
                                    </li>
                                @endcan
                                @can('admin.permissions.index')
                                    <li class="{{ $route == 'admin.permissions.index' ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.permissions.index') }}">Permissions</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    @canany(['admin.currencies.index', 'admin.order-statuses.index', 'admin.settings.index',
                        'admin.email-templates.index'])
                        <li class="menu-title">Configuration</li>
                        <li class="{{ $isSettings ? 'mm-active' : '' }}">
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="icon-mdi-cog-outline sidebar-menu-icon" aria-hidden="true"></i>
                                <span>Settings</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="{{ $isSettings ? 'true' : 'false' }}">
                                @can('admin.currencies.index')
                                    <li class="{{ request()->routeIs('admin.currencies.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.currencies.index') }}">Currencies</a>
                                    </li>
                                @endcan
                                @can('admin.order-statuses.index')
                                    <li class="{{ request()->routeIs('admin.order-statuses.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.order-statuses.index') }}">Order statuses</a>
                                    </li>
                                @endcan
                                @can('admin.settings.index')
                                    <li class="{{ request()->routeIs('admin.settings.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.settings.index') }}">Application settings</a>
                                    </li>
                                @endcan
                                @can('admin.email-templates.index')
                                    <li class="{{ request()->routeIs('admin.email-templates.*') ? 'mm-active' : '' }}">
                                        <a href="{{ route('admin.email-templates.index') }}">Email templates</a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                </ul>
            </div>
            <!-- Sidebar -->
        </div>
    </div>
    <!-- Left Sidebar End -->

    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">
