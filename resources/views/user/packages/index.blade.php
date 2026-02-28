@extends('layouts.user')

@section('title', 'Packages')
@section('page-title', 'Choose Your Package')

@section('content')
<!-- Current Package Info -->
@if($activeSubscription)
<div class="alert alert-info d-flex align-items-center mb-4">
    <i class="bi bi-info-circle me-2" style="font-size: 1.5rem;"></i>
    <div>
        <strong>Current Active Package:</strong> {{ $activeSubscription->package->name }} - 
        Subscribed on {{ $activeSubscription->activated_at->format('M d, Y') }} for ${{ number_format($activeSubscription->amount_paid, 2) }}
        @if($activeSubscription->is_first_purchase)
            <span class="badge bg-success ms-2">First Purchase</span>
        @endif
    </div>
</div>
@else
<div class="alert alert-warning d-flex align-items-center mb-4">
    <i class="bi bi-exclamation-triangle me-2" style="font-size: 1.5rem;"></i>
    <div>
        <strong>No Active Package</strong> - Select a package below to start earning commissions
    </div>
</div>
@endif

<!-- Wallet Balance -->
<div class="card mb-4" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1" style="opacity: 0.9;">Wallet Balance</h6>
                <h2 class="mb-0">${{ number_format($user->wallet_balance, 2) }}</h2>
            </div>
            <div>
                <a href="{{ route('user.wallet.index') }}" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i> Add Funds
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Packages Grid -->
<div class="row g-4">
    @foreach($packages as $package)
    <div class="col-md-6 col-lg-4">
        <div class="package-card {{ $user->package_id == $package->id ? 'active-package' : '' }}">
            <div class="package-header">
                <h4>{{ $package->name }}</h4>
                <div class="package-price">
                    <span class="currency">{{ currencySymbol() }}</span>
                    <span class="amount">{{ number_format($package->price, 0) }}</span>
                </div>
            </div>
            
            <div class="package-body">
                <p class="package-description">{{ $package->description }}</p>
                
                <ul class="package-features">
                    <li><i class="bi bi-check-circle-fill"></i> Business Volume: {{ number_format($package->business_volume, 0) }} BV</li>
                    <li><i class="bi bi-check-circle-fill"></i> Direct Referral Bonus: {{ currency($package->direct_referral_bonus) }}</li>
                    <li><i class="bi bi-check-circle-fill"></i> Pair Commission: {{ currency($package->pair_commission) }}</li>
                    @if($package->capping_limit)
                    <li><i class="bi bi-check-circle-fill"></i> Daily Cap: {{ currency($package->capping_limit) }}</li>
                    @else
                    <li><i class="bi bi-infinity"></i> Unlimited Daily Earnings</li>
                    @endif
                    <li><i class="bi bi-check-circle-fill"></i> Binary Network Access</li>
                    <li><i class="bi bi-check-circle-fill"></i> Commission Withdrawals</li>
                </ul>
            </div>
            
            <div class="package-footer">
                @if($activeSubscription && $activeSubscription->package_id == $package->id)
                    <button class="btn btn-success w-100" disabled>
                        <i class="bi bi-check-circle"></i> Current Active Package
                    </button>
                @else
                    <form action="{{ route('user.packages.subscribe', $package) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100"
                            @if($user->wallet_balance < $package->price) disabled @endif>
                            @if($user->wallet_balance < $package->price)
                                <i class="bi bi-lock"></i> Insufficient Balance
                            @elseif($activeSubscription)
                                <i class="bi bi-arrow-up-circle"></i> Upgrade to This Package
                            @else
                                <i class="bi bi-cart-check"></i> Subscribe Now
                            @endif
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

@push('styles')
<style>
.package-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.package-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    border-color: var(--primary-color);
}

.active-package {
    border-color: var(--success-color);
    background: linear-gradient(white, white) padding-box,
                linear-gradient(135deg, var(--success-color), #059669) border-box;
}

.package-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
    color: white;
    padding: 2rem;
    text-align: center;
}

.package-header h4 {
    margin: 0 0 1rem;
    font-size: 1.5rem;
    font-weight: 700;
}

.package-price {
    font-weight: 800;
}

.package-price .currency {
    font-size: 1.5rem;
}

.package-price .amount {
    font-size: 3rem;
    line-height: 1;
}

.package-body {
    padding: 2rem;
    flex: 1;
}

.package-description {
    color: #64748B;
    margin-bottom: 1.5rem;
    font-size: 0.9375rem;
}

.package-features {
    list-style: none;
    padding: 0;
    margin: 0;
}

.package-features li {
    padding: 0.75rem 0;
    color: #0F172A;
    font-size: 0.9375rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.package-features li i {
    color: var(--success-color);
    font-size: 1.125rem;
    flex-shrink: 0;
}

.package-footer {
    padding: 1.5rem 2rem;
    border-top: 2px solid #F1F5F9;
}
</style>
@endpush
@endsection
