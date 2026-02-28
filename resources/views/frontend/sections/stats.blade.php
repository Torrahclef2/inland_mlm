<!-- Stats Showcase -->
<section class="stats-showcase">
    <div class="container">
        @php $stats = $section->getStatItems(); @endphp
        
        <div class="stats-premium-grid">
            @forelse($stats as $index => $stat)
            <div class="stat-premium-card" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                <div class="stat-premium-icon">
                    <div class="icon-wrapper {{ $stat['icon_class'] ?? 'icon-primary' }}">
                        <i class="bi {{ $stat['icon'] ?? 'bi-graph-up-arrow' }}"></i>
                    </div>
                </div>
                <div class="stat-premium-content">
                    <div class="stat-premium-number">{{ $stat['value'] ?? '0' }}</div>
                    <div class="stat-premium-label">{{ $stat['label'] ?? 'Stat' }}</div>
                    @if(isset($stat['trend_text']))
                    <div class="stat-premium-trend">
                        <span class="trend-icon"><i class="bi bi-arrow-up-short"></i></span>
                        <span class="trend-text">{{ $stat['trend_text'] }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <!-- Default Stats -->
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
                    <div class="stat-premium-number">$2.5M+</div>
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
            @endforelse
        </div>
    </div>
</section>
