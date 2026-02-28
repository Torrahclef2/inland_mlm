<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - Inland MLM</title>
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

        .register-wrapper {
            position: relative;
            z-index: 1;
            height: 100vh;
            display: flex;
            align-items: stretch;
            overflow: hidden;
        }

        /* Left Brand Section */
        .register-brand-section {
            flex: 1;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.95) 0%, rgba(59, 130, 246, 0.95) 100%);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            color: white;
            height: 100vh;
        }

        .register-brand-section::before {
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

        .register-brand-section::after {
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
            margin-bottom: 60px;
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
            font-size: 40px;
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

        .brand-benefits {
            position: relative;
            z-index: 2;
            padding-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .benefit-item {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            align-items: flex-start;
        }

        .benefit-item i {
            font-size: 20px;
            margin-top: 2px;
            flex-shrink: 0;
            opacity: 0.9;
        }

        .benefit-item span {
            font-size: 14px;
            font-weight: 500;
        }

        /* Right Register Form Section */
        .register-form-section {
            flex: 1;
            background: #ffffff;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow-y: auto;
            overflow-x: hidden;
            height: 100vh;
            scrollbar-width: thin;
            scrollbar-color: #e2e8f0 #f8fafc;
        }

        .register-form-section::-webkit-scrollbar {
            width: 8px;
        }

        .register-form-section::-webkit-scrollbar-track {
            background: #f8fafc;
        }

        .register-form-section::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 4px;
        }

        .register-form-section::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }

        .register-form-container {
            max-width: 420px;
            margin: 0 auto;
            width: 100%;
        }

        .register-header {
            margin-bottom: 32px;
        }

        .register-header h2 {
            font-family: 'Sora', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .register-header p {
            font-size: 15px;
            color: #64748b;
            font-weight: 400;
        }

        /* Form Styling */
        .register-form-group {
            margin-bottom: 20px;
        }

        .register-form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }

        .register-form-label .optional {
            font-weight: 400;
            color: #94a3b8;
        }

        .register-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .register-input-icon {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 18px;
            pointer-events: none;
            z-index: 2;
            transition: all 0.3s ease;
        }

        .register-form-input {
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

        .register-form-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .register-form-input::placeholder {
            color: #cbd5e1;
        }

        .register-input-wrapper:focus-within .register-input-icon {
            color: #6366f1;
            transform: scale(1.1);
        }

        .form-helper-text {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 6px;
            display: block;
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

        /* Position select */
        .register-form-select {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            background: #f8fafc;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #1e293b;
            cursor: pointer;
        }

        .register-form-select:focus {
            outline: none;
            background: #ffffff;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* Sponsor info box */
        .sponsor-info-box {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
            border: 1.5px solid rgba(99, 102, 241, 0.3);
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 24px;
            display: none;
        }

        .sponsor-info-box.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        .sponsor-info-box i {
            color: #6366f1;
            margin-right: 8px;
            font-size: 18px;
        }

        .sponsor-info-box strong {
            color: #4f46e5;
        }

        .sponsor-info-box .sponsor-name {
            font-weight: 600;
            color: #1e293b;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid rgba(99, 102, 241, 0.2);
        }

        /* Error messages */
        .register-error-box {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 24px;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .register-error-box.show {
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

        .register-error-box ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .register-error-box li {
            color: #991b1b;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .register-error-box li::before {
            content: '⚠';
            flex-shrink: 0;
        }

        /* Submit button */
        .register-submit-btn {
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
            margin-top: 8px;
        }

        .register-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
        }

        .register-submit-btn:active {
            transform: translateY(0);
        }

        .register-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Login link */
        .register-login-section {
            text-align: center;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .register-login-text {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
        }

        .register-login-link {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .register-login-link:hover {
            color: #4f46e5;
            text-decoration: underline;
        }

        /* Loading state */
        .register-submit-btn.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .register-submit-btn.loading::after {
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

        /* Responsive Design */
        @media (max-width: 1024px) {
            .register-brand-section {
                padding: 40px 30px;
            }

            .register-form-section {
                padding: 40px 30px;
            }

            .brand-headline h1 {
                font-size: 36px;
            }
        }

        @media (max-width: 768px) {
            .register-wrapper {
                flex-direction: column;
                height: auto;
                overflow: auto;
            }

            .register-brand-section {
                padding: 40px 24px;
                min-height: 280px;
                height: auto;
                justify-content: center;
            }

            .register-brand-section::before,
            .register-brand-section::after {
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

            .brand-benefits {
                display: none;
            }

            .register-form-section {
                padding: 32px 24px;
                height: auto;
                min-height: auto;
            }

            .register-form-container {
                max-width: 100%;
            }

            .register-header h2 {
                font-size: 28px;
            }

            .register-header p {
                font-size: 14px;
            }

            .register-form-group {
                margin-bottom: 16px;
            }
        }

        @media (max-width: 480px) {
            .register-brand-section {
                min-height: 200px;
                padding: 24px 16px;
            }

            .register-form-section {
                padding: 24px 16px;
            }

            .brand-logo {
                font-size: 18px;
            }

            .brand-headline h1 {
                font-size: 24px;
                margin-bottom: 10px;
            }

            .register-header h2 {
                font-size: 24px;
                margin-bottom: 6px;
            }

            .register-form-input,
            .register-form-select {
                padding: 11px 14px 11px 44px;
                font-size: 16px;
            }

            .register-input-icon {
                left: 14px;
                font-size: 16px;
            }

            .password-toggle {
                right: 12px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <!-- Brand Section -->
        <div class="register-brand-section">
            <div class="brand-content">
                <div class="brand-logo">
                    <i class="bi bi-gem"></i>
                    <span>Inland MLM</span>
                </div>

                <div class="brand-headline">
                    <h1>Start Your Journey Today</h1>
                    <p>Join our thriving community and begin building your network with industry-leading tools and support.</p>
                </div>
            </div>

            <div class="brand-benefits">
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Free Account Setup - No Hidden Fees</span>
                </div>
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Instant Access to Analytics</span>
                </div>
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Complete Training Materials</span>
                </div>
                <div class="benefit-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Dedicated Account Manager</span>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="register-form-section">
            <div class="register-form-container">
                <div class="register-header">
                    <h2>Create Account</h2>
                    <p>Join thousands of successful members</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                <div class="register-error-box show">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Sponsor Info -->
                @if($sponsor)
                <div class="sponsor-info-box show">
                    <i class="bi bi-person-check-fill"></i>
                    <strong>You will be registered under:</strong>
                    <div class="sponsor-name">
                        {{ $sponsor->name }} ({{ $sponsor->username }})
                    </div>
                </div>
                @endif

                <!-- Registration Form -->
                <form method="POST" action="{{ route('register.post') }}" id="registerForm" novalidate>
                    @csrf

                    <!-- Sponsor Username (if no sponsor) -->
                    @if(!$sponsor)
                    <div class="register-form-group">
                        <label for="sponsor_id" class="register-form-label">Sponsor Username <span class="optional">(Optional)</span></label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-person-badge register-input-icon"></i>
                            <input 
                                type="text" 
                                class="register-form-input @error('sponsor_id') is-invalid @enderror" 
                                id="sponsor_id" 
                                name="sponsor_id" 
                                value="{{ old('sponsor_id', request('ref')) }}" 
                                placeholder="sponsor_username">
                        </div>
                        <span class="form-helper-text"><i class="bi bi-info-circle"></i> Enter your sponsor's username if you have one</span>
                    </div>
                    @else
                    <input type="hidden" name="sponsor_id" value="{{ $sponsor->username }}">
                    @endif

                    <!-- Full Name -->
                    <div class="register-form-group">
                        <label for="name" class="register-form-label">Full Name</label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-person register-input-icon"></i>
                            <input 
                                type="text" 
                                class="register-form-input @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}" 
                                placeholder="John Doe"
                                required 
                                autofocus>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="register-form-group">
                        <label for="email" class="register-form-label">Email Address</label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-envelope register-input-icon"></i>
                            <input 
                                type="email" 
                                class="register-form-input @error('email') is-invalid @enderror" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                placeholder="you@example.com"
                                required 
                                autocomplete="email">
                        </div>
                    </div>

                    <!-- Username -->
                    <div class="register-form-group">
                        <label for="username" class="register-form-label">Username</label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-at register-input-icon"></i>
                            <input 
                                type="text" 
                                class="register-form-input @error('username') is-invalid @enderror" 
                                id="username" 
                                name="username" 
                                value="{{ old('username') }}" 
                                placeholder="john_doe"
                                required>
                        </div>
                        <span class="form-helper-text"><i class="bi bi-info-circle"></i> 4-20 characters, letters, numbers, dash and underscore</span>
                    </div>

                    <!-- Phone -->
                    <div class="register-form-group">
                        <label for="phone" class="register-form-label">Phone Number <span class="optional">(Optional)</span></label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-telephone register-input-icon"></i>
                            <input 
                                type="text" 
                                class="register-form-input @error('phone') is-invalid @enderror" 
                                id="phone" 
                                name="phone" 
                                value="{{ old('phone') }}" 
                                placeholder="+1 (555) 123-4567">
                        </div>
                    </div>

                    <!-- Position (if sponsored) -->
                    @if($sponsor)
                    <div class="register-form-group">
                        <label for="position" class="register-form-label">Position in Tree</label>
                        <select 
                            id="position" 
                            name="position" 
                            class="register-form-select @error('position') is-invalid @enderror" 
                            required>
                            <option value="">-- Select Position --</option>
                            <option value="left" {{ old('position') == 'left' ? 'selected' : '' }}>Left</option>
                            <option value="right" {{ old('position') == 'right' ? 'selected' : '' }}>Right</option>
                        </select>
                    </div>
                    @endif

                    <!-- Password -->
                    <div class="register-form-group">
                        <label for="password" class="register-form-label">Password</label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-lock register-input-icon"></i>
                            <input 
                                type="password" 
                                class="register-form-input @error('password') is-invalid @enderror" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••"
                                required
                                autocomplete="new-password">
                            <button type="button" class="password-toggle" data-target="password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <span class="form-helper-text"><i class="bi bi-info-circle"></i> At least 8 characters with uppercase, lowercase, and numbers</span>
                    </div>

                    <!-- Confirm Password -->
                    <div class="register-form-group">
                        <label for="password_confirmation" class="register-form-label">Confirm Password</label>
                        <div class="register-input-wrapper">
                            <i class="bi bi-lock register-input-icon"></i>
                            <input 
                                type="password" 
                                class="register-form-input @error('password_confirmation') is-invalid @enderror" 
                                id="password_confirmation" 
                                name="password_confirmation" 
                                placeholder="••••••••"
                                required
                                autocomplete="new-password">
                            <button type="button" class="password-toggle" data-target="password_confirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="register-submit-btn">
                        <i class="bi bi-person-plus"></i>
                        <span>Create Account</span>
                    </button>
                </form>

                <!-- Login Link -->
                <div class="register-login-section">
                    <p class="register-login-text">
                        Already have an account? 
                        <a href="{{ route('user.login') }}" class="register-login-link">Sign in here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Password visibility toggle
        document.querySelectorAll('.password-toggle').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                
                if (input) {
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    this.innerHTML = isPassword 
                        ? '<i class="bi bi-eye-slash"></i>' 
                        : '<i class="bi bi-eye"></i>';
                }
            });
        });

        // Form submission handling
        const registerForm = document.getElementById('registerForm');
        const submitBtn = document.querySelector('.register-submit-btn');

        if (registerForm) {
            registerForm.addEventListener('submit', function() {
                if (submitBtn) {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                }
            });
        }

        // Auto-focus on error
        const errorBox = document.querySelector('.register-error-box.show');
        if (errorBox) {
            const firstInput = document.querySelector('.register-form-input');
            if (firstInput) {
                setTimeout(() => firstInput.focus(), 100);
            }
        }
    </script>
</body>
</html>
