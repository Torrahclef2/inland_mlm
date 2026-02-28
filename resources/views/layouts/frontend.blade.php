<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MLM Platform') - {{ $settings['site_name']->value ?? 'Inland MLM' }}</title>
    <meta name="description" content="@yield('meta_description', 'Build your financial freedom with our MLM platform')">
    <meta name="keywords" content="@yield('meta_keywords', 'mlm, network marketing, passive income')">
    
    <!-- Dynamic Favicon -->
    @if($settings && isset($settings['site_favicon']) && $settings['site_favicon']->value)
        <link rel="icon" type="image/x-icon" href="{{ asset('public/'.$settings['site_favicon']->value) }}">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- AOS Animation Library -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    
    <!-- Custom Frontend CSS -->
    <link rel="stylesheet" href="{{ asset('public/css/homepage.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('public/css/frontend-premium.css') }}?v={{ time() }}">
    
    <style>
        :root {
            --primary-color: {{ $colors['primary_color'] }};
            --secondary-color: {{ $colors['secondary_color'] }};
            --accent-color: {{ $colors['accent_color'] }};
            --success-color: {{ $colors['success_color'] }};
            --primary-gradient: linear-gradient(135deg, {{ $colors['primary_color'] }} 0%, {{ $colors['secondary_color'] }} 100%);
            --primary-light: color-mix(in srgb, {{ $colors['primary_color'] }} 70%, white);
            --accent-light: color-mix(in srgb, {{ $colors['accent_color'] }} 70%, white);
            /* RGB versions for transparency effects */
            --primary-color-rgb: {{ implode(', ', array_map('hexdec', [substr($colors['primary_color'], 1, 2), substr($colors['primary_color'], 3, 2), substr($colors['primary_color'], 5, 2)])) }};
            --secondary-color-rgb: {{ implode(', ', array_map('hexdec', [substr($colors['secondary_color'], 1, 2), substr($colors['secondary_color'], 3, 2), substr($colors['secondary_color'], 5, 2)])) }};
            --accent-color-rgb: {{ implode(', ', array_map('hexdec', [substr($colors['accent_color'], 1, 2), substr($colors['accent_color'], 3, 2), substr($colors['accent_color'], 5, 2)])) }};
            --success-color-rgb: {{ implode(', ', array_map('hexdec', [substr($colors['success_color'], 1, 2), substr($colors['success_color'], 3, 2), substr($colors['success_color'], 5, 2)])) }};
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #64748B;
            --bg-light: #F8FAFC;
            --bg-gradient: linear-gradient(180deg, #ffffff 0%, #F9FAFB 100%);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 16px 48px rgba(0, 0, 0, 0.16);
            --shadow-colored: 0 20px 50px rgba(99, 102, 241, 0.25);
            --border-radius-sm: 8px;
            --border-radius-md: 16px;
            --border-radius-lg: 24px;
            --border-radius-xl: 32px;
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 3rem;
            --spacing-xl: 5rem;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                @if($settings && isset($settings['site_logo']) && $settings['site_logo']->value)
                    <img src="{{ asset('public/'.$settings['site_logo']->value) }}" alt="Logo" style="height: 40px; object-fit: contain; margin-right: 10px;">
                @else
                    <i class="bi bi-diagram-3"></i>
                @endif
                {{ $settings['site_name']->value ?? 'Inland MLM' }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page', 'about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page', 'how-it-works') }}">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('page', 'contact') }}">Contact</a>
                    </li>
                    @if(auth()->check())
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-primary" href="{{ route('user.dashboard') }}">Dashboard</a>
                    </li>
                    @else
                    <li class="nav-item ms-2">
                        <a class="btn btn-outline-primary me-2" href="{{ route('user.login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-primary" href="{{ route('register') }}">Join Now</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5>{{ $settings['site_name']->value ?? 'Inland MLM' }}</h5>
                    <p class="ptx">Build your financial freedom with our proven network marketing system.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('page', 'about') }}">About Us</a></li>
                        <li><a href="{{ route('page', 'how-it-works') }}">How It Works</a></li>
                        <li><a href="{{ route('page', 'contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Legal</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Refund Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled ptx">
                        <li><i class="bi bi-envelope me-2 "></i>support@example.com</li>
                        <li><i class="bi bi-phone me-2 "></i>+1 234 567 8900</li>
                        <li><i class="bi bi-geo-alt me-2 "></i>123 Business St, City</li>
                    </ul>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1)">
            <div class="text-center proof-text">
                <p>&copy; {{ date('Y') }} {{ $settings['site_name']->value ?? 'Inland MLM' }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop" aria-label="Scroll to top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            const scrollTop = document.getElementById('scrollTop');
            
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // Scroll to top button
            if (window.scrollY > 300) {
                scrollTop.classList.add('visible');
            } else {
                scrollTop.classList.remove('visible');
            }
        });

        // Scroll to top functionality
        document.getElementById('scrollTop').addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Animate on scroll
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -80px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.addEventListener('DOMContentLoaded', function() {
            // Observe animated elements
            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });

            // Add smooth hover effect to images
            document.querySelectorAll('.hero-image img').forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '1';
                });
            });

            // Add active state to nav links
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.style.color = 'var(--primary-color)';
                }
            });
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animate on scroll
        const observerOptions = {
            root: null,
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Counter Animation
        document.querySelectorAll('[data-count]').forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            const counterObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        counterObserver.unobserve(entry.target);
                    }
                });
            });
            
            counterObserver.observe(counter);
        });
    </script>

    <!-- AOS Animation -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 100
        });
    </script>
    
    @stack('scripts')
</body>
</html>
