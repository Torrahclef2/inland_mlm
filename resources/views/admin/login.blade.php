<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inland MLM Admin Panel Login">
    <meta name="theme-color" content="{{ $colors['primary_color'] ?? '#6366f1' }}">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login - Inland MLM</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}?v={{ time() }}">
    
    <style>
        :root {
            --primary-color: {{ $colors['primary_color'] ?? '#6366f1' }};
            --secondary-color: {{ $colors['secondary_color'] ?? '#8b5cf6' }};
            --accent-color: {{ $colors['accent_color'] ?? '#ec4899' }};
            --success-color: {{ $colors['success_color'] ?? '#10b981' }};
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --dark-bg: #0f172a;
            --light-bg: #f8fafc;
        }
    </style>
</head>
<body class="admin-login-body">
    <div class="admin-login-container">
        <!-- Background Elements -->
        <div class="admin-login-bg-gradient"></div>
        <div class="admin-login-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <!-- Ambient Light Effect -->
        <div class="admin-login-light-effect"></div>

        <div class="admin-login-wrapper">
            <!-- Logo Section -->
            <div class="admin-login-header">
                <div class="admin-logo-container">
                    <div class="admin-logo-icon">
                        <i class="bi bi-gem"></i>
                    </div>
                    <div>
                        <h1 class="admin-logo-text">Inland MLM</h1>
                        <p class="admin-logo-subtitle">Administration Panel</p>
                    </div>
                </div>
            </div>

            <!-- Login Card -->
            <div class="admin-login-card">
                <div class="admin-login-card-header">
                    <div class="admin-login-icon-wrapper">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h2 class="admin-login-title">Admin Login</h2>
                    <p class="admin-login-subtitle">Secure access to your administration dashboard</p>
                </div>

                <div class="admin-login-card-body">
                    @if ($errors->any())
                        <div class="admin-alert alert-danger" role="alert">
                            <div class="admin-alert-icon">
                                <i class="bi bi-exclamation-circle-fill"></i>
                            </div>
                            <div class="admin-alert-content">
                                <h6>Authentication Failed</h6>
                                <p>{{ $errors->first() }}</p>
                            </div>
                            <button type="button" class="admin-alert-close" aria-label="Close alert">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.post') }}" class="admin-login-form" id="loginForm" novalidate>
                        @csrf

                        <!-- Email Field -->
                        <div class="admin-form-group">
                            <label for="email" class="admin-form-label">
                                <i class="bi bi-envelope"></i>
                                Email Address
                            </label>
                            <div class="admin-form-input-wrapper">
                                <input 
                                    type="email" 
                                    class="admin-form-input @error('email') error @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    placeholder="admin@example.com"
                                    required 
                                    autofocus
                                    autocomplete="email"
                                    aria-label="Email Address"
                                    aria-describedby="emailError">
                                <span class="admin-form-validation-icon">
                                    <i class="bi bi-check-circle"></i>
                                </span>
                            </div>
                            @error('email')
                                <span class="admin-form-error" id="emailError">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="admin-form-group">
                            <label for="password" class="admin-form-label">
                                <i class="bi bi-lock"></i>
                                Password
                            </label>
                            <div class="admin-password-wrapper">
                                <input 
                                    type="password" 
                                    class="admin-form-input @error('password') error @enderror" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Enter your secure password"
                                    required
                                    autocomplete="current-password"
                                    aria-label="Password"
                                    aria-describedby="passwordError capsWarning">
                                <button type="button" class="admin-password-toggle" onclick="togglePasswordVisibility()" aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <!-- Capslock Warning -->
                            <div class="admin-caps-warning" id="capsWarning" style="display: none;">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span>Caps Lock is ON</span>
                            </div>
                            @error('password')
                                <span class="admin-form-error" id="passwordError">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="admin-form-group admin-checkbox-group">
                            <label class="admin-checkbox-label">
                                <input type="checkbox" name="remember" class="admin-checkbox-input" aria-label="Remember me on this device">
                                <span class="admin-checkbox-text">Remember me on this device</span>
                            </label>
                            <span class="admin-security-hint">
                                <i class="bi bi-shield-check"></i>
                                Secure connection
                            </span>
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="admin-login-btn" id="loginBtn" aria-label="Sign in to admin panel">
                            <span class="admin-login-btn-text">
                                <i class="bi bi-box-arrow-in-right"></i>
                                Sign In
                            </span>
                            <span class="admin-login-btn-loader" aria-hidden="true">
                                <i class="bi bi-hourglass-split"></i>
                            </span>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="admin-login-divider">
                        <span>or</span>
                    </div>

                    <!-- Alternative Login -->
                    <div class="admin-login-alternative">
                        <p>Are you a user?</p>
                        <a href="{{ route('user.login') }}" class="admin-login-alt-btn" aria-label="Switch to user login">
                            <i class="bi bi-person-circle"></i>
                            User Login
                        </a>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="admin-login-footer">
                <p>&copy; 2026 Inland MLM. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password Visibility Toggle
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const btn = document.querySelector('.admin-password-toggle');
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
                btn.setAttribute('aria-label', 'Hide password');
            } else {
                input.type = 'password';
                btn.innerHTML = '<i class="bi bi-eye"></i>';
                btn.setAttribute('aria-label', 'Show password');
            }
        }

        // Capslock Detection
        document.getElementById('password').addEventListener('keypress', function(e) {
            const capsWarning = document.getElementById('capsWarning');
            const isCapsLocked = e.getModifierState('CapsLock');
            if (isCapsLocked) {
                capsWarning.style.display = 'flex';
            } else {
                capsWarning.style.display = 'none';
            }
        });

        // Real-time Email Validation
        document.getElementById('email').addEventListener('blur', function() {
            const input = this;
            const wrapper = input.parentElement;
            const icon = wrapper.querySelector('.admin-form-validation-icon');
            
            if (input.value && input.checkValidity()) {
                input.classList.add('valid');
                icon.style.display = 'flex';
            } else {
                input.classList.remove('valid');
                icon.style.display = 'none';
            }
        });

        // Form submission animation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.disabled = true;
        });

        // Alert Close
        document.querySelectorAll('.admin-alert-close').forEach(btn => {
            btn.addEventListener('click', function() {
                this.closest('.admin-alert').style.animation = 'slideOut 0.3s ease-out forwards';
                setTimeout(() => {
                    this.closest('.admin-alert').remove();
                }, 300);
            });
        });

        // Keyboard Navigation
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && (document.activeElement === document.getElementById('email') || 
                document.activeElement === document.getElementById('password'))) {
                document.getElementById('loginForm').submit();
            }
        });
    </script>
</body>
</html>
