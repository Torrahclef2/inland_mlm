<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Inland MLM</title>
    
     <!-- Dynamic Favicon -->
    @if($settings && isset($settings['site_favicon']) && $settings['site_favicon']->value)
        <link rel="icon" type="image/x-icon" href="{{ asset('public/'.$settings['site_favicon']->value) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('public/asset/img/favicon.ico') }}">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Professional CSS -->
    <link rel="stylesheet" href="{{ asset('public/assets/css/professional.css') }}">
    
    <!-- User Custom CSS -->
    <link rel="stylesheet" href="{{ asset('public/asset/css/user_custom.css') }}">
    
    <style>
        :root {
            --primary-color: {{ $colors['primary_color'] }};
            --secondary-color: {{ $colors['secondary_color'] }};
            --accent-color: {{ $colors['accent_color'] }};
            --success-color: {{ $colors['success_color'] }};
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('user.dashboard') }}" class="sidebar-brand">
                    @if($settings->get('site_logo') && $settings->get('site_logo')->value)
                         <img src="{{ asset('public/'.$settings->get('site_logo')->value) }}" alt="Logo" class="sidebar-logo" style="max-height: 40px;">
                    @else
                         <span>{{ $settings->get('site_name')->value ?? 'Inland MLM' }}</span>
                    @endif
            </div>
            
            <nav class="sidebar-nav">
                <h6 class="nav-section-title">Main Menu</h6>
                <ul>
                    <li class="nav-item">
                        <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-grid-1x2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.genealogy') }}" class="nav-link {{ request()->routeIs('user.genealogy') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3"></i>
                            <span>Genealogy Tree</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.packages.index') }}" class="nav-link {{ request()->routeIs('user.packages.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Packages</span>
                        </a>
                    </li>
                </ul>
                
                <h6 class="nav-section-title">Financial</h6>
                <ul>
                    <li class="nav-item">
                        <a href="{{ route('user.wallet.index') }}" class="nav-link {{ request()->routeIs('user.wallet.*') ? 'active' : '' }}">
                            <i class="bi bi-wallet2"></i>
                            <span>Wallet & Deposits</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.commissions') }}" class="nav-link {{ request()->routeIs('user.commissions') ? 'active' : '' }}">
                            <i class="bi bi-graph-up"></i>
                            <span>Commissions</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.withdrawals.index') }}" class="nav-link {{ request()->routeIs('user.withdrawals.*') ? 'active' : '' }}">
                            <i class="bi bi-cash-stack"></i>
                            <span>Withdrawals</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.transactions.index') }}" class="nav-link {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Transactions</span>
                        </a>
                    </li>
                </ul>
                
                <h6 class="nav-section-title">Account</h6>
                <ul>
                    <li class="nav-item">
                        <a href="{{ route('user.notifications.index') }}" class="nav-link {{ request()->routeIs('user.notifications.*') ? 'active' : '' }}">
                            <i class="bi bi-bell"></i>
                            <span>Notifications</span>
                            @php
                                $unreadCount = \App\Models\Notification::where('user_id', auth('web')->id())
                                    ->where('is_read', false)
                                    ->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="badge bg-danger ms-auto">{{ $unreadCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.profile.index') }}" class="nav-link {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
                            <i class="bi bi-person"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.support.index') }}" class="nav-link {{ request()->routeIs('user.support.*') ? 'active' : '' }}">
                            <i class="bi bi-headset"></i>
                            <span>Help & Support</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-profile">
                    @if(auth('web')->user()->avatar)
                        <img src="{{ asset('public/'.auth('web')->user()->avatar) }}" alt="Avatar" class="user-avatar" style="width: 40px; height: 40px; object-fit: cover;">
                    @else
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth('web')->user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="user-info">
                        <div class="user-name">{{ auth('web')->user()->name }}</div>
                        <div class="user-role">Member</div>
                    </div>
                    <form action="{{ route('user.logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #94A3B8; cursor: pointer; padding: 0;">
                            <i class="bi bi-box-arrow-right" style="font-size: 1.25rem;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="topbar-left">
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="topbar-right">
                    <!-- Wallet Balance -->
                    <div class="wallet-balance">
                        <i class="bi bi-wallet2"></i>
                        <span>{{ currency(number_format(auth('web')->user()->commission_balance, 2)) }}</span>
                    </div>
                    
                    <!-- Notifications -->
                    @php
                        $notifications = \App\Models\Notification::where('user_id', auth('web')->id())
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                        $unreadCount = \App\Models\Notification::where('user_id', auth('web')->id())
                            ->where('is_read', false)
                            ->count();
                    @endphp
                    <div class="dropdown">
                        <button class="notification-btn" type="button" id="notificationDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <i class="bi bi-bell"></i>
                            @if($unreadCount > 0)
                                <span class="notification-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notificationDropdown">
                            <li class="dropdown-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">Notifications</span>
                                    @if($unreadCount > 0)
                                        <form action="{{ route('user.notifications.markAllRead') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-primary">
                                                Mark all read
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            
                            @forelse($notifications as $notification)
                                <li>
                                    <form action="{{ route('user.notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item notification-item {{ !$notification->is_read ? 'unread' : '' }}">
                                            <div class="notification-content">
                                                <div class="notification-icon notification-{{ $notification->color }}">
                                                    <i class="bi bi-{{ $notification->icon }}"></i>
                                                </div>
                                                <div class="notification-text">
                                                    <div class="notification-title">{{ $notification->title }}</div>
                                                    <div class="notification-message">{{ $notification->message }}</div>
                                                    <div class="notification-time">
                                                        <i class="bi bi-clock"></i> {{ $notification->created_at->diffForHumans() }}
                                                    </div>
                                                </div>
                                                @if(!$notification->is_read)
                                                    <div class="notification-dot"></div>
                                                @endif
                                            </div>
                                        </button>
                                    </form>
                                </li>
                            @empty
                                <li>
                                    <div class="empty-notifications">
                                        <i class="bi bi-bell-slash"></i>
                                        <p>No notifications yet</p>
                                    </div>
                                </li>
                            @endforelse
                            
                            @if($notifications->count() > 0)
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-center view-all-link" href="{{ route('user.notifications.index') }}">
                                        <i class="bi bi-list-ul"></i> View All Notifications
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    
                    <!-- User Menu -->
                    <div class="dropdown">
                        <button class="user-menu-btn" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(auth('web')->user()->avatar)
                                <img src="{{ asset('public/'.auth('web')->user()->avatar) }}" alt="Avatar" class="user-avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover;">
                            @else
                                <div class="user-avatar" style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary-color); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.875rem;">
                                    {{ strtoupper(substr(auth('web')->user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown" style="min-width: 220px;">
                            <li class="dropdown-header" style="padding: 0.75rem 1rem;">
                                <div style="font-weight: 600; color: var(--dark); margin-bottom: 0.25rem;">{{ auth('web')->user()->name }}</div>
                                <div style="font-size: 0.75rem; color: var(--gray);">{{ auth('web')->user()->email }}</div>
                            </li>
                            <li><hr class="dropdown-divider" style="margin: 0.5rem 0;"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('user.profile.index') }}">
                                    <i class="bi bi-person"></i>
                                    <span>My Profile</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('user.wallet.index') }}">
                                    <i class="bi bi-wallet2"></i>
                                    <span>Wallet</span>
                                </a>
                            </li>
                            
                            <li>
                                <a class="dropdown-item" href="{{ route('user.support.index') }}">
                                    <i class="bi bi-question-circle"></i>
                                    <span>Help & Support</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider" style="margin: 0.5rem 0;"></li>
                            <li>
                                <form action="{{ route('user.logout') }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <div class="content-area">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="bi bi-x-circle"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('public/assets/js/custom.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
