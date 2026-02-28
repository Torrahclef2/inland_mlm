<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Inland MLM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Summernote WYSIWYG Editor -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
    
    <!-- Dynamic Favicon -->
    @if($settings && isset($settings['site_favicon']) && $settings['site_favicon']->value)
        <link rel="icon" type="image/x-icon" href="{{ asset('public/'.$settings['site_favicon']->value) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('public/asset/img/favicon.ico') }}">
    @endif
    
    <style>
        :root {
            --primary-color: {{ $colors['primary_color'] }};
            --secondary-color: {{ $colors['secondary_color'] }};
            --accent-color: {{ $colors['accent_color'] }};
            --success-color: {{ $colors['success_color'] }};
        }
    </style>

    <link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">

    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-header">
                @if($settings && isset($settings['site_logo']) && $settings['site_logo']->value)
                    <img src="{{ asset('public/'.$settings['site_logo']->value) }}" alt="Logo" style="height: 40px; object-fit: contain; margin-bottom: 12px;">
                @else
                    <div class="sidebar-logo">
                        <i class="bi bi-gem"></i>
                    </div>
                    <div class="sidebar-brand">Inland</div>
                @endif
            </div>

            <ul class="sidebar-nav">
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Users</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}" href="{{ route('admin.packages.index') }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Packages</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Pages</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}" href="{{ route('admin.withdrawals.index') }}">
                        <i class="bi bi-cash-coin"></i>
                        <span>Withdrawals</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">
                        <i class="bi bi-receipt"></i>
                        <span>Transactions</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.deposits.*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#depositsMenu" role="button" aria-expanded="{{ request()->routeIs('admin.deposits.*') ? 'true' : 'false' }}">
                        <i class="bi bi-arrow-down-circle"></i>
                        <span>Deposits</span>
                        <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.deposits.*') ? 'show' : '' }}" id="depositsMenu">
                        <nav class="nav flex-column ms-3 border-start border-secondary-subtle">
                            <a href="{{ route('admin.deposits.requests') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.deposits.requests') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i><small>Pending Requests</small>
                            </a>
                            <a href="{{ route('admin.deposits.list') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.deposits.list') ? 'active' : '' }}">
                                <i class="bi bi-list-ul"></i><small>Deposit History</small>
                            </a>
                            
                        </nav>
                    </div>
                </li>
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.payment-gateways.*') ? 'active' : '' }}" href="#" data-bs-toggle="collapse" data-bs-target="#paymentGatewaysMenu" role="button" aria-expanded="{{ request()->routeIs('admin.payment-gateways.*') ? 'true' : 'false' }}">
                        <i class="bi bi-credit-card-2-front"></i>
                        <span>Payment Gateways</span>
                        <i class="bi bi-chevron-down ms-auto" style="font-size: 0.75rem;"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.payment-gateways.*') ? 'show' : '' }}" id="paymentGatewaysMenu">
                        <nav class="nav flex-column ms-3 border-start border-secondary-subtle">
                            <a href="{{ route('admin.payment-gateways.index') }}"
                                class="sidebar-nav-link {{ request()->routeIs('admin.payment-gateways.index') ? 'active' : '' }}">
                                <i class="bi bi-speedometer2"></i><small>Automatic Methods</small>
                            </a>
                            <a class="sidebar-nav-link {{ request()->routeIs('admin.manual-payment-methods.*') ? 'active' : '' }}" href="{{ route('admin.manual-payment-methods.index') }}">
                        <i class="bi bi-credit-card"></i>
                        <span>Manual Payment Methods</span>
                    </a>
                        </nav>
                    </div>
                </li>
                
                @if(Route::has('admin.homepage.sections.index') || Route::has('admin.homepage.index'))
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.homepage.*') ? 'active' : '' }}" href="{{ route('admin.homepage.sections.index') ?? route('admin.homepage.index') }}">
                        <i class="bi bi-house-fill"></i>
                        <span>Homepage</span>
                    </a>
                </li>
                @endif
                
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}" href="{{ route('admin.notifications.index') }}">
                        <i class="bi bi-bell-fill"></i>
                        <span>Notifications</span>
                        <span class="badge bg-danger rounded-pill" id="notificationSidebarBadge" style="display: none; margin-left: auto;">0</span>
                    </a>
                </li>
                
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}" href="{{ route('admin.support.index') }}">
                        <i class="bi bi-chat-dots-fill"></i>
                        <span>Support Tickets</span>
                    </a>
                </li>
                
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.kyc.*') ? 'active' : '' }}" href="{{ route('admin.kyc.index') }}">
                        <i class="bi bi-card-checklist"></i>
                        <span>KYC Management</span>
                    </a>
                </li>
                
                <li class="sidebar-nav-item">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                        <i class="bi bi-gear-fill"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <a href="{{ route('admin.profile.edit') }}" class="admin-user-section" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 8px; transition: all 0.2s; border: 1px solid transparent;">
                    <div class="admin-user-avatar">
                        {{ strtoupper(substr(auth('admin')->user()->name, 0, 1)) }}
                    </div>
                    <div class="admin-user-info" style="flex: 1;">
                        <div class="admin-user-name">{{ auth('admin')->user()->name }}</div>
                        <div class="admin-user-role">Administrator</div>
                    </div>
                    <i class="bi bi-gear-fill" style="font-size: 16px;"></i>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" style="display: contents;">
                    @csrf
                    <button type="submit" class="logout-btn" title="Logout" style="width: 100%; margin-top: 8px; padding: 10px 16px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f1f5f9; color: #0f172a; cursor: pointer; font-size: 14px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s;">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-content">
            <!-- Top Bar -->
            <div class="admin-topbar">
                <h1 class="topbar-title">@yield('title', 'Admin Panel')</h1>
                <div class="topbar-actions">
                    @include('components.admin-notification-bell')
                    <button class="btn btn-sm btn-light d-md-none" onclick="toggleSidebar()">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>

            <!-- Main Area -->
            <div class="admin-main">
                @if(session('success'))
                    <div class="admin-alert success">
                        <i class="bi bi-check-circle-fill"></i>
                        <div class="admin-alert-text">{{ session('success') }}</div>
                        <button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="admin-alert error">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <div class="admin-alert-text">{{ session('error') }}</div>
                        <button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Summernote JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('adminSidebar');
            const toggleBtn = event.target.closest('[onclick="toggleSidebar()"]');
            
            if (!sidebar.contains(event.target) && !toggleBtn && window.innerWidth <= 768) {
                sidebar.classList.remove('show');
            }
        });

        // Initialize Summernote WYSIWYG Editor
        $(document).ready(function() {
            $('.summernote').summernote({
                placeholder: 'Enter content here...',
                tabsize: 2,
                height: 300,
                minHeight: 200,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
