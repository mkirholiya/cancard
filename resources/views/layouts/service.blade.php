<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Service Portal') | {{ config('app.name') }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Libs -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 -->
    <script src="{{ asset('frontend/js/sweetalert2@11.js') }}"></script>

    <!-- Custom Premium Styling -->
    <style>
        :root {
            --primary: #0f2e5a;
            --primary-light: #1e4d8c;
            --accent: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-body: #f1f5f9;
            --bg-sidebar: #0b1e36;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
            --transition: all 0.25s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            font-weight: 400;
            line-height: 1.5;
            background-color: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            color: var(--primary);
        }

        /* Layout Grid */
        .portal-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar Styling */
        .portal-sidebar {
            width: 260px;
            background-color: var(--bg-sidebar);
            color: #ffffff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 24px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background-color: rgba(0, 0, 0, 0.15);
        }

        .sidebar-brand h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .sidebar-brand img {
            max-height: 56px;
            width: auto;
            margin-right: 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
            margin: 0;
            flex-grow: 1;
        }

        .sidebar-item {
            margin: 4px 16px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
        }

        .sidebar-link i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover, .sidebar-item.active .sidebar-link {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
            text-decoration: none;
        }

        .sidebar-item.active .sidebar-link {
            background-color: var(--accent);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background-color: rgba(0, 0, 0, 0.15);
        }

        /* Content Wrapper */
        .portal-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Navbar */
        .portal-header {
            background-color: #ffffff;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            color: var(--text-main);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 5px;
            margin-right: 15px;
            display: none;
        }

        .header-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin: 0;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--primary);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.95rem;
            border: 2px solid #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .user-info-text {
            text-align: left;
            display: block;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-main);
            margin: 0;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Main Container */
        .portal-body {
            padding: 30px;
            flex-grow: 1;
            overflow-y: auto;
        }

        /* Card Custom Styling */
        .portal-card {
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: var(--card-shadow);
            margin-bottom: 24px;
            overflow: hidden;
            transition: var(--transition);
        }

        .portal-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.05), 0 4px 6px -4px rgb(0 0 0 / 0.05);
        }

        .portal-card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .portal-card-title {
            font-size: 1rem;
            font-weight: 600;
            margin: 0;
            color: var(--primary);
        }

        .portal-card-body {
            padding: 24px;
        }

        /* Status Badges */
        .badge-status {
            padding: 6px 12px;
            border-radius: 9999px;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            gap: 6px;
        }

        .badge-status::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        .status-open {
            background-color: rgba(37, 99, 235, 0.1);
            color: #2563eb;
        }
        .status-open::before {
            background-color: #2563eb;
            animation: pulse-blue 1.5s infinite;
        }

        .status-inprogress {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
        }
        .status-inprogress::before {
            background-color: #d97706;
        }

        .status-pendingcustomer {
            background-color: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }
        .status-pendingcustomer::before {
            background-color: #dc2626;
            animation: pulse-red 1.5s infinite;
        }

        .status-resolved {
            background-color: rgba(16, 185, 129, 0.1);
            color: #059669;
        }
        .status-resolved::before {
            background-color: #059669;
        }

        .status-closed {
            background-color: rgba(100, 116, 139, 0.1);
            color: #475569;
        }
        .status-closed::before {
            background-color: #475569;
        }

        @keyframes pulse-blue {
            0% { transform: scale(0.9); opacity: 0.8; }
            50% { transform: scale(1.3); opacity: 1; }
            100% { transform: scale(0.9); opacity: 0.8; }
        }

        @keyframes pulse-red {
            0% { transform: scale(0.9); opacity: 0.8; }
            50% { transform: scale(1.3); opacity: 1; }
            100% { transform: scale(0.9); opacity: 0.8; }
        }

        /* Buttons styling */
        .btn-portal {
            background-color: var(--primary);
            color: #ffffff;
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 20px;
            border: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-portal:hover {
            background-color: var(--primary-light);
            color: #ffffff;
            text-decoration: none;
        }

        .btn-portal-secondary {
            background-color: #ffffff;
            color: var(--text-main);
            border: 1px solid var(--border);
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 20px;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-portal-secondary:hover {
            background-color: var(--bg-body);
            color: var(--text-main);
            text-decoration: none;
        }

        /* Responsive Breakpoints */
        @media (max-width: 991.98px) {
            .portal-sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                bottom: 0;
            }

            .portal-sidebar.active {
                left: 0;
            }

            .sidebar-toggle {
                display: block;
            }

            .portal-header {
                padding: 0 20px;
            }

            .portal-body {
                padding: 20px;
            }
        }

        /* Footer */
        .portal-footer {
            background-color: #ffffff;
            border-top: 1px solid var(--border);
            padding: 15px 30px;
            text-align: center;
            font-size: 0.85rem;
            color: var(--text-muted);
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="portal-wrapper">
        <!-- Sidebar -->
        <aside class="portal-sidebar" id="sidebar">
            <div class="sidebar-brand">
                <img src="{{ asset('assets/images/logo.webp') }}" alt="Cancard Logo">
            </div>
            
            <ul class="sidebar-menu">
                @auth('service')
                    <li class="sidebar-item {{ Request::routeIs('service.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('service.dashboard') }}" class="sidebar-link">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::routeIs('service.tickets.create') ? 'active' : '' }}">
                        <a href="{{ route('service.tickets.create') }}" class="sidebar-link">
                            <i class="fas fa-plus-circle"></i> Create Ticket
                        </a>
                    </li>
                    <li class="sidebar-item {{ Request::routeIs('service.profile') ? 'active' : '' }}">
                        <a href="{{ route('service.profile') }}" class="sidebar-link">
                            <i class="fas fa-user-cog"></i> Profile Settings
                        </a>
                    </li>
                @else
                    <li class="sidebar-item {{ Request::routeIs('service.login') ? 'active' : '' }}">
                        <a href="{{ route('service.login') }}" class="sidebar-link">
                            <i class="fas fa-user-check"></i> Login / Register
                        </a>
                    </li>
                @endauth
                <li class="sidebar-item mt-4 border-top border-secondary pt-3">
                    <a href="{{ url('/') }}" target="_blank" class="sidebar-link">
                        <i class="fas fa-external-link-alt"></i> Main Website
                    </a>
                </li>
            </ul>
            @auth('service')
            <div class="sidebar-footer">
                <div class="small text-white-50">Logged in as:</div>
                <div class="font-weight-bold truncate">
                    @auth('service')
                        {{ auth('service')->user()->name }}
                    @endauth
                </div>
            </div>
            @endauth
        </aside>

        <!-- Main Workspace -->
        <div class="portal-content">
            <!-- Top Header -->
            <header class="portal-header">
                <div class="header-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="header-title">@yield('page_title', 'Dashboard')</h2>
                </div>

                <div class="header-right">
                    @auth('service')
                        <div class="dropdown">
                            <button class="user-dropdown-toggle dropdown-toggle no-caret" type="button" id="userMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="user-avatar">
                                    {{ strtoupper(substr(auth('service')->user()->name, 0, 1)) }}
                                    @if(strpos(auth('service')->user()->name, ' ') !== false)
                                        {{ strtoupper(substr(explode(' ', auth('service')->user()->name)[count(explode(' ', auth('service')->user()->name)) - 1], 0, 1)) }}
                                    @endif
                                </span>
                                <span class="user-info-text d-none d-sm-inline-block">
                                    <p class="user-name">{{ auth('service')->user()->name }}</p>
                                    <p class="user-role">{{ auth('service')->user()->email }}</p>
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userMenu">
                                <a class="dropdown-item" href="{{ route('service.profile') }}">
                                    <i class="fas fa-user-cog mr-2"></i> Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('service.logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('service.login') }}" class="btn-portal btn-sm px-3">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    @endauth
                </div>
            </header>

            <!-- Page Body -->
            <main class="portal-body">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="portal-footer">
                <div>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Sidebar Mobile Toggle
            $('#sidebarToggle').on('click', function() {
                $('#sidebar').toggleClass('active');
            });

            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if ($(window).width() < 992) {
                    if (!$(e.target).closest('#sidebar').length && !$(e.target).closest('#sidebarToggle').length) {
                        $('#sidebar').removeClass('active');
                    }
                }
            });

            // Global submit button loading states to prevent double submission
            $('form').not('#form-email, #form-register, #form-otp').on('submit', function() {
                // Skip if native html5 form validation fails
                if (this.checkValidity && !this.checkValidity()) {
                    return;
                }
                
                var $form = $(this);
                var $btn = $form.find('button[type="submit"]');
                
                if ($btn.length) {
                    // Skip if jQuery Validate is active and form is invalid
                    var validator = $form.data('validator');
                    if (validator && !$form.valid()) {
                        return;
                    }
                    
                    // Defer disabling slightly to allow standard form submission event processing in browser
                    setTimeout(function() {
                        $btn.prop('disabled', true);
                        var originalText = $btn.text().trim();
                        if (originalText && !originalText.endsWith('...')) {
                            $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i> ' + originalText + '...');
                        } else {
                            $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i> Submitting...');
                        }
                    }, 50);
                }
            });
        });
    </script>
    @if(session('success') || session('error'))
    <script>
        $(document).ready(function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            @if(session('success'))
                Toast.fire({
                    icon: 'success',
                    title: "{!! addslashes(session('success')) !!}"
                });
            @endif

            @if(session('error'))
                Toast.fire({
                    icon: 'error',
                    title: "{!! addslashes(session('error')) !!}"
                });
            @endif
        });
    </script>
    @endif
    @stack('scripts')
</body>
</html>
