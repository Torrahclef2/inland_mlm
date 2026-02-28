<!-- Hero Section - Senior Design -->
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
            <div class="col-lg-5 col-xl-6">
                <div class="hero-content" data-aos="fade-right" data-aos-duration="900">
                    
                    <!-- Animated Badge -->
                    @if($section->badge_text)
                    <div class="hero-badge-modern" data-aos="zoom-in" data-aos-delay="100">
                        <div class="badge-glow"></div>
                        <div class="badge-content">
                            <i class="bi bi-lightning-charge-fill badge-icon"></i>
                            <span class="badge-text">{{ $section->badge_text }}</span>
                        </div>
                    </div>
                    @endif

                    <!-- Main Heading with Enhanced Typography -->
                    @if($section->title)
                    <div class="hero-heading-block" data-aos="fade-up" data-aos-delay="200">
                        <h1 class="hero-title-modern">
                            {!! $section->title !!}
                        </h1>
                    </div>
                    @endif

                    <!-- Subtitle -->
                    @if($section->description)
                    <div class="hero-subtitle-block" data-aos="fade-up" data-aos-delay="300">
                        <p class="hero-subtitle">
                            {{ $section->description }}
                        </p>
                    </div>
                    @endif

                    <!-- Action Buttons - Modern Design -->
                    <div class="hero-actions-modern" data-aos="fade-up" data-aos-delay="400">
                        @if($section->button_primary_text && $section->button_primary_link)
                        <a href="{{ $section->button_primary_link }}" class="btn-hero-primary">
                            <span class="btn-text">{{ $section->button_primary_text }}</span>
                            <i class="bi bi-arrow-right btn-icon"></i>
                            <span class="btn-shimmer"></span>
                        </a>
                        @endif
                        
                        @if($section->button_secondary_text && $section->button_secondary_link)
                        <a href="{{ $section->button_secondary_link }}" class="btn-hero-secondary">
                            <i class="bi bi-play-circle-fill"></i>
                            <span>{{ $section->button_secondary_text }}</span>
                        </a>
                        @endif
                    </div>

                    <!-- Trust Metrics -->
                    @php $trustItems = $section->getTrustItems(); @endphp
                    @if($trustItems && count($trustItems) > 0)
                    <div class="hero-metrics" data-aos="fade-up" data-aos-delay="500">
                        @foreach($trustItems as $index => $item)
                        <div class="metric-item">
                            <div class="metric-value">{{ $item['value'] ?? 'N/A' }}</div>
                            <div class="metric-label">{{ $item['label'] ?? 'Label' }}</div>
                        </div>
                        @if($loop->not_last)
                        <div class="metric-divider"></div>
                        @endif
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Visual Column -->
            <div class="col-lg-7 col-xl-6" data-aos="fade-left" data-aos-delay="200" data-aos-duration="900">
                <div class="hero-visual-container">
                    <!-- Main Dashboard Preview -->
                    <div class="hero-image-wrapper">
                        <div class="image-frame premium">
                            <div class="frame-header-modern">
                                <div class="frame-controls">
                                    <span class="control-dot dot-1"></span>
                                    <span class="control-dot dot-2"></span>
                                    <span class="control-dot dot-3"></span>
                                </div>
                                <div class="frame-label">Dashboard Preview</div>
                            </div>
                            <div class="frame-body">
                                <img src="{{ $section->image_url ?? 'https://images.unsplash.com/photo-1551434678-e076c223a692?w=900&h=700&fit=crop&q=80' }}" 
                                     alt="Dashboard" 
                                     class="dashboard-image"
                                     loading="lazy">
                                <div class="frame-overlay-gradient"></div>
                            </div>
                        </div>
                        <!-- Image Glow Effect -->
                        <div class="image-glow"></div>
                    </div>

                    <!-- Floating Stats Cards - Modern Design -->
                    @php $statItems = $section->getStatItems(); @endphp
                    @forelse($statItems as $index => $stat)
                    <div class="stat-card-modern card-position-{{ $index + 1 }}" 
                         data-aos="zoom-in" 
                         data-aos-delay="{{ 300 + ($index * 100) }}">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper {{ $stat['icon_class'] ?? '' }}">
                                <i class="bi {{ $stat['icon'] ?? 'bi-graph-up-arrow' }}"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">{{ $stat['value'] ?? '+0%' }}</div>
                                <div class="stat-label">{{ $stat['label'] ?? 'Stat' }}</div>
                            </div>
                            <div class="stat-indicator {{ $stat['trend_icon'] ?? 'bi-arrow-up' }}">
                                <i class="bi {{ $stat['trend_icon'] ?? 'bi-arrow-up' }}"></i>
                            </div>
                        </div>
                    </div>
                    @empty
                    <!-- Default Stats -->
                    <div class="stat-card-modern card-position-1" data-aos="zoom-in" data-aos-delay="300">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">+125%</div>
                                <div class="stat-label">Revenue Growth</div>
                            </div>
                            <div class="stat-indicator bi-arrow-up">
                                <i class="bi bi-arrow-up"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card-modern card-position-2" data-aos="zoom-in" data-aos-delay="400">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">10.2K</div>
                                <div class="stat-label">Active Users</div>
                            </div>
                            <div class="stat-indicator bi-arrow-up">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stat-card-modern card-position-3" data-aos="zoom-in" data-aos-delay="500">
                        <div class="stat-card-inner">
                            <div class="stat-icon-wrapper">
                                <i class="bi bi-trophy-fill"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">94%</div>
                                <div class="stat-label">Success Rate</div>
                            </div>
                            <div class="stat-indicator bi-star-fill">
                                <i class="bi bi-star-fill"></i>
                            </div>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="hero-scroll-indicator" data-aos="fade-up" data-aos-delay="800">
        <span class="scroll-text">Scroll to explore</span>
        <span class="scroll-arrow">
            <i class="bi bi-chevron-down"></i>
        </span>
    </div>
</section>
