@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="row mb-4 fade-in-up">
        <div class="col-12">
            <h1 class="display-5 fw-bold text-gradient mb-2">
                <i class="bi bi-speedometer2"></i> Dashboard
            </h1>
            <p class="text-muted fs-5">Welcome back, <strong>{{ auth('web')->user()->name }}</strong>! Here's your MLM overview.</p>
        </div>
    </div>

    <!-- Main Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card stats-card card-gradient-primary hover-lift border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 fw-semibold text-uppercase small">Wallet Balance</p>
                            <h2 class="mb-0 text-white fw-bold" data-counter="{{ $stats['wallet_balance'] }}" data-duration="2000">
                                ${{ number_format($stats['wallet_balance'], 2) }}
                            </h2>
                        </div>
                        <div class="stats-icon bg-white bg-opacity-25">
                            <i class="bi bi-wallet2 text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stats-card card-gradient-success hover-lift border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 fw-semibold text-uppercase small">Commission Balance</p>
                            <h2 class="mb-0 text-white fw-bold" data-counter="{{ $stats['commission_balance'] }}" data-duration="2000">
                                ${{ number_format($stats['commission_balance'], 2) }}
                            </h2>
                        </div>
                        <div class="stats-icon bg-white bg-opacity-25">
                            <i class="bi bi-cash-coin text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stats-card card-gradient-info hover-lift border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 fw-semibold text-uppercase small">Total Earnings</p>
                            <h2 class="mb-0 text-white fw-bold" data-counter="{{ $stats['total_earnings'] }}" data-duration="2000">
                                ${{ number_format($stats['total_earnings'], 2) }}
                            </h2>
                        </div>
                        <div class="stats-icon bg-white bg-opacity-25">
                            <i class="bi bi-graph-up-arrow text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card stats-card card-gradient-warning hover-lift border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-white-50 mb-2 fw-semibold text-uppercase small">Direct Referrals</p>
                            <h2 class="mb-0 text-white fw-bold">{{ $stats['direct_referrals'] }}</h2>
                        </div>
                        <div class="stats-icon bg-white bg-opacity-25">
                            <i class="bi bi-people text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Binary Tree & Earnings -->
    <div class="row g-4 mb-4">
        <!-- Binary Tree Status -->
        <div class="col-lg-6">
            <div class="card hover-lift h-100">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-diagram-3 text-gradient"></i> Binary Tree Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-4 rounded-3 text-center" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(99, 102, 241, 0.05) 100%);">
                                <div class="mb-3">
                                    <i class="bi bi-arrow-left-circle display-4 text-primary"></i>
                                </div>
                                <h2 class="fw-bold text-primary mb-1">{{ $stats['left_count'] }}</h2>
                                <p class="text-muted mb-0 fw-semibold">Left Leg</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-4 rounded-3 text-center" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);">
                                <div class="mb-3">
                                    <i class="bi bi-arrow-right-circle display-4 text-success"></i>
                                </div>
                                <h2 class="fw-bold text-success mb-1">{{ $stats['right_count'] }}</h2>
                                <p class="text-muted mb-0 fw-semibold">Right Leg</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 p-3 rounded-3" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-dark">Total Team Size</span>
                            <span class="badge bg-primary fs-6 px-3 py-2">{{ $stats['team_size'] }} Members</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings by Type -->
        <div class="col-lg-6">
            <div class="card hover-lift h-100">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-graph-up text-gradient"></i> Earnings Breakdown
                    </h5>
                </div>
                <div class="card-body">
                    @forelse($earnings_by_type as $earning)
                        <div class="d-flex justify-content-between align-items-center p-3 mb-3 rounded-3" 
                             style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle p-2" style="background: var(--primary-gradient);">
                                    <i class="bi bi-{{ $earning->type === 'direct_referral' ? 'person-plus' : 'diagram-3' }} text-white fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ ucfirst(str_replace('_', ' ', $earning->type)) }}</h6>
                                    <small class="text-muted">Commission Type</small>
                                </div>
                            </div>
                            <h4 class="mb-0 text-success fw-bold">${{ number_format($earning->total, 2) }}</h4>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                            <p class="text-muted mt-3">No earnings yet. Start building your network!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="card hover-lift">
                <div class="card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-lightning text-gradient"></i> Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('user.genealogy') }}" class="btn btn-primary w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-diagram-3 fs-4"></i>
                                <span class="fw-semibold">View Genealogy</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('user.commissions') }}" class="btn btn-success w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-cash-coin fs-4"></i>
                                <span class="fw-semibold">My Commissions</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('user.withdrawals.create') }}" class="btn btn-warning w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-wallet2 fs-4"></i>
                                <span class="fw-semibold">Request Withdrawal</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-info w-100 py-3 d-flex align-items-center justify-content-center gap-2" onclick="copyReferralLink()">
                                <i class="bi bi-share fs-4"></i>
                                <span class="fw-semibold">Share Referral</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Commissions -->
    <div class="row">
        <div class="col-12">
            <div class="card hover-lift">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history text-gradient"></i> Recent Commissions
                    </h5>
                    <a href="{{ route('user.commissions') }}" class="btn btn-sm btn-outline-primary">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="border-0">Date</th>
                                    <th class="border-0">Type</th>
                                    <th class="border-0">Amount</th>
                                    <th class="border-0">Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_commissions as $commission)
                                <tr>
                                    <td>
                                        <i class="bi bi-calendar3 text-muted me-2"></i>
                                        {{ $commission->created_at->format('M d, Y') }}
                                    </td>
                                    <td>
                                        @if($commission->type === 'direct_referral')
                                            <span class="badge bg-primary">Direct Referral</span>
                                        @elseif($commission->type === 'pair_matching')
                                            <span class="badge bg-info">Pair Matching</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $commission->type)) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-success fw-bold fs-5">${{ number_format($commission->amount, 2) }}</span>
                                    </td>
                                    <td class="text-muted">{{ $commission->description ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-inbox display-4 text-muted opacity-25 d-block mb-3"></i>
                                        <p class="text-muted">No commission history available yet.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copyReferralLink() {
    const referralLink = '{{ url('/register?ref=' . auth('web')->user()->username) }}';
    navigator.clipboard.writeText(referralLink).then(() => {
        showNotification('Referral link copied to clipboard!', 'success');
    }).catch(err => {
        console.error('Failed to copy:', err);
        showNotification('Failed to copy referral link', 'danger');
    });
}
</script>
@endpush
