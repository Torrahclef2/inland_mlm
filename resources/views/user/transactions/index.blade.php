@extends('layouts.user')

@section('title', 'Transactions')
@section('page-title', 'Transaction History')

@section('content')
<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="transaction-stat-card deposits">
            <div class="stat-content">
                <div class="stat-header">
                    <span class="stat-icon">
                        <i class="bi bi-arrow-down-circle"></i>
                    </span>
                    <span class="stat-label">Total Deposits</span>
                </div>
                <div class="stat-value">{{ currency($stats['total_deposits']) }}</div>
                <div class="stat-trend positive">
                    <i class="bi bi-arrow-up"></i> Incoming funds
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="transaction-stat-card withdrawals">
            <div class="stat-content">
                <div class="stat-header">
                    <span class="stat-icon">
                        <i class="bi bi-arrow-up-circle"></i>
                    </span>
                    <span class="stat-label">Total Withdrawals</span>
                </div>
                <div class="stat-value">{{ currency($stats['total_withdrawals']) }}</div>
                <div class="stat-trend negative">
                    <i class="bi bi-arrow-down"></i> Outgoing funds
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="transaction-stat-card commissions">
            <div class="stat-content">
                <div class="stat-header">
                    <span class="stat-icon">
                        <i class="bi bi-graph-up"></i>
                    </span>
                    <span class="stat-label">Total Commissions</span>
                </div>
                <div class="stat-value">{{ currency($stats['total_commissions']) }}</div>
                <div class="stat-trend positive">
                    <i class="bi bi-arrow-up"></i> Earnings
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="transaction-stat-card packages">
            <div class="stat-content">
                <div class="stat-header">
                    <span class="stat-icon">
                        <i class="bi bi-box"></i>
                    </span>
                    <span class="stat-label">Package Purchases</span>
                </div>
                <div class="stat-value">{{ currency($stats['total_packages']) }}</div>
                <div class="stat-trend neutral">
                    <i class="bi bi-dash"></i> Investments
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card filter-card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Transactions</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('user.transactions.index') }}" id="filterForm">
            <div class="row g-3">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-tag me-1"></i> Transaction Type
                    </label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>
                            <i class="bi bi-arrow-down-circle"></i> Deposit
                        </option>
                        <option value="withdrawal" {{ request('type') == 'withdrawal' ? 'selected' : '' }}>
                            Withdrawal
                        </option>
                        <option value="commission" {{ request('type') == 'commission' ? 'selected' : '' }}>
                            Commission
                        </option>
                        <option value="package_purchase" {{ request('type') == 'package_purchase' ? 'selected' : '' }}>
                            Package Purchase
                        </option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Status
                    </label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-event me-1"></i> From Date
                    </label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-check me-1"></i> To Date
                    </label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-lg-3 col-md-8 col-sm-12 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search"></i> Apply Filters
                    </button>
                    <a href="{{ route('user.transactions.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card transactions-card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Transaction Records</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-primary-subtle text-primary px-3 py-2">
                    <i class="bi bi-file-text me-1"></i>{{ $transactions->total() }} Records
                </span>
                <button class="btn btn-sm btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="transaction-table">
                <thead>
                    <tr>
                        <th width="140">Reference</th>
                        <th width="150">Date & Time</th>
                        <th width="180">Type</th>
                        <th>Description</th>
                        <th width="140" class="text-end">Amount</th>
                        <th width="130" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr class="transaction-row">
                        <td>
                            <code class="reference-code">{{ $transaction->reference }}</code>
                        </td>
                        <td>
                            <div class="transaction-date">
                                <div class="date-primary">{{ $transaction->created_at->format('M d, Y') }}</div>
                                <small class="date-secondary">{{ $transaction->created_at->format('h:i A') }}</small>
                            </div>
                        </td>
                        <td>
                            @php
                                $typeData = [
                                    'deposit' => ['color' => 'success', 'icon' => 'arrow-down-circle-fill', 'bg' => '#10B981'],
                                    'withdrawal' => ['color' => 'danger', 'icon' => 'arrow-up-circle-fill', 'bg' => '#EF4444'],
                                    'commission' => ['color' => 'primary', 'icon' => 'graph-up-arrow', 'bg' => '#667EEA'],
                                    'package_purchase' => ['color' => 'warning', 'icon' => 'box-seam-fill', 'bg' => '#F59E0B']
                                ];
                                $data = $typeData[$transaction->type] ?? ['color' => 'secondary', 'icon' => 'circle-fill', 'bg' => '#64748B'];
                            @endphp
                            <span class="transaction-type type-{{ $data['color'] }}">
                                <i class="bi bi-{{ $data['icon'] }}" style="color: {{ $data['bg'] }}"></i>
                                {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                            </span>
                        </td>
                        <td>
                            <div class="transaction-description">{{ $transaction->description }}</div>
                        </td>
                        <td class="text-end">
                            <div class="transaction-amount amount-{{ in_array($transaction->type, ['deposit', 'commission']) ? 'credit' : 'debit' }}">
                                <span class="amount-sign">{{ in_array($transaction->type, ['deposit', 'commission']) ? '+' : '-' }}</span>
                                <span class="amount-value">{{ currency($transaction->amount) }}</span>
                            </div>
                        </td>
                        <td class="text-center">
                            @php
                                $statusData = [
                                    'completed' => ['color' => 'success', 'icon' => 'check-circle-fill', 'text' => 'Completed'],
                                    'pending' => ['color' => 'warning', 'icon' => 'clock-fill', 'text' => 'Pending'],
                                    'failed' => ['color' => 'danger', 'icon' => 'x-circle-fill', 'text' => 'Failed'],
                                    'cancelled' => ['color' => 'secondary', 'icon' => 'dash-circle-fill', 'text' => 'Cancelled']
                                ];
                                $status = $statusData[$transaction->status] ?? ['color' => 'secondary', 'icon' => 'circle', 'text' => ucfirst($transaction->status)];
                            @endphp
                            <span class="transaction-status status-{{ $status['color'] }}">
                                <i class="bi bi-{{ $status['icon'] }}"></i>
                                {{ $status['text'] }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h5>No Transactions Found</h5>
                                <p>You haven't made any transactions yet or no results match your filters.</p>
                                <a href="{{ route('user.wallet.index') }}" class="btn btn-primary mt-3">
                                    <i class="bi bi-plus-circle"></i> Make a Deposit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="pagination-info">
                Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} transactions
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
/* Transaction Statistics Cards */
.transaction-stat-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border: 1px solid #F1F5F9;
    transition: all 0.3s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.transaction-stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    transition: width 0.3s ease;
}

.transaction-stat-card.deposits::before { background: #10B981; }
.transaction-stat-card.withdrawals::before { background: #EF4444; }
.transaction-stat-card.commissions::before { background: #667EEA; }
.transaction-stat-card.packages::before { background: #F59E0B; }

.transaction-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
}

.transaction-stat-card:hover::before {
    width: 8px;
}

.stat-content {
    position: relative;
    z-index: 1;
}

.stat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.75rem;
}

.stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.deposits .stat-icon {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
}

.withdrawals .stat-icon {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: white;
}

.commissions .stat-icon {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: white;
}

.packages .stat-icon {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
}

.stat-label {
    font-size: 0.875rem;
    color: #64748B;
    font-weight: 500;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #0F172A;
    margin: 0.5rem 0;
    line-height: 1;
}

.stat-trend {
    font-size: 0.8125rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.stat-trend.positive { color: #10B981; }
.stat-trend.negative { color: #EF4444; }
.stat-trend.neutral { color: #64748B; }

/* Filter Card */
.filter-card {
    border: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.filter-card .card-header {
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
    border-bottom: 2px solid #E2E8F0;
    padding: 1rem 1.5rem;
}

.filter-card .card-header h5 {
    color: #0F172A;
    font-weight: 600;
}

.filter-card .form-label {
    color: #475569;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.filter-card .form-select,
.filter-card .form-control {
    border: 2px solid #E2E8F0;
    border-radius: 8px;
    padding: 0.625rem 0.875rem;
    font-size: 0.9375rem;
    transition: all 0.2s;
}

.filter-card .form-select:focus,
.filter-card .form-control:focus {
    border-color: #667EEA;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

/* Transactions Table */
.transactions-card {
    border: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.transactions-card .card-header {
    background: white;
    border-bottom: 2px solid #F1F5F9;
    padding: 1.25rem 1.5rem;
}

.transactions-card .card-header h5 {
    color: #0F172A;
    font-weight: 600;
    font-size: 1.125rem;
}

.transaction-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.transaction-table thead {
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
}

.transaction-table thead th {
    padding: 1rem 1.25rem;
    font-size: 0.8125rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    border-bottom: 2px solid #E2E8F0;
    white-space: nowrap;
}

.transaction-table tbody tr.transaction-row {
    border-bottom: 1px solid #F1F5F9;
    transition: all 0.2s ease;
}

.transaction-table tbody tr.transaction-row:hover {
    background: #F8FAFC;
    box-shadow: inset 4px 0 0 #667EEA;
}

.transaction-table tbody td {
    padding: 1.125rem 1.25rem;
    vertical-align: middle;
}

.reference-code {
    background: #F1F5F9;
    color: #475569;
    padding: 0.375rem 0.625rem;
    border-radius: 6px;
    font-size: 0.8125rem;
    font-family: 'Courier New', monospace;
    font-weight: 600;
    border: 1px solid #E2E8F0;
}

.transaction-date .date-primary {
    font-weight: 600;
    color: #0F172A;
    font-size: 0.9375rem;
}

.transaction-date .date-secondary {
    color: #94A3B8;
    font-size: 0.8125rem;
}

.transaction-type {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    font-size: 0.875rem;
    color: #0F172A;
}

.transaction-type i {
    font-size: 1.125rem;
}

.transaction-description {
    color: #475569;
    font-size: 0.9375rem;
    line-height: 1.5;
}

.transaction-amount {
    font-weight: 700;
    font-size: 1.0625rem;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

.transaction-amount.amount-credit {
    color: #10B981;
}

.transaction-amount.amount-debit {
    color: #EF4444;
}

.amount-sign {
    opacity: 0.7;
    margin-right: 2px;
}

.transaction-status {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8125rem;
    font-weight: 600;
    white-space: nowrap;
}

.transaction-status.status-success {
    background: #D1FAE5;
    color: #065F46;
}

.transaction-status.status-warning {
    background: #FEF3C7;
    color: #92400E;
}

.transaction-status.status-danger {
    background: #FEE2E2;
    color: #991B1B;
}

.transaction-status.status-secondary {
    background: #F1F5F9;
    color: #475569;
}

.transaction-status i {
    font-size: 0.875rem;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-state i {
    font-size: 4rem;
    color: #CBD5E1;
    margin-bottom: 1rem;
}

.empty-state h5 {
    color: #475569;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #94A3B8;
    margin-bottom: 0;
}

/* Pagination */
.card-footer {
    background: #F8FAFC;
    border-top: 2px solid #F1F5F9;
    padding: 1rem 1.5rem;
}

.pagination-info {
    color: #64748B;
    font-size: 0.875rem;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .transaction-stat-card {
        margin-bottom: 1rem;
    }
    
    .stat-value {
        font-size: 1.5rem;
    }
    
    .transaction-table {
        font-size: 0.875rem;
    }
    
    .transaction-table thead th,
    .transaction-table tbody td {
        padding: 0.875rem 0.75rem;
    }
    
    .reference-code {
        font-size: 0.75rem;
    }
}

/* Print Styles */
@media print {
    .filter-card,
    .btn,
    .pagination {
        display: none !important;
    }
    
    .transaction-stat-card {
        break-inside: avoid;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>
@endpush
@endsection
