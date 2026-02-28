@extends('layouts.admin')

@section('title', 'KYC Management')
@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}"> 
@endpush
@section('content')
<div class="kyc-container">
    <!-- Page Header -->
    <div class="kyc-page-header">
        <div>
            <h1 class="kyc-page-title">KYC Management</h1>
            <p class="kyc-page-subtitle">Review and manage user Know Your Customer requests</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="kyc-stats-grid">
        <div class="kyc-stat-card">
            <div class="kyc-stat-icon" style="background: linear-gradient(135deg, var(--primary-color), var(--info-color));">
                <i class="bi bi-file-earmark-check"></i>
            </div>
            <div class="kyc-stat-content">
                <div class="kyc-stat-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="kyc-stat-label">Total Requests</div>
            </div>
        </div>
        <div class="kyc-stat-card">
            <div class="kyc-stat-icon" style="background: linear-gradient(135deg, var(--accent-color), var(--warning-color));">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="kyc-stat-content">
                <div class="kyc-stat-value">{{ $stats['pending'] ?? 0 }}</div>
                <div class="kyc-stat-label">Pending Review</div>
            </div>
        </div>
        <div class="kyc-stat-card">
            <div class="kyc-stat-icon" style="background: linear-gradient(135deg, var(--success-color), #059669);">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="kyc-stat-content">
                <div class="kyc-stat-value">{{ $stats['verified'] ?? 0 }}</div>
                <div class="kyc-stat-label">Verified</div>
            </div>
        </div>
        <div class="kyc-stat-card">
            <div class="kyc-stat-icon" style="background: linear-gradient(135deg, var(--danger-color), #dc2626);">
                <i class="bi bi-x-circle"></i>
            </div>
            <div class="kyc-stat-content">
                <div class="kyc-stat-value">{{ $stats['rejected'] ?? 0 }}</div>
                <div class="kyc-stat-label">Rejected</div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="kyc-filters-card">
        <form method="GET" action="{{ route('admin.kyc.index') }}" class="kyc-filters-form">
            <div class="kyc-filters-row">
                <div class="kyc-filter-group">
                    <label class="kyc-filter-label">Status</label>
                    <select name="status" class="kyc-filter-select" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="kyc-filter-group kyc-filter-search">
                    <label class="kyc-filter-label">Search</label>
                    <div class="kyc-search-wrapper">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" placeholder="Search by name, email, ID..." class="kyc-filter-input" value="{{ request('search') }}">
                    </div>
                </div>

                <div class="kyc-filter-actions">
                    <button type="submit" class="kyc-btn kyc-btn-primary">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('admin.kyc.index') }}" class="kyc-btn kyc-btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Bulk Actions -->
    <form method="POST" action="{{ route('admin.kyc.bulk-action') }}" id="bulk-form" class="kyc-bulk-actions">
        @csrf
        <div class="kyc-bulk-content">
            <span class="kyc-bulk-text"><i class="bi bi-check-square"></i> <span id="selected-count">0 selected</span></span>
            <select name="action" class="kyc-filter-select">
                <option value="">Select Action</option>
                <option value="approve">Approve Selected</option>
                <option value="reject">Reject Selected</option>
            </select>
            <button type="submit" class="kyc-btn kyc-btn-primary">Apply Action</button>
        </div>
    </form>

    <!-- KYC Requests Table -->
    @if($kycRequests->count() > 0)
    <div class="kyc-table-card">
        <div id="checkbox-form">
            <table class="kyc-table">
                <thead>
                    <tr>
                        <th class="kyc-table-checkbox">
                            <input type="checkbox" class="kyc-table-select-all" id="select-all" onchange="toggleBulkActions()">
                        </th>
                        <th>User</th>
                        <th>ID Type</th>
                        <th>Submitted Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kycRequests as $request)
                    <tr class="kyc-table-row">
                        <td class="kyc-table-checkbox">
                            <input type="checkbox" class="kyc-table-checkbox-item kyc-checkbox" value="{{ $request->id }}" onchange="updateBulkSelect(); toggleBulkActions()">
                        </td>
                        <td>
                            <div class="kyc-user-cell">
                                <div class="kyc-avatar">{{ strtoupper(substr($request->name, 0, 1)) }}{{ strtoupper(substr(explode(' ', $request->name)[1] ?? '', 0, 1)) }}</div>
                                <div class="kyc-user-info">
                                    <div class="kyc-user-name">{{ $request->name }}</div>
                                    <div class="kyc-user-email">{{ $request->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="kyc-id-type">{{ $request->id_type ?? 'N/A' }}</div>
                            <div class="kyc-id-status">{{ $request->id_number ? '✓ Provided' : 'Pending' }}</div>
                        </td>
                        <td>
                            <div class="kyc-date">{{ $request->kyc_submitted_at ? $request->kyc_submitted_at->format('M d, Y') : 'Not submitted' }}</div>
                        </td>
                        <td>
                            <span class="kyc-badge kyc-badge-{{ strtolower($request->kyc_status ?? 'pending') }}">
                                {{ ucfirst($request->kyc_status ?? 'pending') }}
                            </span>
                        </td>
                        <td>
                            <div class="kyc-actions">
                                <a href="{{ route('admin.kyc.show', $request->id) }}" class="kyc-action-btn kyc-action-view" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($request->kyc_status !== 'verified')
                                <form method="POST" action="{{ route('admin.kyc.approve', $request->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="kyc-action-btn kyc-action-approve" onclick="return confirm('Approve this KYC request?')" title="Approve">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                </form>
                                @endif
                                @if($request->kyc_status !== 'rejected')
                                <button type="button" class="kyc-action-btn kyc-action-reject" onclick="openRejectModal({{ $request->id }})" title="Reject">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($kycRequests->hasPages())
    <div class="kyc-pagination">
        @if($kycRequests->onFirstPage())
            <button class="kyc-pagination-btn" disabled><i class="bi bi-chevron-left"></i></button>
        @else
            <a href="{{ $kycRequests->previousPageUrl() }}" class="kyc-pagination-btn"><i class="bi bi-chevron-left"></i></a>
        @endif

        @foreach($kycRequests->getUrlRange(1, $kycRequests->lastPage()) as $page => $url)
            @if($page == $kycRequests->currentPage())
                <button class="kyc-pagination-btn kyc-pagination-active">{{ $page }}</button>
            @else
                <a href="{{ $url }}" class="kyc-pagination-btn">{{ $page }}</a>
            @endif
        @endforeach

        @if($kycRequests->hasMorePages())
            <a href="{{ $kycRequests->nextPageUrl() }}" class="kyc-pagination-btn"><i class="bi bi-chevron-right"></i></a>
        @else
            <button class="kyc-pagination-btn" disabled><i class="bi bi-chevron-right"></i></button>
        @endif
    </div>
    @endif
    @else
    <div class="kyc-empty-state">
        <div class="kyc-empty-icon">
            <i class="bi bi-inbox"></i>
        </div>
        <h3>No KYC Requests</h3>
        <p>{{ request('search') ? 'No results found for your search.' : 'All KYC requests have been processed.' }}</p>
    </div>
    @endif
</div>

<!-- Reject Modal -->
<div id="reject-modal" class="kyc-modal">
    <div class="kyc-modal-content">
        <div class="kyc-modal-header">
            <h3>Reject KYC Request</h3>
            <button type="button" class="kyc-modal-close" onclick="closeRejectModal()">
                <i class="bi bi-x"></i>
            </button>
        </div>
        <form method="POST" id="reject-form">
            @csrf
            <div class="kyc-modal-body">
                <label class="kyc-form-label">Reason for Rejection</label>
                <textarea name="reason" id="reject-reason" rows="4" class="kyc-form-textarea" placeholder="Provide a detailed reason. The user will see this message." required></textarea>
            </div>
            <div class="kyc-modal-footer">
                <button type="button" class="kyc-btn kyc-btn-secondary" onclick="closeRejectModal()">Cancel</button>
                <button type="submit" class="kyc-btn kyc-btn-danger">Reject Request</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let rejectUserId = null;

    function openRejectModal(userId) {
        rejectUserId = userId;
        const form = document.getElementById('reject-form');
        form.action = `/admin/kyc/${userId}/reject`;
        document.getElementById('reject-modal').classList.add('show');
    }

    function closeRejectModal() {
        document.getElementById('reject-modal').classList.remove('show');
        document.getElementById('reject-reason').value = '';
    }

    function toggleBulkActions() {
        const selected = document.querySelectorAll('.kyc-checkbox:checked').length;
        const bulkActions = document.querySelector('.kyc-bulk-actions');
        
        if (selected > 0) {
            bulkActions.classList.add('show');
            document.getElementById('selected-count').textContent = selected;
        } else {
            bulkActions.classList.remove('show');
        }
    }

    function updateBulkSelect() {
        const checkboxes = document.querySelectorAll('.kyc-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.kyc-checkbox:checked');
        const selectAll = document.getElementById('select-all');
        
        selectAll.checked = checkboxes.length === checkedCheckboxes.length;
    }

    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.kyc-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        toggleBulkActions();
    });

    document.getElementById('bulk-form').addEventListener('submit', function(e) {
        const action = this.querySelector('select[name="action"]').value;
        if (!action) {
            e.preventDefault();
            alert('Please select an action');
            return;
        }

        const selected = document.querySelectorAll('.kyc-checkbox:checked');
        if (selected.length === 0) {
            e.preventDefault();
            alert('Please select at least one item');
            return;
        }

        const ids = Array.from(selected).map(cb => cb.value);
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids';
        input.value = ids.join(',');
        this.appendChild(input);
    });

    // Close modal when clicking outside
    document.getElementById('reject-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRejectModal();
        }
    });

    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRejectModal();
        }
    });
</script>
@endpush
@endsection