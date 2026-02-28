<!-- CTA Section -->
<section class="cta-premium">
    <div class="container position-relative" style="z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="cta-premium-content" data-aos="zoom-in">
                    <!-- Badge -->
                    @if($section->badge_text)
                    <div class="cta-premium-badge">
                        <span class="badge-sparkle">✨</span>
                        <span>{{ $section->badge_text }}</span>
                    </div>
                    @endif

                    <!-- Heading -->
                    <h2 class="cta-premium-title">
                        {!! $section->title !!}
                    </h2>

                    <!-- Description -->
                    @if($section->description)
                    <p class="cta-premium-description">
                        {{ $section->description }}
                    </p>
                    @endif

                    <!-- Main CTA -->
                    <div class="cta-premium-action">
                        @if($section->button_primary_text && $section->button_primary_link)
                        <a href="{{ $section->button_primary_link }}" class="btn-cta-premium">
                            <span class="btn-cta-content">
                                <span>{{ $section->button_primary_text }}</span>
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
                    @php $trustFeatures = $section->metadata['trust_features'] ?? []; @endphp
                    @if(count($trustFeatures) > 0)
                    <div class="cta-trust-features">
                        @foreach($trustFeatures as $feature)
                        <div class="trust-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ $feature }}</span>
                        </div>
                        @endforeach
                    </div>
                    @else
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
                    @endif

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
