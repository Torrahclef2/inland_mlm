<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Member Login - Inland MLM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(99, 102, 241, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* Left Brand Section */
        .login-brand-section {
            flex: 1;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.95) 0%, rgba(59, 130, 246, 0.95) 100%);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .login-brand-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 20s ease-in-out infinite;
        }

        .login-brand-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -20%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: float 15s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            33% { transform: translateY(-30px) translateX(20px); }
            66% { transform: translateY(30px) translateX(-20px); }
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 80px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .brand-logo i {
            font-size: 32px;
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-headline {
            margin-bottom: 24px;
        }

        .brand-headline h1 {
            font-family: 'Sora', sans-serif;
            font-size: 42px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 16px;
            letter-spacing: -1.5px;
        }

        .brand-headline p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.95;
            font-weight: 400;
        }

        .brand-features {
            position: relative;
            z-index: 2;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .feature-item {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            align-items: flex-start;
        }

        .feature-item i {
            font-size: 20px;
            margin-top: 2px;
            flex-shrink: 0;
            opacity: 0.9;
        }

        .feature-item span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Right Login Form Section */
        .login-form-section {
            flex: 1;
            background: #ffffff;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form-container {
            max-width: 420px;
            margin: 0 auto;
            width: 100%;
        }

        .login-header {
            margin-bottom: 40px;
        }

        .login-header h2 {
            font-family: 'Sora', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            font-size: 15px;
            color: #64748b;
            font-weight: 400;
        }

        /* Form Styling */
        .login-form-group {
            margin-bottom: 24px;
        }

        .login-form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }

        .login-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .login-input-icon {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 18px;
            pointer-events: none;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .login-form-input {
            width: 100%;
            padding: 12px 16px 12px 48px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            background: #f8fafc;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #1e293b;
        }

        .login-form-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .login-form-input::placeholder {
            color: #cbd5e1;
        }

        .login-input-wrapper:focus-within .login-input-icon {
            color: #6366f1;
            transform: scale(1.1);
        }

        /* Password toggle button */
        .password-toggle {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 18px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 3;
        }

        .password-toggle:hover {
            color: #6366f1;
        }

        .password-toggle:active {
            transform: scale(0.95);
        }

        /* Checkbox styling */
        .login-checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .login-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 1.5px solid #e2e8f0;
            border-radius: 6px;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.3s ease;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-checkbox:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .login-checkbox:checked {
            background: #6366f1;
            border-color: #6366f1;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23fff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 8l4 4 8-8'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 12px;
        }

        .login-checkbox:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .login-checkbox-label {
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        /* Submit button */
        .login-submit-btn {
            width: 100%;
            padding: 12px 16px;
            background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .login-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }

        .login-submit-btn:active {
            transform: translateY(0);
        }

        .login-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Forgot password link */
        .login-forgot-link {
            text-align: center;
            margin-top: 16px;
        }

        .login-forgot-link a {
            font-size: 14px;
            color: #6366f1;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .login-forgot-link a:hover {
            color: #4f46e5;
        }

        /* Error messages */
        .login-error-box {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 24px;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .login-error-box.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-error-box ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .login-error-box li {
            color: #991b1b;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .login-error-box li::before {
            content: '⚠';
            flex-shrink: 0;
        }

        /* Signup link */
        .login-signup-section {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }

        .login-signup-text {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        .login-signup-link {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-signup-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        /* Admin link */
        .login-admin-link {
            text-align: center;
            margin-top: 12px;
        }

        .login-admin-link a {
            color: #94a3b8;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .login-admin-link a:hover {
            color: #6366f1;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .login-brand-section {
                padding: 40px 30px;
            }

            .login-form-section {
                padding: 40px 30px;
            }

            .brand-headline h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }

            .login-brand-section {
                padding: 40px 24px;
                min-height: 280px;
                justify-content: center;
            }

            .login-brand-section::before,
            .login-brand-section::after {
                display: none;
            }

            .brand-logo {
                margin-bottom: 24px;
            }

            .brand-headline h1 {
                font-size: 28px;
                margin-bottom: 12px;
            }

            .brand-headline p {
                font-size: 14px;
            }

            .brand-features {
                display: none;
            }

            .login-form-section {
                padding: 32px 24px;
            }

            .login-form-container {
                max-width: 100%;
            }

            .login-header h2 {
                font-size: 28px;
            }

            .login-header p {
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .login-brand-section {
                min-height: 200px;
                padding: 24px 16px;
            }

            .login-form-section {
                padding: 24px 16px;
            }

            .brand-logo {
                font-size: 18px;
            }

            .brand-headline h1 {
                font-size: 24px;
                margin-bottom: 10px;
            }

            .login-header h2 {
                font-size: 24px;
                margin-bottom: 6px;
            }

            .login-form-input {
                padding: 11px 14px 11px 44px;
                font-size: 16px;
            }

            .login-input-icon {
                left: 14px;
                font-size: 16px;
            }

            .password-toggle {
                right: 12px;
                font-size: 16px;
            }
        }

        /* Loading state */
        .login-submit-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .login-submit-btn.loading::after {
            content: '';
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-left: 4px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Brand Section -->
        <div class="login-brand-section">
            <div class="brand-content">
                <div class="brand-logo">
                    <i class="bi bi-gem"></i>
                    <span>Inland MLM</span>
                </div>

                <div class="brand-headline">
                    <h1>Unlock Your Financial Potential</h1>
                    <p>Join thousands of successful members building their empire with our advanced MLM platform.</p>
                </div>
            </div>

            <div class="brand-features">
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Secure & Encrypted Connections</span>
                </div>
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Real-Time Analytics Dashboard</span>
                </div>
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>24/7 Professional Support</span>
                </div>
                <div class="feature-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Instant Withdrawals Available</span>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="login-form-section">
            <div class="login-form-container">
                <div class="login-header">
                    <h2>Welcome Back</h2>
                    <p>Sign in to access your account and network</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                <div class="login-error-box show">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('user.login.post') }}" id="loginForm" novalidate>
                    @csrf

                    <!-- Email Field -->
                    <div class="login-form-group">
                        <label for="email" class="login-form-label">Email Address</label>
                        <div class="login-input-wrapper">
                            <i class="bi bi-envelope login-input-icon"></i>
                            <input 
                                type="email" 
                                class="login-form-input @error('email') is-invalid @enderror" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                placeholder="you@example.com"
                                required 
                                autofocus
                                autocomplete="email">
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="login-form-group">
                        <label for="password" class="login-form-label">Password</label>
                        <div class="login-input-wrapper">
                            <i class="bi bi-lock login-input-icon"></i>
                            <input 
                                type="password" 
                                class="login-form-input @error('password') is-invalid @enderror" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••"
                                required
                                autocomplete="current-password">
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="login-checkbox-group">
                        <input 
                            type="checkbox" 
                            class="login-checkbox" 
                            id="remember" 
                            name="remember" 
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="login-checkbox-label" for="remember">Remember me for 30 days</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-submit-btn">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span>Sign In</span>
                    </button>

                    <!-- Forgot Password -->
                    <div class="login-forgot-link">
                        <a href="#">Forgot your password?</a>
                    </div>
                </form>

                <!-- Signup Section -->
                <div class="login-signup-section">
                    <p class="login-signup-text">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="login-signup-link">Create free account</a>
                    </p>
                </div>

                <!-- Admin Link -->
                <div class="login-admin-link">
                    <a href="{{ route('admin.login') }}">
                        <i class="bi bi-shield-lock"></i>
                        <span>Admin Login</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password visibility toggle
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('password');

        if (passwordToggle && passwordInput) {
            passwordToggle.addEventListener('click', function(e) {
                e.preventDefault();
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                
                // Update icon
                this.innerHTML = isPassword 
                    ? '<i class="bi bi-eye-slash"></i>' 
                    : '<i class="bi bi-eye"></i>';
            });
        }

        // Form submission handling
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.querySelector('.login-submit-btn');

        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                }
            });
        }

        // Auto-focus on error
        const errorBox = document.querySelector('.login-error-box.show');
        if (errorBox) {
            const firstInput = document.querySelector('.login-form-input');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
        }
    </script>
</body>
</html>
