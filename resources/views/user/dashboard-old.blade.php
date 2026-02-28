@extends('layouts.user')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<!-- Welcome Banner -->
<div class="welcome-banner mb-4">
    <div class="welcome-content">
        <div class="welcome-text">
            <h2>Welcome back, {{ auth('web')->user()->name }}! 👋</h2>
            <p>Here's what's happening with your network today</p>
        </div>
        <div class="welcome-action">
            <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#referralModal">
                <i class="bi bi-share me-2"></i>Share Referral Link
            </button>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card wallet">
            <div class="stat-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Wallet Balance</span>
                <h3 class="stat-value">${{ number_format($stats['wallet_balance'], 2) }}</h3>
                <div class="stat-footer">
                    <a href="{{ route('user.wallet.index') }}" class="stat-link">
                        <i class="bi bi-plus-circle me-1"></i>Add Funds
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card commission">
            <div class="stat-icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Commission Balance</span>
                <h3 class="stat-value">${{ number_format($stats['commission_balance'], 2) }}</h3>
                <div class="stat-footer">
                    <a href="{{ route('user.withdrawals.index') }}" class="stat-link">
                        <i class="bi bi-arrow-down-circle me-1"></i>Withdraw
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card earnings">
            <div class="stat-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Total Earnings</span>
                <h3 class="stat-value">${{ number_format($stats['total_earnings'], 2) }}</h3>
                <div class="stat-footer">
                    <a href="{{ route('user.commissions') }}" class="stat-link">
                        <i class="bi bi-eye me-1"></i>View Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="dashboard-stat-card referrals">
            <div class="stat-icon">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label">Direct Referrals</span>
                <h3 class="stat-value">{{ $stats['direct_referrals'] }}</h3>
                <div class="stat-footer">
                    <a href="{{ route('user.genealogy') }}" class="stat-link">
                        <i class="bi bi-diagram-3 me-1"></i>View Network
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Binary Tree & Earnings -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-diagram-3 me-2"></i>Binary Tree Status
                </h5>
            </div>
            <div class="card-body">
                <div class="binary-stats">
                    <div class="binary-leg left">
                        <div class="leg-icon">
                            <i class="bi bi-arrow-left-circle"></i>
                        </div>
                        <div class="leg-content">
                            <h2>{{ $stats['left_count'] }}</h2>
                            <span>Left Leg</span>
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
                            <span>Right Leg</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('user.genealogy') }}" class="btn btn-primary w-100">
                        <i class="bi bi-diagram-3 me-2"></i>View Full Genealogy Tree
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-bar-chart-line me-2"></i>Earnings Breakdown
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
                                    <small class="text-muted">Commission type</small>
                                </div>
                            </div>
                            <div class="earning-amount">
                                ${{ number_format($earning->total, 2) }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="earnings-total">
                        <span>Total Earnings:</span>
                        <strong>${{ number_format($earnings_by_type->sum('total'), 2) }}</strong>
                    </div>
                @else
                    <div class="empty-state-small">
                        <i class="bi bi-inbox"></i>
                        <p>No earnings yet</p>
                        <small>Start referring members to earn commissions</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning-charge me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="quick-actions-grid">
                    <a href="{{ route('user.packages.index') }}" class="action-card packages">
                        <div class="action-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h6>View Packages</h6>
                        <p>Browse available packages</p>
                    </a>
                    <a href="{{ route('user.wallet.index') }}" class="action-card deposit">
                        <div class="action-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h6>Deposit Funds</h6>
                        <p>Add money to wallet</p>
                    </a>
                    <a href="{{ route('user.withdrawals.index') }}" class="action-card withdraw">
                        <div class="action-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <h6>Withdraw Earnings</h6>
                        <p>Request payout</p>
                    </a>
                    <a href="{{ route('user.genealogy') }}" class="action-card genealogy">
                        <div class="action-icon">
                            <i class="bi bi-diagram-3"></i>
                        </div>
                        <h6>Genealogy Tree</h6>
                        <p>View your network</p>
                    </a>
                    <a href="{{ route('user.transactions.index') }}" class="action-card transactions">
                        <div class="action-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <h6>Transactions</h6>
                        <p>View transaction history</p>
                    </a>
                    <button class="action-card referral" data-bs-toggle="modal" data-bs-target="#referralModal">
                        <div class="action-icon">
                            <i class="bi bi-share"></i>
                        </div>
                        <h6>Referral Link</h6>
                        <p>Share & earn commissions</p>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Commissions -->
<div class="row">
    <div class="col-12">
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
                                <th><i class="bi bi-info-circle me-1"></i>Description</th>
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
                                    @if($commission->type == 'direct_referral')
                                        <span class="type-badge referral">
                                            <i class="bi bi-person-plus-fill me-1"></i>
                                            Direct Referral
                                        </span>
                                    @elseif($commission->type == 'pair_matching')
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
                                    <span class="description-text">{{ $commission->description }}</span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $commission->status == 'approved' ? 'status-success' : 'status-warning' }}">
                                        <i class="bi bi-{{ $commission->status == 'approved' ? 'check-circle' : 'clock' }}"></i>
                                        {{ ucfirst($commission->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="empty-state-small">
                                        <i class="bi bi-inbox"></i>
                                        <p>No commissions yet</p>
                                        <small>Start referring members to earn commissions</small>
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
</div>

<!-- Referral Modal -->
<div class="modal fade" id="referralModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-share me-2"></i>Your Referral Link
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="referral-info-box">
                    <div class="referral-username">
                        <i class="bi bi-person-badge me-2"></i>
                        <span>Your Username:</span>
                        <strong>{{ auth('web')->user()->username }}</strong>
                    </div>
                </div>
                
                <label class="form-label fw-semibold mt-3">
                    <i class="bi bi-link-45deg me-1"></i>Share this link to refer new members:
                </label>
                <div class="input-group">
                    <input type="text" class="form-control" id="referralLink" 
                           value="{{ url('/register?ref=' . auth('web')->user()->username) }}" readonly>
                    <button class="btn btn-primary" onclick="copyReferralLink()">
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
                
                <div class="social-share mt-4">
                    <p class="mb-2 fw-semibold">Share on social media:</p>
                    <div class="d-flex gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url('/register?ref=' . auth('web')->user()->username)) }}" 
                           target="_blank" class="btn btn-outline-primary btn-sm flex-fill">
                            <i class="bi bi-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url('/register?ref=' . auth('web')->user()->username)) }}&text=Join%20our%20MLM%20network" 
                           target="_blank" class="btn btn-outline-info btn-sm flex-fill">
                            <i class="bi bi-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode('Join our MLM network: ' . url('/register?ref=' . auth('web')->user()->username)) }}" 
                           target="_blank" class="btn btn-outline-success btn-sm flex-fill">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
}

.welcome-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.welcome-text h2 {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: white;
}

.welcome-text p {
    margin: 0;
    opacity: 0.9;
}

.welcome-action .btn-light {
    font-weight: 600;
    padding: 0.75rem 1.5rem;
}

/* Dashboard Stat Cards */
.dashboard-stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.dashboard-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
}

.dashboard-stat-card.wallet::before { background: linear-gradient(180deg, #10B981 0%, #059669 100%); }
.dashboard-stat-card.commission::before { background: linear-gradient(180deg, #667EEA 0%, #764BA2 100%); }
.dashboard-stat-card.earnings::before { background: linear-gradient(180deg, #F59E0B 0%, #D97706 100%); }
.dashboard-stat-card.referrals::before { background: linear-gradient(180deg, #3B82F6 0%, #2563EB 100%); }

.dashboard-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}

.dashboard-stat-card .stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1rem;
}

.dashboard-stat-card.wallet .stat-icon {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%);
    color: #10B981;
}

.dashboard-stat-card.commission .stat-icon {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
}

.dashboard-stat-card.earnings .stat-icon {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(217, 119, 6, 0.1) 100%);
    color: #F59E0B;
}

.dashboard-stat-card.referrals .stat-icon {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
    color: #3B82F6;
}

.stat-content {
    display: flex;
    flex-direction: column;
}

.stat-label {
    color: #64748B;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.stat-value {
    font-size: 2rem;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 0.75rem;
}

.stat-footer {
    padding-top: 0.75rem;
    border-top: 1px solid #F1F5F9;
}

.stat-link {
    color: #667EEA;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 600;
    transition: all 0.2s;
}

.stat-link:hover {
    color: #764BA2;
}

/* Binary Stats */
.binary-stats {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    padding: 1.5rem 0;
}

.binary-leg {
    flex: 1;
    text-align: center;
}

.binary-leg .leg-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1rem;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
}

.binary-leg.left .leg-icon {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
    color: #3B82F6;
}

.binary-leg.right .leg-icon {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%);
    color: #10B981;
}

.binary-leg h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 0.25rem;
}

.binary-leg span {
    color: #64748B;
    font-size: 0.875rem;
    font-weight: 600;
}

.binary-divider {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.divider-line {
    width: 2px;
    height: 60px;
    background: linear-gradient(180deg, #E2E8F0, #CBD5E1);
}

.total-network {
    text-align: center;
    padding: 1rem 0;
}

.network-circle {
    width: 64px;
    height: 64px;
    margin: 0 auto 0.5rem;
    border-radius: 50%;
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.network-text {
    display: flex;
    flex-direction: column;
}

.network-text strong {
    font-size: 1.5rem;
    color: #0F172A;
}

.network-text small {
    color: #64748B;
    font-size: 0.75rem;
}

/* Earnings List */
.earnings-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.earning-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #F8FAFC;
    border-radius: 12px;
    border-left: 3px solid #667EEA;
}

.earning-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.earning-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}

.earning-details h6 {
    margin: 0 0 0.25rem 0;
    color: #0F172A;
    font-weight: 600;
    font-size: 0.9375rem;
}

.earning-details small {
    font-size: 0.75rem;
}

.earning-amount {
    font-size: 1.25rem;
    font-weight: 700;
    color: #10B981;
}

.earnings-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.25rem;
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
    border-radius: 12px;
    margin-top: 1rem;
    font-size: 1.125rem;
}

.earnings-total strong {
    color: #0F172A;
    font-size: 1.5rem;
}

/* Quick Actions Grid */
.quick-actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 1rem;
}

.action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 1.5rem 1rem;
    background: white;
    border: 2px solid #E2E8F0;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
}

.action-card:hover {
    transform: translateY(-4px);
    border-color: #667EEA;
    box-shadow: 0 8px 16px rgba(102, 126, 234, 0.15);
}

.action-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-bottom: 1rem;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
}

.action-card h6 {
    margin: 0 0 0.5rem 0;
    color: #0F172A;
    font-weight: 600;
    font-size: 0.9375rem;
}

.action-card p {
    margin: 0;
    color: #64748B;
    font-size: 0.8125rem;
    text-align: center;
}

/* Dashboard Table */
.dashboard-table {
    width: 100%;
}

.dashboard-table thead {
    background: #F8FAFC;
    border-bottom: 2px solid #E2E8F0;
}

.dashboard-table thead th {
    color: #475569;
    font-weight: 600;
    font-size: 0.875rem;
    padding: 1rem 1.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.dashboard-table tbody td {
    padding: 1.25rem 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid #F1F5F9;
}

.dashboard-table tbody tr:hover {
    background: #F8FAFC;
}

.commission-date {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.commission-date span {
    color: #0F172A;
    font-weight: 600;
    font-size: 0.9375rem;
}

.commission-date small {
    color: #94A3B8;
    font-size: 0.8125rem;
}

.type-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    white-space: nowrap;
}

.type-badge.referral {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.type-badge.matching {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
    color: #3B82F6;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.type-badge.other {
    background: linear-gradient(135deg, rgba(148, 163, 184, 0.1) 0%, rgba(100, 116, 139, 0.1) 100%);
    color: #64748B;
    border: 1px solid rgba(148, 163, 184, 0.2);
}

.amount-text {
    color: #10B981;
    font-weight: 700;
    font-size: 1.125rem;
}

.description-text {
    color: #64748B;
    font-size: 0.9375rem;
}

/* Card Styling */
.card {
    border: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
}

.card-header {
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
    border-bottom: 2px solid #E2E8F0;
    padding: 1.25rem 1.5rem;
    border-radius: 12px 12px 0 0 !important;
}

.card-header h5 {
    color: #0F172A;
    font-weight: 600;
}

/* Empty State */
.empty-state-small {
    text-align: center;
    padding: 2rem;
}

.empty-state-small i {
    font-size: 3rem;
    color: #CBD5E1;
    display: block;
    margin-bottom: 1rem;
}

.empty-state-small p {
    color: #0F172A;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state-small small {
    color: #64748B;
}

/* Referral Modal */
.referral-info-box {
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
    padding: 1.25rem;
    border-radius: 12px;
    border-left: 4px solid #667EEA;
}

.referral-username {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9375rem;
    color: #475569;
}

.referral-username strong {
    color: #0F172A;
    font-size: 1.125rem;
}

.social-share {
    padding: 1.25rem;
    background: #F8FAFC;
    border-radius: 12px;
}

/* Responsive */
@media (max-width: 768px) {
    .welcome-content {
        text-align: center;
    }
    
    .welcome-text h2 {
        font-size: 1.5rem;
    }
    
    .stat-value {
        font-size: 1.5rem;
    }
    
    .binary-stats {
        flex-direction: column;
    }
    
    .binary-divider {
        transform: rotate(90deg);
        margin: 1rem 0;
    }
    
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endpush

@push('scripts')
<script>
function copyReferralLink() {
    const input = document.getElementById('referralLink');
    input.select();
    input.setSelectionRange(0, 99999);
    
    navigator.clipboard.writeText(input.value).then(() => {
        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="bi bi-check-circle"></i> Copied!';
        button.classList.add('btn-success');
        button.classList.remove('btn-primary');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('btn-success');
            button.classList.add('btn-primary');
        }, 2000);
    }).catch(() => {
        alert('Failed to copy. Please copy manually.');
    });
}
</script>
@endpush
@endsection
