@extends('layouts.frontend')

@section('title', $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/homepage.css') }}">
@endpush

@section('content')
@if($page->slug === 'home')
    @if(isset($settings) && !empty($settings['hero_title']))
    <!-- HERO SECTION - MODERN MLM DESIGN -->
    <section class="hero-modern">
        <!-- Background Elements -->
        <div class="hero-background">
            <div class="hero-gradient-primary"></div>
            <div class="hero-gradient-secondary"></div>
            <div class="hero-glow-orb hero-orb-1"></div>
            <div class="hero-glow-orb hero-orb-2"></div>
        </div>

        <div class="container-fluid px-lg-5">
            <div class="row align-items-center g-5 py-5">
                <!-- Left Content Column -->
                <div class="col-lg-6 col-xl-6">
                    <div class="hero-content" data-aos="fade-right" data-aos-duration="900">
                        
                        <!-- Animated Badge -->
                        <div class="hero-badge-modern" data-aos="zoom-in" data-aos-delay="100">
                            <div class="badge-glow"></div>
                            <div class="badge-content">
                                <i class="bi bi-lightning-charge-fill badge-icon"></i>
                                <span class="badge-text">{{ isset($settings['hero_badge']) && !empty($settings['hero_badge']) ? $settings['hero_badge'] : 'Join Our Network Today' }}</span>
                            </div>
                        </div>

                        <!-- Main Heading -->
                        <div class="hero-heading-block" data-aos="fade-up" data-aos-delay="200">
                            <h1 class="hero-title-modern">
                                {!! $settings['hero_title'] !!}
                            </h1>
                        </div>

                        <!-- Subtitle -->
                        @if($settings['hero_subtitle'])
                        <div class="hero-subtitle-block" data-aos="fade-up" data-aos-delay="300">
                            <p class="hero-subtitle">
                                {!! $settings['hero_subtitle'] !!}
                            </p>
                        </div>
                        @endif

                        <!-- Action Buttons - Modern Design -->
                        <div class="hero-actions-modern" data-aos="fade-up" data-aos-delay="400">
                            @if($settings['hero_button_text'] && $settings['hero_button_url'])
                            <a href="{{ $settings['hero_button_url'] }}" class="btn-hero-primary">
                                <span class="btn-text">{{ $settings['hero_button_text'] }}</span>
                                <i class="bi bi-arrow-right btn-icon"></i>
                                <span class="btn-shimmer"></span>
                            </a>
                            @endif
                            
                            <a href="#features" class="btn-hero-secondary">
                                <i class="bi bi-play-circle-fill"></i>
                                <span>Learn More</span>
                            </a>
                        </div>

                        <!-- Trust Metrics - MLM Focused -->
                        <div class="hero-metrics" data-aos="fade-up" data-aos-delay="500">
                            <div class="metric-item">
                                <div class="metric-value">10K+</div>
                                <div class="metric-label">Active Members</div>
                            </div>
                            <div class="metric-divider"></div>
                            <div class="metric-item">
                                <div class="metric-value">{{ currencySymbol() }}2.5M</div>
                                <div class="metric-label">Total Paid</div>
                            </div>
                            <div class="metric-divider"></div>
                            <div class="metric-item">
                                <div class="metric-value">150+</div>
                                <div class="metric-label">Countries</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Visual Column -->
                <div class="col-lg-6 col-xl-6" data-aos="fade-left" data-aos-delay="200" data-aos-duration="900">
                    <div class="hero-visual-container">
                        <!-- Main Dashboard Preview -->
                        <div class="hero-image-wrapper">
                            <div class="image-frame premium">
                              
                                <div class="frame-body">
                                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=900&h=700&fit=crop&q=80" 
                                         alt="MLM Dashboard" 
                                         class="dashboard-image"
                                         loading="lazy">
                                    <div class="frame-overlay-gradient"></div>
                                </div>
                            </div>
                            <!-- Image Glow Effect -->
                            <div class="image-glow"></div>
                        </div>

                       
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
       
    </section>
@endif

    <!-- Stats Showcase -->
    <section class="stats-showcase">
        <div class="container">
            <div class="stats-premium-grid">
                <div class="stat-premium-card" data-aos="zoom-in" data-aos-delay="0">
                    <div class="stat-premium-icon">
                        <div class="icon-wrapper icon-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                    <div class="stat-premium-content">
                        <div class="stat-premium-number">10K+</div>
                        <div class="stat-premium-label">Active Members</div>
                        <div class="stat-premium-trend">
                            <span class="trend-icon"><i class="bi bi-arrow-up-short"></i></span>
                            <span class="trend-text">+12% this month</span>
                        </div>
                    </div>
                </div>

                <div class="stat-premium-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-premium-icon">
                        <div class="icon-wrapper icon-success">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                    </div>
                    <div class="stat-premium-content">
                        <div class="stat-premium-number">{{ currencySymbol() }}2.5M+</div>
                        <div class="stat-premium-label">Total Earnings</div>
                        <div class="stat-premium-trend">
                            <span class="trend-icon"><i class="bi bi-arrow-up-short"></i></span>
                            <span class="trend-text">+25% growth</span>
                        </div>
                    </div>
                </div>

                <div class="stat-premium-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-premium-icon">
                        <div class="icon-wrapper icon-warning">
                            <i class="bi bi-globe2"></i>
                        </div>
                    </div>
                    <div class="stat-premium-content">
                        <div class="stat-premium-number">150+</div>
                        <div class="stat-premium-label">Countries Worldwide</div>
                        <div class="stat-premium-trend">
                            <span class="trend-icon"><i class="bi bi-globe"></i></span>
                            <span class="trend-text">Global reach</span>
                        </div>
                    </div>
                </div>

                <div class="stat-premium-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-premium-icon">
                        <div class="icon-wrapper icon-info">
                            <i class="bi bi-headset"></i>
                        </div>
                    </div>
                    <div class="stat-premium-content">
                        <div class="stat-premium-number">24/7</div>
                        <div class="stat-premium-label">Expert Support</div>
                        <div class="stat-premium-trend">
                            <span class="trend-icon"><i class="bi bi-check-circle-fill"></i></span>
                            <span class="trend-text">Always online</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-premium">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header-premium" data-aos="fade-up">
                @if(isset($settings) && !empty($settings['features_title']))
                  <span class="eyebrow-text">WHY CHOOSE US</span>    
                <h2 class="section-title-premium">
                    <span class="title-highlight">    {!! nl2br($settings['features_title']) !!} </span>
                    </h2>
                @else
                    <span class="eyebrow-text">WHY CHOOSE US</span>
                    <h2 class="section-title-premium">
                        Everything You Need to <span class="title-highlight">Succeed</span>
                    </h2>
                @endif

                @if(isset($settings) && !empty($settings['features_description']))
                    <p class="section-description-premium">
                        {!! nl2br($settings['features_description']) !!}
                    </p>
                @else
                    <p class="section-description-premium">
                        Our comprehensive platform provides all the tools, support, and infrastructure you need to build a thriving network marketing business and achieve financial independence.
                    </p>
                @endif
            </div>

            <!-- Bento Grid Features -->
            
            @if(isset($settings) && !empty($settings['features_items']) && is_array($settings['features_items']) && count($settings['features_items']) > 0)
               <div class="row g-4">
                    @foreach($settings['features_items'] as $index => $feature)
                    <div class="col-md-4" >
                        <div class="bento-item"> 
                             <div class="bento-bg {{ ($feature['gradient'] ?? false) ? 'bento-bg-gradient' : '' }}"></div>
                              <div class="bento-content">
                                @if(!empty($feature['icon']))
                                    <div class="bento-icon">
                                        <i class="bi {{ $feature['icon'] }}"></i>
                                    </div>
                                @else
                                    <div class="bento-icon">
                                        <i class="bi bi-star-fill"></i>
                                    </div>
                                @endif
                                
                                <h3 class="bento-title">{{ $feature['title'] ?? 'Feature' }}</h3>
                                <p class="bento-description">{!! nl2br($feature['description'] ?? '') !!}</p>
                                
                                @if(!empty($feature['button_text']) && !empty($feature['button_url']))
                                    <a href="{{ $feature['button_url'] }}" class="bento-link">{{ $feature['button_text'] }} <i class="bi bi-arrow-right"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <!-- Default Features -->
                <div class="features-bento-grid">
                    <!-- Large Feature 1 -->
                    <div class="bento-item bento-large-1" data-aos="fade-up" data-aos-delay="0">
                        <div class="bento-bg"></div>
                        <div class="bento-content">
                            <div class="bento-icon-large">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <h3 class="bento-title">High Commission Rewards</h3>
                            <p class="bento-description">Earn up to 30% commission on direct referrals plus generous binary bonuses from your entire team's sales volume.</p>
                            <div class="bento-stats">
                                <div class="mini-stat">
                                    <span class="mini-stat-value">30%</span>
                                    <span class="mini-stat-label">Direct Commission</span>
                                </div>
                                <div class="mini-stat">
                                    <span class="mini-stat-value">10%</span>
                                    <span class="mini-stat-label">Binary Bonus</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Medium Feature 2 -->
                    <div class="bento-item bento-medium-1" data-aos="fade-up" data-aos-delay="100">
                        <div class="bento-bg"></div>
                        <div class="bento-content">
                            <div class="bento-icon">
                                <i class="bi bi-diagram-3-fill"></i>
                            </div>
                            <h3 class="bento-title">Smart Binary System</h3>
                            <p class="bento-description">AI-powered binary compensation plan for maximum earning potential with strategic placement.</p>
                            <a href="#" class="bento-link">Learn more <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Medium Feature 3 -->
                    <div class="bento-item bento-medium-2" data-aos="fade-up" data-aos-delay="150">
                        <div class="bento-bg"></div>
                        <div class="bento-content">
                            <div class="bento-icon">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <h3 class="bento-title">Real-Time Analytics</h3>
                            <p class="bento-description">Monitor team growth, commissions, and genealogy through an intuitive dashboard with live updates.</p>
                            <a href="#" class="bento-link">View dashboard <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Large Feature 4 -->
                    <div class="bento-item bento-large-2" data-aos="fade-up" data-aos-delay="200">
                        <div class="bento-bg bento-bg-gradient"></div>
                        <div class="bento-content">
                            <div class="bento-icon-large">
                                <i class="bi bi-shield-fill-check"></i>
                            </div>
                            <h3 class="bento-title">Bank-Level Security</h3>
                            <p class="bento-description">Your data and earnings protected with military-grade encryption, 2FA authentication, and secure payment processing.</p>
                            <div class="security-badges">
                                <div class="security-badge">
                                    <i class="bi bi-shield-check"></i>
                                    <span>SSL Encrypted</span>
                                </div>
                                <div class="security-badge">
                                    <i class="bi bi-lock-fill"></i>
                                    <span>2FA Enabled</span>
                                </div>
                                <div class="security-badge">
                                    <i class="bi bi-patch-check-fill"></i>
                                    <span>SOC 2 Certified</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Small Feature 5 -->
                    <div class="bento-item bento-small-1" data-aos="fade-up" data-aos-delay="250">
                        <div class="bento-bg"></div>
                        <div class="bento-content">
                            <div class="bento-icon">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <h3 class="bento-title">Expert Support</h3>
                            <p class="bento-description">24/7 dedicated support team, comprehensive training materials, and personalized 1-on-1 coaching.</p>
                        </div>
                    </div>

                    <!-- Small Feature 6 -->
                    <div class="bento-item bento-small-2" data-aos="fade-up" data-aos-delay="300">
                        <div class="bento-bg"></div>
                        <div class="bento-content">
                            <div class="bento-icon">
                                <i class="bi bi-lightning-charge-fill"></i>
                            </div>
                            <h3 class="bento-title">Instant Withdrawals</h3>
                            <p class="bento-description">Withdraw via bank transfer, PayPal, or crypto with zero fees. Payments processed within 24 hours.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- How It Works Section -->
    @if(isset($settings) && !empty($settings['howitworks_steps']) && is_array($settings['howitworks_steps']) && count($settings['howitworks_steps']) > 0)
    <section class="how-it-works-premium">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header-premium" data-aos="fade-up">
                @if(!empty($settings['howitworks_title']))
                    <h2 class="section-title-premium">
                        {!! nl2br($settings['howitworks_title']) !!}
                    </h2>
                @else
                    <h2 class="section-title-premium">How It Works</h2>
                @endif

                @if(!empty($settings['howitworks_description']))
                    <p class="section-description-premium">
                        {!! nl2br($settings['howitworks_description']) !!}
                    </p>
                @endif
            </div>

            <!-- Steps Timeline -->
            <div class="how-it-works-timeline">
                @foreach($settings['howitworks_steps'] as $index => $step)
                    <div class="timeline-step" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="step-number">
                            <span>{{ $index + 1 }}</span>
                        </div>
                        <div class="step-content">
                            @if(!empty($step['icon']))
                                <div class="step-icon">
                                    <i class="bi {{ $step['icon'] }}"></i>
                                </div>
                            @endif
                            <h3 class="step-title">{{ $step['title'] ?? 'Step ' . ($index + 1) }}</h3>
                            <p class="step-description">{!! nl2br($step['description'] ?? '') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Testimonials Section -->
    @if(isset($settings) && !empty($settings['testimonials_items']) && is_array($settings['testimonials_items']) && count($settings['testimonials_items']) > 0)
    <section class="testimonials-premium">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header-premium" data-aos="fade-up">
                @if(!empty($settings['testimonials_title']))
                    <h2 class="section-title-premium">
                        {!! nl2br($settings['testimonials_title']) !!}
                    </h2>
                @else
                    <h2 class="section-title-premium">What Our Members Say</h2>
                @endif

                @if(!empty($settings['testimonials_description']))
                    <p class="section-description-premium">
                        {!! nl2br($settings['testimonials_description']) !!}
                    </p>
                @endif
            </div>

            <!-- Testimonials Grid -->
            <div class="testimonials-grid">
                @foreach($settings['testimonials_items'] as $index => $testimonial)
                    <div class="testimonial-card" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <div class="testimonial-header">
                            @if(!empty($testimonial['avatar']))
                                <img src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] ?? 'User' }}" class="testimonial-avatar">
                            @else
                                <img src="https://i.pravatar.cc/100?img={{ $index }}" alt="{{ $testimonial['name'] ?? 'User' }}" class="testimonial-avatar">
                            @endif
                            <div class="testimonial-meta">
                                <h4 class="testimonial-name">{{ $testimonial['name'] ?? 'Anonymous' }}</h4>
                                @if(!empty($testimonial['role']))
                                    <p class="testimonial-role">{{ $testimonial['role'] }}</p>
                                @endif
                            </div>
                        </div>

                        @if(!empty($testimonial['rating']))
                            <div class="testimonial-rating">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $testimonial['rating'])
                                        <i class="bi bi-star-fill"></i>
                                    @else
                                        <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </div>
                        @endif

                        <p class="testimonial-text">
                            "{!! nl2br($testimonial['text'] ?? '') !!}"
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Packages Section -->
    <section class="packages-premium">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header-premium" data-aos="fade-up">
                @if(isset($settings) && !empty($settings['packages_title']))
                    <h2 class="section-title-premium">
                        {!! nl2br($settings['packages_title']) !!}
                    </h2>
                @else
                    <h2 class="section-title-premium">Choose Your <span class="title-highlight">Package</span></h2>
                @endif

                @if(isset($settings) && !empty($settings['packages_description']))
                    <p class="section-description-premium">
                        {!! nl2br($settings['packages_description']) !!}
                    </p>
                @else
                    <p class="section-description-premium">
                        Select the perfect package to start your journey and unlock unlimited earning potential.
                    </p>
                @endif
            </div>

            <!-- Packages Grid -->
            <div class="packages-grid">
                @if(isset($packages) && !empty($packages))
                    @foreach($packages as $index => $package)
                        <div class="package-card" data-aos="zoom-in" data-aos-delay="{{ $index * 50 }}">
                            @if(!empty($package->is_popular))
                                <div class="package-badge">POPULAR</div>
                            @endif
                            
                            <div class="package-header">
                                <h3 class="package-name">{{ $package->name }}</h3>
                                @if(!empty($package->description))
                                    <p class="package-desc">{{ $package->description }}</p>
                                @endif
                            </div>

                            <div class="package-price">
                                <span class="currency">{{ currencySymbol() }}</span>
                                <span class="amount">{{ number_format($package->price, 2) }}</span>
                                @if(!empty($package->billing_period))
                                    <span class="period">/ {{ $package->billing_period }}</span>
                                @endif
                            </div>

                            <div class="package-features">
                                <!-- Package Commission Details -->
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Direct Referral Bonus: {{ currency($package->direct_referral_bonus) }}</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Pair Commission: {{ currency($package->pair_commission) }}</span>
                                </div>
                                @if($package->capping_limit)
                                    <div class="feature-item">
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>Daily Cap: {{ currency($package->capping_limit) }}</span>
                                    </div>
                                @else
                                    <div class="feature-item">
                                        <i class="bi bi-infinity"></i>
                                        <span>Unlimited Daily Earnings</span>
                                    </div>
                                @endif
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Binary Network Access</span>
                                </div>
                                <div class="feature-item">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Commission Withdrawals</span>
                                </div>
                            </div>

                            <div class="package-action">
                                <a href="{{ route('register') }}" class="btn-package">
                                    <span>Get Started</span>
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-premium">
        <div class="container position-relative" style="z-index: 10;">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="cta-premium-content" data-aos="zoom-in">
                        <!-- Badge -->
                        <div class="cta-premium-badge">
                            <span class="badge-sparkle">✨</span>
                            <span>
                                @if(!empty($settings['cta_title']))
                                    {!! $settings['cta_title'] !!}
                                @else
                                    Join 10,000+ Successful Entrepreneurs
                                @endif
                            </span>
                        </div>

                        <!-- Heading -->
                        <h2 class="cta-premium-title">
                            @if(!empty($settings['cta_description']))
                                {!! nl2br($settings['cta_description']) !!}
                            @else
                                Ready to Transform<br><span class="title-gradient-alt">Your Life?</span>
                            @endif
                        </h2>

                        <!-- Main CTA -->
                        <div class="cta-premium-action">
                            @if(!empty($settings['cta_button_url']) && !empty($settings['cta_button_text']))
                                <a href="{{ $settings['cta_button_url'] }}" class="btn-cta-premium">
                                    <span class="btn-cta-content">
                                        <span>{{ $settings['cta_button_text'] }}</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn-cta-premium">
                                    <span class="btn-cta-content">
                                        <span>Create Free Account</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </span>
                                </a>
                            @endif
                        </div>

                        <!-- Trust Features -->
                        <div class="cta-trust-features">
                            <div class="trust-feature-item">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Free forever</span>
                            </div>
                            <div class="trust-feature-item">
                                <i class="bi bi-credit-card"></i>
                                <span>No credit card</span>
                            </div>
                            <div class="trust-feature-item">
                                <i class="bi bi-shield-check"></i>
                                <span>Cancel anytime</span>
                            </div>
                        </div>

                        <!-- Social Proof -->
                        <div class="cta-social-proof">
                            <div class="proof-avatars">
                                <img src="https://i.pravatar.cc/100?img=1" alt="User" class="proof-avatar">
                                <img src="https://i.pravatar.cc/100?img=2" alt="User" class="proof-avatar">
                                <img src="https://i.pravatar.cc/100?img=3" alt="User" class="proof-avatar">
                                <img src="https://i.pravatar.cc/100?img=4" alt="User" class="proof-avatar">
                                <span class="proof-count">+10K</span>
                            </div>
                            <div class="proof-text">
                                <div class="proof-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                </div>
                                <p>Rated 4.9/5 from 2,500+ reviews</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@else
    <!-- Regular Page Content -->
    <section class="page-content-premium">
        <div class="page-content-bg"></div>
        
        <div class="container position-relative" style="z-index: 10;">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <!-- Page Header -->
                    <div class="page-header" data-aos="fade-up">
                        <h1 class="page-title">{{ $page->title }}</h1>
                        @if($page->meta_description)
                        <p class="page-subtitle">{{ $page->meta_description }}</p>
                        @endif
                    </div>

                    <!-- Page Article -->
                    <article class="page-article" data-aos="fade-up" data-aos-delay="100">
                        <div class="article-content">
                            {!! $page->content !!}
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endif
@endsection
