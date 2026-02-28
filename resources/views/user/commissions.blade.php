@extends('layouts.user')

@section('title', 'My Commissions')
@section('page-title', 'Commission Earnings')

@section('content')
@if($stats['locked_commissions'] > 0)
<!-- Locked Commission Alert -->
<div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
    <div class="d-flex align-items-center">
        <i class="bi bi-lock-fill me-3" style="font-size: 2.5rem; opacity: 0.8;"></i>
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ currency($stats['locked_commissions']) }} in Locked Commissions
            </h5>
            <p class="mb-0">
                You have <strong>{{ $stats['pending_commission_count'] }} pending commission(s)</strong> that will be unlocked when you activate your package.
                <a href="{{ route('user.packages.index') }}" class="alert-link fw-bold">
                    <i class="bi bi-unlock me-1"></i>Activate Package Now
                </a>
            </p>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="commission-stat-card total">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
            <div class="stat-body">
                <span class="stat-label">Total Earnings</span>
                <div class="stat-value">{{ currency($stats['total_earnings']) }}</div>
                <span class="stat-sublabel">All approved commissions</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="commission-stat-card referral">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
            </div>
            <div class="stat-body">
                <span class="stat-label">Direct Referral Bonus</span>
                <div class="stat-value">{{ currency($stats['earnings_by_type']['direct_referral'] ?? 0) }}</div>
                <span class="stat-sublabel">From direct referrals</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="commission-stat-card matching">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-chevron-double-up"></i>
                </div>
            </div>
            <div class="stat-body">
                <span class="stat-label">Pair Matching Bonus</span>
                <div class="stat-value">{{ currency($stats['earnings_by_type']['pair_matching'] ?? 0) }}</div>
                <span class="stat-sublabel">From binary pairs</span>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="commission-stat-card locked">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="bi bi-lock-fill"></i>
                </div>
                <div class="stat-trend">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
            <div class="stat-body">
                <span class="stat-label">Locked Commissions</span>
                <div class="stat-value">{{ currency($stats['locked_commissions']) }}</div>
                <span class="stat-sublabel">{{ $stats['pending_commission_count'] }} pending</span>
            </div>
        </div>
    </div>
</div>

<!-- Commission History -->
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-clock-history me-2"></i>Commission History
            </h5>
            <span class="badge bg-primary">{{ $commissions->total() }} Total</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table commission-table mb-0">
                <thead>
                    <tr>
                        <th>
                            <i class="bi bi-calendar-event me-1"></i>Date & Time
                        </th>
                        <th>
                            <i class="bi bi-tag me-1"></i>Type
                        </th>
                        <th>
                            <i class="bi bi-person me-1"></i>From User
                        </th>
                        <th>
                            <i class="bi bi-cash me-1"></i>Amount
                        </th>
                        <th>
                            <i class="bi bi-check-circle me-1"></i>Status
                        </th>
                        <th>
                            <i class="bi bi-info-circle me-1"></i>Description
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commissions as $commission)
                    <tr class="commission-row {{ $commission->status === 'pending' ? 'pending-row' : '' }}">
                        <td>
                            <div class="commission-date">
                                <span class="date-text">{{ $commission->created_at->format('M d, Y') }}</span>
                                <small class="time-text">{{ $commission->created_at->format('h:i A') }}</small>
                            </div>
                        </td>
                        <td>
                            @if($commission->type === 'direct_referral')
                                <span class="commission-badge referral-badge">
                                    <i class="bi bi-person-plus-fill me-1"></i>
                                    Direct Referral
                                </span>
                            @elseif($commission->type === 'pair_matching')
                                <span class="commission-badge matching-badge">
                                    <i class="bi bi-diagram-3-fill me-1"></i>
                                    Pair Matching
                                </span>
                            @else
                                <span class="commission-badge other-badge">
                                    <i class="bi bi-star-fill me-1"></i>
                                    {{ ucfirst(str_replace('_', ' ', $commission->type)) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($commission->fromUser)
                                <div class="user-info">
                                    <div class="user-avatar-sm">
                                        {{ strtoupper(substr($commission->fromUser->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="user-name">{{ $commission->fromUser->name }}</div>
                                        <small class="user-username">{{ '@' . $commission->fromUser->username }}</small>
                                    </div>
                                </div>
                            @else
                                <div class="user-info">
                                    <div class="user-avatar-sm system">
                                        <i class="bi bi-cpu"></i>
                                    </div>
                                    <div>
                                        <div class="user-name">System</div>
                                        <small class="user-username">Automated</small>
                                    </div>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="commission-amount {{ $commission->status === 'pending' ? 'pending-amount' : '' }}">
                                <span class="amount-value">{{ currency($commission->amount) }}</span>
                            </div>
                        </td>
                        <td>
                            @if($commission->status === 'pending')
                                <span class="status-badge status-pending">
                                    <i class="bi bi-lock-fill me-1"></i>Locked
                                </span>
                            @elseif($commission->status === 'approved')
                                <span class="status-badge status-approved">
                                    <i class="bi bi-check-circle-fill me-1"></i>Approved
                                </span>
                            @else
                                <span class="status-badge status-paid">
                                    <i class="bi bi-cash-stack me-1"></i>Paid
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="commission-description">
                                {{ $commission->description ?? 'Commission earned' }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>
                                <h5 class="mt-3 mb-2">No Commissions Yet</h5>
                                <p class="text-muted mb-3">Start referring users to earn commissions</p>
                                <a href="{{ route('user.genealogy') }}" class="btn btn-primary">
                                    <i class="bi bi-diagram-3 me-1"></i>View Genealogy Tree
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($commissions->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-center">
            {{ $commissions->links() }}
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
/* Commission Stat Cards */
.commission-stat-card {
    background: white;
    border-radius: 16px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 100%;
}

.commission-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #667EEA 0%, #764BA2 100%);
}

.commission-stat-card.total::before {
    background: linear-gradient(180deg, #10B981 0%, #059669 100%);
}

.commission-stat-card.referral::before {
    background: linear-gradient(180deg, #667EEA 0%, #764BA2 100%);
}

.commission-stat-card.matching::before {
    background: linear-gradient(180deg, #3B82F6 0%, #2563EB 100%);
}

.commission-stat-card.locked::before {
    background: linear-gradient(180deg, #F59E0B 0%, #D97706 100%);
}

.commission-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.stat-icon {
    width: 56px;
    height: 56px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
}

.commission-stat-card.total .stat-icon {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%);
    color: #10B981;
}

.commission-stat-card.referral .stat-icon {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
}

.commission-stat-card.matching .stat-icon {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
    color: #3B82F6;
}

.commission-stat-card.locked .stat-icon {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(217, 119, 6, 0.1) 100%);
    color: #F59E0B;
}

.stat-trend {
    color: #10B981;
    font-size: 1.25rem;
}

.stat-body {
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
    line-height: 1.2;
    margin-bottom: 0.25rem;
}

.stat-sublabel {
    color: #94A3B8;
    font-size: 0.75rem;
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

.card-footer {
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
    padding: 1rem 1.5rem;
    border-radius: 0 0 12px 12px !important;
}

/* Commission Table */
.commission-table {
    width: 100%;
}

.commission-table thead {
    background: #F8FAFC;
    border-bottom: 2px solid #E2E8F0;
}

.commission-table thead th {
    color: #475569;
    font-weight: 600;
    font-size: 0.875rem;
    padding: 1rem 1.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.commission-table tbody td {
    padding: 1.25rem 1.5rem;
    vertical-align: middle;
    border-bottom: 1px solid #F1F5F9;
}

.commission-row {
    transition: all 0.2s ease;
}

.commission-row:hover {
    background: #F8FAFC;
}

/* Date Column */
.commission-date {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.date-text {
    color: #0F172A;
    font-weight: 600;
    font-size: 0.9375rem;
}

.time-text {
    color: #94A3B8;
    font-size: 0.8125rem;
}

/* Commission Badges */
.commission-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    white-space: nowrap;
}

.referral-badge {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    color: #667EEA;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.matching-badge {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.1) 100%);
    color: #3B82F6;
    border: 1px solid rgba(59, 130, 246, 0.2);
}

.other-badge {
    background: linear-gradient(135deg, rgba(148, 163, 184, 0.1) 0%, rgba(100, 116, 139, 0.1) 100%);
    color: #64748B;
    border: 1px solid rgba(148, 163, 184, 0.2);
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar-sm {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
    flex-shrink: 0;
}

.user-avatar-sm.system {
    background: linear-gradient(135deg, #94A3B8 0%, #64748B 100%);
}

.user-name {
    color: #0F172A;
    font-weight: 600;
    font-size: 0.9375rem;
    line-height: 1.2;
}

.user-username {
    color: #94A3B8;
    font-size: 0.8125rem;
}

/* Commission Amount */
.commission-amount {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #10B981;
    font-weight: 700;
    font-size: 1.125rem;
}

.commission-amount.pending-amount {
    color: #F59E0B;
    opacity: 0.7;
}

.commission-amount i {
    font-size: 1.25rem;
}

/* Status Badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.375rem 0.75rem;
    border-radius: 6px;
    font-size: 0.8125rem;
    font-weight: 600;
}

.status-badge.status-pending {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
    color: #F59E0B;
    border: 1px solid rgba(245, 158, 11, 0.3);
}

.status-badge.status-approved {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
    color: #10B981;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.status-badge.status-paid {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
    color: #3B82F6;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

/* Pending Row Styling */
.commission-row.pending-row {
    background: rgba(245, 158, 11, 0.05);
    border-left: 3px solid #F59E0B;
}

/* Commission Description */
.commission-description {
    color: #64748B;
    font-size: 0.9375rem;
    line-height: 1.5;
}

/* Empty State */
.empty-state {
    padding: 2rem;
}

.empty-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: #667EEA;
}

.empty-state h5 {
    color: #0F172A;
    font-weight: 600;
}

.empty-state p {
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .commission-stat-card {
        margin-bottom: 1rem;
    }
    
    .stat-value {
        font-size: 1.5rem;
    }
    
    .commission-table {
        font-size: 0.875rem;
    }
    
    .commission-table thead th,
    .commission-table tbody td {
        padding: 0.75rem 1rem;
    }
    
    .user-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>
@endpush
@endsection
