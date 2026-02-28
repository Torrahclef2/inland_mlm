@extends('layouts.user')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<!-- Welcome Section -->
<div class="welcome-banner mb-4">
    <div class="welcome-content">
        <div class="welcome-text">
            <h2>Welcome back, {{ auth('web')->user()->name }}! 👋</h2>
            <p>Here's what's happening with your network today</p>
        </div>
        <div class="welcome-stats">
            <div class="mini-stat">
                <i class="bi bi-cash-coin"></i>
                <div>
                    <span class="mini-stat-value">{{ currency($stats['current_month_earnings']) }}</span>
                    <span class="mini-stat-label">This Month</span>
                </div>
            </div>
        </div>
    </div>
</div>

@if($stats['locked_commissions'] > 0 && !auth('web')->user()->package_id)
<!-- Locked Commission Alert -->
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <div class="d-flex align-items-center">
        <i class="bi bi-lock-fill me-3" style="font-size: 2rem;"></i>
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-1">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>You have {{ currency($stats['locked_commissions']) }} in Locked Commissions!
            </h5>
            <p class="mb-2">You have {{ $stats['pending_commission_count'] }} pending commission(s) waiting to be unlocked.</p>
            <p class="mb-0"><strong>Activate a package now to unlock and receive all your earnings instantly!</strong></p>
        </div>
        <a href="{{ route('user.packages.index') }}" class="btn btn-warning btn-lg ms-3">
            <i class="bi bi-unlock me-2"></i>Unlock Now
        </a>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Stats Grid -->
<div class="row g-4 mb-4">
    <!-- Wallet Balance -->
    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card wallet">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Wallet Balance</span>
                <h3 class="stat-value">{{ currency($stats['wallet_balance']) }}</h3>
                <div class="stat-footer">
                    <a href="{{ route('user.wallet.index') }}" class="stat-link">
                        <i class="bi bi-plus-circle me-1"></i>Add Funds
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Commission Balance -->
    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card commission">
            <div class="stat-icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Commission Balance</span>
                <h3 class="stat-value">{{ currency($stats['commission_balance']) }}</h3>
                <div class="stat-change {{ $stats['earnings_change'] >= 0 ? 'positive' : 'negative' }}">
                    <i class="bi bi-arrow-{{ $stats['earnings_change'] >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($stats['earnings_change']) }}% this month</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Direct Referrals -->
    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card referrals">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Direct Referrals</span>
                <h3 class="stat-value">{{ $stats['direct_referrals'] }}</h3>
                @if($stats['weekly_referrals'] > 0)
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i>
                        <span>{{ $stats['weekly_referrals'] }} new this week</span>
                    </div>
                @else
                    <div class="stat-change neutral">
                        <span>No new this week</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Team Size -->
    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card team">
            <div class="stat-icon">
                <i class="bi bi-diagram-3"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Total Network</span>
                <h3 class="stat-value">{{ $stats['team_size'] }}</h3>
                @if($stats['monthly_new_members'] > 0)
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i>
                        <span>{{ $stats['monthly_new_members'] }} new this month</span>
                    </div>
                @else
                    <div class="stat-change neutral">
                        <span>No growth this month</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Volume Summary Row -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card volume-summary-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        <div class="volume-item">
                            <i class="bi bi-person-badge-fill volume-icon pv-icon"></i>
                            <h4>{{ number_format(auth('web')->user()->personal_volume, 0) }}</h4>
                            <span>Personal Volume (PV)</span>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="volume-item">
                            <i class="bi bi-arrow-left-circle-fill volume-icon left-icon"></i>
                            <h4>{{ number_format(auth('web')->user()->left_business, 0) }}</h4>
                            <span>Left Leg BV</span>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="volume-item">
                            <i class="bi bi-arrow-right-circle-fill volume-icon right-icon"></i>
                            <h4>{{ number_format(auth('web')->user()->right_business, 0) }}</h4>
                            <span>Right Leg BV</span>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="volume-item">
                            <i class="bi bi-graph-up-arrow volume-icon total-icon"></i>
                            <h4>{{ number_format(auth('web')->user()->personal_volume + auth('web')->user()->left_business + auth('web')->user()->right_business, 0) }}</h4>
                            <span>Total Group Volume</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Two Column Layout -->
<div class="row g-4 mb-4">
    <!-- Recent Commissions -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clock-history me-2"></i>Recent Commissions
                </h5>
                <a href="{{ route('user.commissions') }}" class="btn btn-sm btn-primary">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table dashboard-table mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-calendar-event me-1"></i>Date</th>
                                <th><i class="bi bi-tag me-1"></i>Type</th>
                                <th><i class="bi bi-cash me-1"></i>Amount</th>
                                <th><i class="bi bi-check-circle me-1"></i>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_commissions as $commission)
                            <tr>
                                <td>
                                    <div class="commission-date">
                                        <span>{{ $commission->created_at->format('M d, Y') }}</span>
                                        <small>{{ $commission->created_at->format('h:i A') }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($commission->type === 'direct_referral')
                                        <span class="type-badge referral">
                                            <i class="bi bi-person-plus-fill me-1"></i>
                                            Direct Referral
                                        </span>
                                    @elseif($commission->type === 'pair_matching')
                                        <span class="type-badge matching">
                                            <i class="bi bi-diagram-3-fill me-1"></i>
                                            Pair Matching
                                        </span>
                                    @else
                                        <span class="type-badge other">
                                            {{ ucfirst(str_replace('_', ' ', $commission->type)) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <span class="amount-text">
                                        <i class="bi bi-currency-dollar"></i>{{ number_format($commission->amount, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-success">
                                        <i class="bi bi-check-circle"></i> Completed
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="empty-state-small">
                                        <i class="bi bi-inbox"></i>
                                        <p>No commissions yet</p>
                                        <small>Start referring members to earn</small>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Earnings Breakdown -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart me-2"></i>Earnings Breakdown
                </h5>
            </div>
            <div class="card-body">
                @if($earnings_by_type->count() > 0)
                    <div class="earnings-list">
                        @foreach($earnings_by_type as $earning)
                        <div class="earning-item">
                            <div class="earning-info">
                                <div class="earning-icon">
                                    @if($earning->type == 'direct_referral')
                                        <i class="bi bi-person-plus-fill"></i>
                                    @elseif($earning->type == 'pair_matching')
                                        <i class="bi bi-diagram-3-fill"></i>
                                    @else
                                        <i class="bi bi-star-fill"></i>
                                    @endif
                                </div>
                                <div class="earning-details">
                                    <h6>{{ ucfirst(str_replace('_', ' ', $earning->type)) }}</h6>
                                    <div class="earning-progress">
                                        <div class="progress" style="height: 4px;">
                                            <div class="progress-bar" style="width: {{ $stats['total_earnings'] > 0 ? ($earning->total / $stats['total_earnings']) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="earning-amount">
                                {{ currency($earning->total) }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="earnings-total">
                        <span>Total Earnings:</span>
                        <strong>{{ currency($stats['total_earnings']) }}</strong>
                    </div>
                @else
                    <div class="empty-state-small">
                        <i class="bi bi-graph-up"></i>
                        <p>No earnings yet</p>
                        <small>Refer members to start earning</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Binary Tree Status -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-diagram-3 me-2"></i>Binary Tree Status & Business Volume
                </h5>
                <a href="{{ route('user.genealogy') }}" class="btn btn-sm btn-primary">
                    View Full Tree <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="binary-stats">
                    <div class="binary-leg left">
                        <div class="leg-icon">
                            <i class="bi bi-arrow-left-circle"></i>
                        </div>
                        <div class="leg-content">
                            <h2>{{ $stats['left_count'] }}</h2>
                            <span>Left Leg Members</span>
                            <div class="bv-display">
                                <i class="bi bi-graph-up"></i>
                                <strong>{{ number_format(auth('web')->user()->left_business, 2) }} BV</strong>
                            </div>
                        </div>
                    </div>
                    <div class="binary-divider">
                        <div class="divider-line"></div>
                        <div class="total-network">
                            <div class="network-circle">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="network-text">
                                <strong>{{ $stats['team_size'] }}</strong>
                                <small>Total Network</small>
                            </div>
                        </div>
                    </div>
                    <div class="binary-leg right">
                        <div class="leg-icon">
                            <i class="bi bi-arrow-right-circle"></i>
                        </div>
                        <div class="leg-content">
                            <h2>{{ $stats['right_count'] }}</h2>
                            <span>Right Leg Members</span>
                            <div class="bv-display">
                                <i class="bi bi-graph-up"></i>
                                <strong>{{ number_format(auth('web')->user()->right_business, 2) }} BV</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Referral Link Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card referral-card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-3 mb-lg-0">
                            <div class="referral-icon">
                                <i class="bi bi-link-45deg"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-1">Your Referral Link</h5>
                                <p class="text-muted mb-2">Share this link to earn commissions when people join through you</p>
                                <div class="input-group referral-input-group">
                                    <input type="text" class="form-control referral-input" id="referralLinkInput" value="{{ url('/register?ref=' . auth('web')->user()->username) }}" readonly>
                                    <button class="btn btn-primary" type="button" onclick="copyReferralLinkFromInput()">
                                        <i class="bi bi-clipboard" id="copyIcon"></i>
                                        <span id="copyText">Copy</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="referral-stats">
                            <div class="referral-stat-item">
                                <i class="bi bi-people-fill"></i>
                                <div>
                                    <strong>{{ $stats['direct_referrals'] }}</strong>
                                    <span>Direct Referrals</span>
                                </div>
                            </div>
                            <div class="referral-stat-item">
                                <i class="bi bi-cash-coin"></i>
                                <div>
                                    <strong>{{ currency($stats['total_earnings']) }}</strong>
                                    <span>Total Earned</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3">
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('user.packages.index') }}" class="action-btn packages">
            <i class="bi bi-box-seam"></i>
            <span>View Packages</span>
        </a>
    </div>
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('user.genealogy') }}" class="action-btn genealogy">
            <i class="bi bi-diagram-3"></i>
            <span>Genealogy Tree</span>
        </a>
    </div>
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('user.withdrawals.index') }}" class="action-btn withdraw">
            <i class="bi bi-cash-stack"></i>
            <span>Request Withdrawal</span>
        </a>
    </div>
    <div class="col-lg-3 col-md-6">
        <a href="{{ route('user.commissions') }}" class="action-btn commissions">
            <i class="bi bi-wallet2"></i>
            <span>View Commissions</span>
        </a>
    </div>
</div>


@push('scripts')
<script>
function copyReferralLinkFromInput() {
    const input = document.getElementById('referralLinkInput');
    const copyIcon = document.getElementById('copyIcon');
    const copyText = document.getElementById('copyText');
    
    input.select();
    input.setSelectionRange(0, 99999); // For mobile devices
    
    navigator.clipboard.writeText(input.value).then(() => {
        copyIcon.className = 'bi bi-check-circle-fill';
        copyText.textContent = 'Copied!';
        
        setTimeout(() => {
            copyIcon.className = 'bi bi-clipboard';
            copyText.textContent = 'Copy';
        }, 2000);
    }).catch(() => {
        // Fallback for older browsers
        document.execCommand('copy');
        copyIcon.className = 'bi bi-check-circle-fill';
        copyText.textContent = 'Copied!';
        
        setTimeout(() => {
            copyIcon.className = 'bi bi-clipboard';
            copyText.textContent = 'Copy';
        }, 2000);
    });
}

function copyReferralLink() {
    const referralLink = '{{ url('/register?ref=' . auth('web')->user()->username) }}';
    navigator.clipboard.writeText(referralLink).then(() => {
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="bi bi-check-circle"></i><span>Copied!</span>';
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
        }, 2000);
    }).catch(() => {
        alert('Failed to copy. Please copy manually.');
    });
}
</script>
@endpush
@endsection
