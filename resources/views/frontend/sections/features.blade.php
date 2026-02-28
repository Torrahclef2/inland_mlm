<!-- Features Section -->
<section class="features-premium">
    <div class="container">
        <!-- Section Header -->
        <div class="section-header-premium" data-aos="fade-up">
            @if($section->badge_text)
            <span class="eyebrow-text">{{ $section->badge_text }}</span>
            @endif
            <h2 class="section-title-premium">
                {!! $section->title !!}
            </h2>
            @if($section->description)
            <p class="section-description-premium">
                {{ $section->description }}
            </p>
            @endif
        </div>

        <!-- Bento Grid Features -->
        @php 
            $features = $section->getFeatureItems();
        @endphp
        <div class="row g-4">
            @forelse($features as $index => $feature)
            @php
                $delay = $index * 50;
            @endphp
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $delay }}">
                <div class="bento-item">
                    <div class="bento-bg {{ ($feature['gradient'] ?? false) ? 'bento-bg-gradient' : '' }}"></div>
                    <div class="bento-content">
                        @if(isset($feature['icon']))
                        <div class="bento-icon">
                            <i class="bi {{ $feature['icon'] }}"></i>
                        </div>
                        @endif
                        
                        <h3 class="bento-title">{{ $feature['title'] ?? 'Feature Title' }}</h3>
                        
                        @if(isset($feature['description']))
                        <p class="bento-description">{{ $feature['description'] }}</p>
                        @endif
                        
                        @if(isset($feature['stats']) && count($feature['stats']) > 0)
                        <div class="bento-stats">
                            @foreach($feature['stats'] as $stat)
                            <div class="mini-stat">
                                <span class="mini-stat-value">{{ $stat['value'] ?? '0' }}</span>
                                <span class="mini-stat-label">{{ $stat['label'] ?? 'Label' }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        @if(isset($feature['badges']) && count($feature['badges']) > 0)
                        <div class="security-badges">
                            @foreach($feature['badges'] as $badge)
                            <div class="security-badge">
                                <i class="bi {{ $badge['icon'] ?? 'bi-shield-check' }}"></i>
                                <span>{{ $badge['text'] ?? 'Badge' }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                        
                        @if(isset($feature['link']) && isset($feature['link_text']))
                        <a href="{{ $feature['link'] }}" class="bento-link">{{ $feature['link_text'] }} <i class="bi bi-arrow-right"></i></a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <!-- Default Features -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="bento-item">
                    <div class="bento-bg"></div>
                    <div class="bento-content">
                        <div class="bento-icon">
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
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="bento-item">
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
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                <div class="bento-item">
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
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="bento-item">
                    <div class="bento-bg bento-bg-gradient"></div>
                    <div class="bento-content">
                        <div class="bento-icon">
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
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="250">
                <div class="bento-item">
                    <div class="bento-bg"></div>
                    <div class="bento-content">
                        <div class="bento-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h3 class="bento-title">Expert Support</h3>
                        <p class="bento-description">24/7 dedicated support team, comprehensive training materials, and personalized 1-on-1 coaching.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="bento-item">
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
            @endforelse
        </div>
    </div>
</section>
