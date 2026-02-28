@extends('layouts.admin')

@section('title', 'Withdrawals')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
            Withdrawal Requests
        </h2>
        <p style="margin: 8px 0 0 0; color: #64748b; font-size: 14px;">Manage user withdrawal requests</p>
    </div>
    <div class="filter-group">
        <select class="filter-select" onchange="filterByStatus(this.value)">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="completed">Completed</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>
</div>

@if($withdrawals->count())
<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Requested</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $withdrawal)
            <tr>
                <td>
                    <div class="withdrawal-info">
                        <div class="withdrawal-name">{{ $withdrawal->user->name }}</div>
                        <div class="withdrawal-method">{{ $withdrawal->user->email }}</div>
                    </div>
                </td>
                <td>
                    <span class="amount-badge">{{ currency($withdrawal->amount) }}</span>
                </td>
                <td>
                    <span style="font-size: 13px; font-weight: 500;">
                        {{ ucfirst($withdrawal->payment_method) }}
                    </span>
                </td>
                <td>
                    <span class="status-badge {{ strtolower($withdrawal->status ?? 'pending') }}">
                        {{ ucfirst($withdrawal->status ?? 'pending') }}
                    </span>
                </td>
                <td>
                    <span style="font-size: 13px; color: #64748b;">
                        {{ $withdrawal->created_at->format('M d, Y') }}
                    </span>
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="{{ route('admin.withdrawals.show', $withdrawal->id) }}" class="action-btn">
                            <i class="bi bi-eye"></i>
                            <span>Review</span>
                        </a>
                        @if($withdrawal->status === 'pending')
                        <form action="{{ route('admin.withdrawals.update', $withdrawal->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="approved">
                            <button type="submit" class="action-btn approve">
                                <i class="bi bi-check-circle"></i>
                                <span>Approve</span>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@else
<div class="admin-table">
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-inbox"></i>
        </div>
        <div class="empty-state-title">No Withdrawals</div>
        <div class="empty-state-text">There are no withdrawal requests at the moment.</div>
    </div>
</div>
@endif

<script>
function filterByStatus(status) {
    if (status) {
        window.location.href = '{{ route("admin.withdrawals.index") }}?status=' + status;
    } else {
        window.location.href = '{{ route("admin.withdrawals.index") }}';
    }
}
</script>
@endsection
