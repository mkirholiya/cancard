<div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-0">
        <div class="text-center py-3 border-bottom">
            {{-- <div class="mb-1">
                <i class="fas fa-fw fa-user-circle fa-2x text-primary"></i>
            </div> --}}
            <p class="card-title mb-0 font-weight-bold">{{ Auth::user()->name ? Auth::user()->name : Auth::user()->email }}</p>
            <div class="mb-0">
                <span class="badge badge-secondary">
                    {{ (Auth::user()->account_type == 2) ? 'Corporate' : 'Individual' }}
                </span>
            </div>
        </div>

        <nav class="nav flex-column">
            <a href="{{route('profile')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('profile') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-user mr-3"></i>
                My Profile
            </a>

            <a href="{{route('addresses')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('addresses') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-map-marker-alt mr-3"></i>
                Addresses
            </a>

            <a href="{{route('favorites')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('favorites') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-heart mr-3"></i>
                Favorites
            </a>

            <a href="{{route('orders')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('orders') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-sticky-note mr-3"></i>
                Orders
            </a>

            <a href="{{route('service-ticket.index')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('service-ticket.*') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-ticket-alt mr-3"></i>
                Service Tickets
            </a>

            <a href="{{route('myquotes')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('myquotes') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-quote-right mr-3"></i>
                Quotes
            </a>

            <a href="{{route('paymentsetting')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('paymentsetting') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-money-bill-1 mr-3"></i>
                Payment Settings
            </a>

            <a href="{{route('security')}}" class="nav-link d-flex align-items-center {{ request()->routeIs('security') ? 'active' : '' }} nav-menu-item">
                <i class="fas fa-fw fa-shield-alt mr-3"></i>
                Security
            </a>

            <div class="border-top mt-auto">
                <a href="{{route('user.logout')}}" class="nav-link d-flex align-items-center text-danger nav-menu-item">
                    <i class="fas fa-fw fa-sign-out-alt mr-3"></i>
                    Log Out
                </a>
            </div>
        </nav>
    </div>
</div>

<style>
.nav-menu-item {
    border-radius: 6px !important;
    margin: 2px 8px;
    transition: all 0.2s ease;
    font-weight: 500;
    font-size: 0.95rem;
}

.nav-menu-item:hover {
    background-color: #f8f9fa !important;
    transform: translateX(4px);
    color: #007bff !important;
}

.nav-menu-item.active {
    background-color: #f8f9fa;
    font-size: 0.95rem;
}

.nav-menu-item.active:hover {
    transform: translateX(2px);
}

.nav-menu-item.text-danger:hover {
    color: #dc3545 !important;
}
</style>
