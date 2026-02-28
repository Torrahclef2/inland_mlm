@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<!-- Key Metrics -->
<div class="dashboard-grid">
    <!-- Total Users -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Users</div>
                <div class="stat-card-value">{{ $stats['total_users'] }}</div>
                <div class="stat-card-change">
                    <i class="bi bi-arrow-up"></i>
                    <span>+12% from last month</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="stat-card-icon">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>

    <!-- Active Users -->
    <div class="stat-card success">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Active Users</div>
                <div class="stat-card-value">{{ $stats['active_users'] }}</div>
                <div class="stat-card-change">
                    <i class="bi bi-arrow-up"></i>
                    <span>Online now</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="stat-card-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
        </div>
    </div>

    <!-- Total Commissions -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Commissions</div>
                <div class="stat-card-value">{{ currency($stats['total_commissions']) }}</div>
                <div class="stat-card-change">
                    <i class="bi bi-arrow-up"></i>
                    <span>+8% this week</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="stat-card-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
    </div>

    <!-- Pending Withdrawals -->
    <div class="stat-card warning">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Pending Withdrawals</div>
                <div class="stat-card-value">{{ $stats['pending_withdrawals'] }}</div>
                <div class="stat-card-change negative">
                    <i class="bi bi-exclamation-circle"></i>
                    <span>Awaiting approval</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="stat-card-icon">
                <i class="bi bi-clock-history"></i>
            </div>
        </div>
    </div>

    <!-- Total Withdrawals -->
    <div class="stat-card">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Withdrawal Amount</div>
                <div class="stat-card-value">{{ currency($stats['total_withdrawal_amount']) }}</div>
                <div class="stat-card-change">
                    <i class="bi bi-arrow-down"></i>
                    <span>In pending</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="stat-card-icon">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
    </div>

    <!-- Total Packages -->
    <div class="stat-card success">
        <div class="stat-card-header">
            <div>
                <div class="stat-card-title">Total Packages</div>
                <div class="stat-card-value">{{ $stats['total_packages'] }}</div>
                <div class="stat-card-change">
                    <i class="bi bi-arrow-up"></i>
                    <span>Active plans</span>
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            <div class="stat-card-icon">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users & Withdrawals -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 24px; margin-bottom: 24px;">
    <!-- Recent Users -->
    <div class="admin-table">
        <div class="admin-table-header">
            <h3>Recent Users</h3>
            <a href="{{ route('admin.users.index') }}" class="action-btn" style="color: #6366f1;">View All</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Package</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_users as $user)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: #0f172a;">{{ $user->name }}</div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">{{ $user->email }}</div>
                        </td>
                        <td>
                            <span style="font-size: 13px; font-weight: 500;">
                                {{ $user->package ? $user->package->name : 'No Package' }}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 24px;">
                            No users yet
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pending Withdrawals -->
    <div class="admin-table">
        <div class="admin-table-header">
            <h3>Pending Withdrawals</h3>
            <a href="{{ route('admin.withdrawals.index') }}" class="action-btn" style="color: #6366f1;">View All</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending_withdrawals as $withdrawal)
                    <tr>
                        <td>
                            <div style="font-weight: 600; color: #0f172a;">{{ $withdrawal->user->name }}</div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">{{ ucfirst($withdrawal->payment_method) }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600; color: #0f172a;">{{ currency($withdrawal->amount) }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}" class="action-btn">Review</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #94a3b8; padding: 24px;">
                            No pending withdrawals
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
