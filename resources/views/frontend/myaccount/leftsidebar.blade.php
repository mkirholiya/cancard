@php
    $userName = Auth::user()->name ?: Auth::user()->email;
    $firstName = explode(' ', trim($userName))[0];
    $initials = collect(explode(' ', trim($userName)))->filter()->map(fn($p) => strtoupper($p[0]))->take(2)->implode('');
    if (!$initials) $initials = 'CU';

   
@endphp

<script>
    (function () {
        try {
            if (window.innerWidth >= 768) {
                var isCollapsed = localStorage.getItem('cancard_user_sidebar_collapsed') === 'true';
                if (isCollapsed) {
                    var script = document.currentScript;
                    var parentCol = script ? script.closest('.col-md-3') : null;
                    if (!parentCol) {
                        parentCol = document.querySelector('.col-md-3');
                    }
                    if (parentCol) {
                        parentCol.classList.add('user-sidebar-col-collapsed');
                        var nextCol = parentCol.nextElementSibling;
                        if (nextCol && (nextCol.classList.contains('col-md-9') || nextCol.classList.contains('col-12'))) {
                            nextCol.classList.add('user-main-col-expanded');
                        }
                    }
                }
            }
        } catch (e) {}
    })();
</script>

<!-- Mobile Secondary Header with Sliders Menu Trigger (Matches sample) -->
<div class="user-account-mobile-header d-flex d-md-none align-items-center justify-content-between mb-4">
    <div class="mobile-header-user-text">
        <h3 class="mobile-greeting-title mb-0">Hello, {{ $firstName }}</h3>
        <p class="mobile-greeting-subtitle mb-0">
            <span>What do you want to manage today?</span>
        </p>
    </div>
    <button type="button" class="btn account-mobile-menu-trigger" id="accountMobileMenuTrigger" aria-label="Open account navigation menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="4" y1="6" x2="20" y2="6"></line>
            <circle cx="9" cy="6" r="2.2" fill="currentColor"></circle>
            <line x1="4" y1="12" x2="20" y2="12"></line>
            <circle cx="15" cy="12" r="2.2" fill="currentColor"></circle>
            <line x1="4" y1="18" x2="20" y2="18"></line>
            <circle cx="8" cy="18" r="2.2" fill="currentColor"></circle>
        </svg>
    </button>
</div>

<!-- Mobile Account Offcanvas Drawer -->
<div class="account-offcanvas-backdrop d-md-none" id="accountOffcanvasBackdrop"></div>
<aside class="account-offcanvas-drawer d-md-none" id="accountOffcanvasDrawer" aria-label="Account navigation">
    <div class="account-offcanvas-header d-flex align-items-center justify-content-between p-3 border-bottom">
        <div class="d-flex align-items-center">
            <span class="account-offcanvas-title font-weight-bold text-dark">
                <i class="icon icon-user-circle mr-1 text-primary"></i> User Dashboard
            </span>
        </div>
        <button type="button" class="btn account-offcanvas-close p-0" id="accountOffcanvasClose" aria-label="Close menu">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <!-- User Profile Box inside drawer -->
    <div class="account-offcanvas-user-box p-3 border-bottom d-flex align-items-center">
        <span class="user-avatar-badge rounded-circle flex-shrink-0 d-inline-flex align-items-center justify-content-center font-weight-bold"
              style="width: 44px; height: 44px; background: linear-gradient(135deg, #e0edff, #cfe2fe); color: #0958a3; font-size: 1rem; font-weight: 700; border: 1.5px solid rgba(9, 88, 163, 0.2); box-shadow: 0 2px 6px rgba(9, 88, 163, 0.1);">
            {{ $initials }}
        </span>
        <div class="user-details-text text-truncate pl-3">
            <p class="card-title mb-0 font-weight-bold text-truncate text-dark" style="font-size: 0.95rem; line-height: 1.25;" title="{{ $userName }}">
                {{ $userName }}
            </p>
            <span class="badge badge-light border text-muted mt-1 px-2 py-1" style="font-size: 0.68rem; font-weight: 600; letter-spacing: 0.3px;">
                {{ (Auth::user()->account_type == 2) ? 'Corporate Account' : 'Individual Account' }}
            </span>
        </div>
    </div>

    <!-- Navigation List inside drawer -->
    <nav class="account-offcanvas-nav flex-column py-2 flex-grow-1 overflow-auto">
        <a href="{{route('orders')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('orders') || request()->routeIs('orderdetail') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-box-open"></i></span>
                <span class="nav-text">Orders</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('profile')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('profile') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-user"></i></span>
                <span class="nav-text">My Profile</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('addresses')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('addresses') || request()->routeIs('addaddresses') || request()->routeIs('editaddresses') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-map-marker-alt"></i></span>
                <span class="nav-text">Addresses</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('favorites')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('favorites') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-heart"></i></span>
                <span class="nav-text">Favorites</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('service-ticket.index')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('service-ticket.*') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-headset"></i></span>
                <span class="nav-text">Service Tickets</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('myquotes')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('myquotes') || request()->routeIs('myquotedetail') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-file-invoice-dollar"></i></span>
                <span class="nav-text">Quotes</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('paymentsetting')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('paymentsetting') || request()->routeIs('payment_edit') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-credit-card"></i></span>
                <span class="nav-text">Payment Settings</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <a href="{{route('security')}}" class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('security') ? 'active' : '' }} offcanvas-nav-item">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-shield-alt"></i></span>
                <span class="nav-text">Security</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>

        <div class="sidebar-divider my-2 border-top"></div>

        <a href="{{route('user.logout')}}" class="nav-link d-flex align-items-center justify-content-between text-danger offcanvas-nav-item offcanvas-nav-logout">
            <div class="d-flex align-items-center">
                <span class="nav-icon-box"><i class="icon icon-sign-out-alt"></i></span>
                <span class="nav-text">Log Out</span>
            </div>
            <i class="icon icon-chevron-right arrow-indicator"></i>
        </a>
    </nav>

    <div class="account-offcanvas-footer p-3 border-top bg-light text-center">
        <small class="text-muted d-block">Need assistance?</small>
        <a href="tel:18559491110" class="text-primary font-weight-bold small"><i class="icon icon-phone mr-1"></i> 1-855-949-1110</a>
    </div>
</aside>

<!-- Desktop Sidebar Card (Visible only on Desktop >= 768px) -->
<div class="card mb-3 border-0 shadow-sm user-sidebar-card d-none d-md-block" id="user-account-sidebar-card">
    <div class="card-body p-0">
        <div class="d-flex align-items-center justify-content-between p-3 border-bottom user-sidebar-header position-relative">
            <div class="d-flex align-items-center user-info-wrapper overflow-hidden" style="min-width: 0;">
                <span class="user-avatar-badge rounded-circle flex-shrink-0 d-inline-flex align-items-center justify-content-center font-weight-bold"
                      style="width: 38px; height: 38px; background: linear-gradient(135deg, #e0edff, #cfe2fe); color: #0958a3; font-size: 0.95rem; font-weight: 700; border: 1px solid rgba(9, 88, 163, 0.18); box-shadow: 0 2px 4px rgba(9, 88, 163, 0.08);">
                    {{ $initials }}
                </span>
                <div class="user-details-text text-truncate pl-2">
                    <p class="card-title mb-0 font-weight-bold text-truncate text-dark" style="font-size: 0.92rem; line-height: 1.25;" title="{{ $userName }}">
                        {{ $userName }}
                    </p>
                    <span class="badge badge-light border text-muted mt-1 px-2 py-1" style="font-size: 0.68rem; font-weight: 600; letter-spacing: 0.3px;">
                        {{ (Auth::user()->account_type == 2) ? 'Corporate' : 'Individual' }}
                    </span>
                </div>
            </div>
            <!-- Desktop Collapse Button -->
            <button type="button" class="btn btn-sm user-sidebar-toggle-btn ml-1 flex-shrink-0"
                    id="user-sidebar-toggle-btn"
                    title="Collapse sidebar"
                    aria-label="Toggle sidebar">
                <i class="icon icon-chevron-left toggle-arrow-icon"></i>
            </button>
        </div>

        <nav class="nav flex-column user-sidebar-nav py-2">
            <a href="{{route('orders')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('orders') || request()->routeIs('orderdetail') ? 'active' : '' }} nav-menu-item" title="Orders">
                <span class="nav-icon-box"><i class="icon icon-box-open"></i></span>
                <span class="nav-text">Orders</span>
            </a>

            <a href="{{route('profile')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('profile') ? 'active' : '' }} nav-menu-item" title="My Profile">
                <span class="nav-icon-box"><i class="icon icon-user"></i></span>
                <span class="nav-text">My Profile</span>
            </a>

            <a href="{{route('addresses')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('addresses') || request()->routeIs('addaddresses') || request()->routeIs('editaddresses') ? 'active' : '' }} nav-menu-item" title="Addresses">
                <span class="nav-icon-box"><i class="icon icon-map-marker-alt"></i></span>
                <span class="nav-text">Addresses</span>
            </a>

            <a href="{{route('favorites')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('favorites') ? 'active' : '' }} nav-menu-item" title="Favorites">
                <span class="nav-icon-box"><i class="icon icon-heart"></i></span>
                <span class="nav-text">Favorites</span>
            </a>

            <a href="{{route('service-ticket.index')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('service-ticket.*') ? 'active' : '' }} nav-menu-item" title="Service Tickets">
                <span class="nav-icon-box"><i class="icon icon-headset"></i></span>
                <span class="nav-text">Service Tickets</span>
            </a>

            <a href="{{route('myquotes')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('myquotes') || request()->routeIs('myquotedetail') ? 'active' : '' }} nav-menu-item" title="Quotes">
                <span class="nav-icon-box"><i class="icon icon-file-invoice-dollar"></i></span>
                <span class="nav-text">Quotes</span>
            </a>

            <a href="{{route('paymentsetting')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('paymentsetting') || request()->routeIs('payment_edit') ? 'active' : '' }} nav-menu-item" title="Payment Settings">
                <span class="nav-icon-box"><i class="icon icon-credit-card"></i></span>
                <span class="nav-text">Payment Settings</span>
            </a>

            <a href="{{route('security')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('security') ? 'active' : '' }} nav-menu-item" title="Security">
                <span class="nav-icon-box"><i class="icon icon-shield-alt"></i></span>
                <span class="nav-text">Security</span>
            </a>

            <div class="sidebar-divider my-2 border-top"></div>

            <a href="{{route('user.logout')}}" class="nav-link d-flex align-items-center text-danger nav-menu-item nav-menu-logout" title="Log Out">
                <span class="nav-icon-box"><i class="icon icon-sign-out-alt"></i></span>
                <span class="nav-text">Log Out</span>
            </a>
        </nav>
    </div>
</div>

<style>
/* ==========================================================================
   Mobile Secondary Header Banner (Matching Sample Mockup)
   ========================================================================== */
.user-account-mobile-header {
    background: linear-gradient(135deg, #0958a3 0%, #064077 100%);
    border-radius: 16px;
    padding: 16px 18px;
    color: #ffffff;
    box-shadow: 0 4px 18px rgba(9, 88, 163, 0.22);
    position: relative;
    overflow: hidden;
}

.user-account-mobile-header::after {
    content: '';
    position: absolute;
    top: -24px;
    right: -24px;
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
    pointer-events: none;
}

.mobile-header-user-text {
    flex: 1;
    min-width: 0;
    padding-right: 12px;
}

.mobile-greeting-title {
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    color: #ffffff !important;
    letter-spacing: -0.2px;
    line-height: 1.2;
}

.mobile-greeting-subtitle {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.85);
    margin-top: 3px;
    line-height: 1.35;
}

/* Secondary Menu Trigger (Sliders Icon Button) */
.account-mobile-menu-trigger {
    width: 44px;
    height: 44px;
    min-width: 44px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.18) !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
    color: #ffffff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 !important;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12) !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
    outline: none !important;
}

.account-mobile-menu-trigger:hover,
.account-mobile-menu-trigger:focus {
    background: rgba(255, 255, 255, 0.28) !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18) !important;
}

.account-mobile-menu-trigger:active {
    transform: scale(0.95);
}

/* ==========================================================================
   Offcanvas Drawer (Slide-In Navigation)
   ========================================================================== */
.account-offcanvas-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 1055;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
}

.account-offcanvas-backdrop.is-open {
    opacity: 1;
    visibility: visible;
}

.account-offcanvas-drawer {
    position: fixed;
    top: 0;
    right: 0;
    bottom: 0;
    width: 320px;
    max-width: 86vw;
    height: 100%;
    background: #ffffff;
    z-index: 1056;
    transform: translateX(100%);
    transition: transform 0.32s cubic-bezier(0.16, 1, 0.3, 1);
    display: flex;
    flex-direction: column;
    box-shadow: -8px 0 32px rgba(15, 23, 42, 0.25);
}

.account-offcanvas-drawer.is-open {
    transform: translateX(0);
}

.account-offcanvas-header {
    background: #ffffff;
}

.account-offcanvas-title {
    font-size: 0.95rem;
    letter-spacing: -0.1px;
}

.account-offcanvas-close {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    outline: none !important;
}

.account-offcanvas-close:hover {
    background: #0958a3;
    color: #ffffff;
    border-color: #0958a3;
}

.account-offcanvas-user-box {
    background: #f8fafc;
}

.account-offcanvas-nav {
    padding: 8px 10px;
}

.offcanvas-nav-item {
    border-radius: 10px !important;
    padding: 10px 14px !important;
    margin: 3px 0 !important;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 500;
    font-size: 0.92rem;
    color: #334155;
    text-decoration: none !important;
}

.offcanvas-nav-item .arrow-indicator {
    font-size: 0.72rem;
    color: #94a3b8;
    transition: transform 0.2s ease;
}

.offcanvas-nav-item:hover {
    background-color: #f1f5f9 !important;
    color: #0958a3 !important;
}

.offcanvas-nav-item:hover .arrow-indicator {
    color: #0958a3;
    transform: translateX(2px);
}

.offcanvas-nav-item.active {
    background: #eef6fc !important;
    color: #0958a3 !important;
    font-weight: 600;
}

.offcanvas-nav-item.active .nav-icon-box {
    background-color: #0958a3;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(9, 88, 163, 0.25);
}

.offcanvas-nav-item.active .arrow-indicator {
    color: #0958a3;
}

.offcanvas-nav-logout {
    color: #dc2626 !important;
}

.offcanvas-nav-logout .nav-icon-box {
    background-color: #fee2e2;
    color: #dc2626;
}

.offcanvas-nav-logout:hover {
    background-color: #fef2f2 !important;
    color: #b91c1c !important;
}

/* ==========================================================================
   Desktop Sidebar Card Styling
   ========================================================================== */
.user-sidebar-card {
    border-radius: 12px !important;
    border: 1px solid #e2e8f0 !important;
    background: #ffffff;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04) !important;
    overflow: hidden;
    transition: all 0.25s ease;
}

.user-sidebar-header {
    background: #fafbfc;
    border-bottom: 1px solid #edf2f7 !important;
    padding: 14px 16px;
}

.user-sidebar-toggle-btn {
    width: 28px;
    height: 28px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
    color: #64748b;
    background: #ffffff;
    transition: all 0.2s ease;
    outline: none !important;
}

.user-sidebar-toggle-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: #cbd5e1;
}

.user-sidebar-toggle-btn .toggle-arrow-icon {
    font-size: 0.72rem;
    line-height: 1;
    transition: transform 0.2s ease;
}

.nav-menu-item {
    border-radius: 8px !important;
    margin: 2px 8px;
    padding: 7px 10px;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    font-weight: 500;
    font-size: 0.92rem;
    color: #475569;
    white-space: nowrap;
    text-decoration: none !important;
}

.nav-icon-box {
    width: 32px;
    height: 32px;
    min-width: 32px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: #f1f5f9;
    font-size: 0.95rem;
    margin-right: 11px;
    transition: all 0.2s ease;
}

.nav-menu-item:hover {
    background-color: #f8fafc !important;
    color: #0958a3 !important;
    transform: translateX(3px);
}

.nav-menu-item:hover .nav-icon-box {
    background-color: #e0edff;
    color: #0958a3;
    transform: scale(1.04);
}

.nav-menu-item.active {
    background-color: #eef6fc !important;
    color: #0958a3 !important;
    font-weight: 600;
}

.nav-menu-item.active .nav-icon-box {
    background-color: #0958a3;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(9, 88, 163, 0.25);
}

.nav-menu-item.active:hover {
    transform: translateX(2px);
}

.nav-menu-logout {
    color: #dc2626 !important;
}

.nav-menu-logout .nav-icon-box {
    background-color: #fee2e2;
    color: #dc2626;
}

.nav-menu-logout:hover {
    background-color: #fef2f2 !important;
    color: #b91c1c !important;
}

.nav-menu-logout:hover .nav-icon-box {
    background-color: #fecaca;
    color: #b91c1c;
}

.sidebar-divider {
    border-color: #f1f5f9 !important;
    margin: 4px 12px !important;
}

/* Collapsed State Styles for Desktop */
@media (min-width: 768px) {
    .user-sidebar-col-collapsed {
        flex: 0 0 106px !important;
        max-width: 106px !important;
        transition: flex 0.25s ease, max-width 0.25s ease;
    }

    .user-main-col-expanded {
        flex: 0 0 calc(100% - 106px) !important;
        max-width: calc(100% - 106px) !important;
        transition: flex 0.25s ease, max-width 0.25s ease;
    }
}

.user-sidebar-card.is-collapsed {
    width: 100%;
}

.user-sidebar-card.is-collapsed .user-sidebar-header {
    padding: 12px 6px 10px !important;
    flex-direction: column !important;
    gap: 8px !important;
    justify-content: center !important;
    align-items: center !important;
}

.user-sidebar-card.is-collapsed .user-info-wrapper {
    justify-content: center !important;
    width: 100% !important;
}

.user-sidebar-card.is-collapsed .user-details-text {
    display: none !important;
}

.user-sidebar-card.is-collapsed .user-sidebar-toggle-btn {
    margin-left: 0 !important;
}

.user-sidebar-card.is-collapsed .nav-text {
    display: none !important;
}

.user-sidebar-card.is-collapsed .nav-menu-item {
    justify-content: center !important;
    padding: 2px 0 !important;
    margin: 3px 6px !important;
    text-align: center;
}

.user-sidebar-card.is-collapsed .nav-menu-item:hover {
    transform: none !important;
}

.user-sidebar-card.is-collapsed .nav-icon-box {
    margin-right: 0 !important;
    width: 36px;
    height: 36px;
    font-size: 1.05rem;
}
</style>

<script>
$(function () {
    // --- Mobile Offcanvas Handler ---
    var $offcanvas = $('#accountOffcanvasDrawer');
    var $backdrop = $('#accountOffcanvasBackdrop');
    var $openBtn = $('#accountMobileMenuTrigger');
    var $profileBtn = $('#mobile-profile-btn');
    var $closeBtn = $('#accountOffcanvasClose');

    function openAccountOffcanvas() {
        $offcanvas.addClass('is-open');
        $backdrop.addClass('is-open');
        $('body').css('overflow', 'hidden');
    }

    function closeAccountOffcanvas() {
        $offcanvas.removeClass('is-open');
        $backdrop.removeClass('is-open');
        $('body').css('overflow', '');
    }

    $openBtn.on('click', function(e) {
        e.preventDefault();
        openAccountOffcanvas();
    });

    $profileBtn.on('click', function(e) {
        e.preventDefault();
        openAccountOffcanvas();
    });

    $closeBtn.on('click', function(e) {
        e.preventDefault();
        closeAccountOffcanvas();
    });

    $backdrop.on('click', function() {
        closeAccountOffcanvas();
    });

    // Close on escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && $offcanvas.hasClass('is-open')) {
            closeAccountOffcanvas();
        }
    });

    // --- Desktop Sidebar Handler ---
    var $card = $('#user-account-sidebar-card');
    var $parentCol = $card.closest('.col-md-3');
    var $nextCol = $parentCol.next('.col-md-9, [class*="col-"]');
    var $toggleBtn = $('#user-sidebar-toggle-btn');

    // Initialize tooltips for desktop
    if (window.innerWidth >= 768) {
        $('.nav-menu-item').tooltip({
            placement: 'right',
            trigger: 'hover',
            boundary: 'window'
        });
    }

    function applyState(collapsed) {
        if (window.innerWidth < 768) return;

        if (collapsed) {
            $parentCol.addClass('user-sidebar-col-collapsed');
            $nextCol.addClass('user-main-col-expanded');
            $card.addClass('is-collapsed');
            $toggleBtn.attr('title', 'Expand sidebar');
            $toggleBtn.find('.toggle-arrow-icon').removeClass('icon-chevron-left').addClass('icon-chevron-right');
            $('.nav-menu-item').tooltip('enable');
        } else {
            $parentCol.removeClass('user-sidebar-col-collapsed');
            $nextCol.removeClass('user-main-col-expanded');
            $card.removeClass('is-collapsed');
            $toggleBtn.attr('title', 'Collapse sidebar');
            $toggleBtn.find('.toggle-arrow-icon').removeClass('icon-chevron-right').addClass('icon-chevron-left');
            $('.nav-menu-item').tooltip('disable');
        }
    }

    if (window.innerWidth >= 768) {
        var savedState = localStorage.getItem('cancard_user_sidebar_collapsed') === 'true';
        applyState(savedState);
    }

    $toggleBtn.on('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var willCollapse = !$parentCol.hasClass('user-sidebar-col-collapsed');
        applyState(willCollapse);
        try {
            localStorage.setItem('cancard_user_sidebar_collapsed', willCollapse ? 'true' : 'false');
        } catch (err) {}
    });
});
</script>
