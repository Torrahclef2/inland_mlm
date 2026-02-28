@extends('layouts.admin')

@section('title', 'Support Tickets')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    
    .stat-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 4px;
    }
    
    .stat-label {
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 500;
    }
    
    .filters-section {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }
    
    .filters-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        align-items: end;
    }
    
    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .filter-label {
        font-weight: 600;
        color: #0f172a;
        font-size: 14px;
    }
    
    .filter-input {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
    }
    
    .ticket-row {
        cursor: pointer;
        transition: background-color 0.2s ease;
    }
    
    .ticket-row:hover {
        background: #f8fafc;
    }
    
    .ticket-number {
        font-weight: 600;
        color: #0f172a;
    }
    
    .ticket-subject {
        font-weight: 500;
        color: #0f172a;
        margin-bottom: 4px;
    }
    
    .ticket-preview {
        font-size: 12px;
        color: #94a3b8;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .status-badge, .priority-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .status-open { background: #dbeafe; color: #1d4ed8; }
    .status-in_progress { background: #fef3c7; color: #b45309; }
    .status-waiting_user { background: #e9d5ff; color: #7c3aed; }
    .status-closed { background: #d1fae5; color: #047857; }
    
    .priority-low { background: #f1f5f9; color: #475569; }
    .priority-medium { background: #dbeafe; color: #1d4ed8; }
    .priority-high { background: #fed7aa; color: #c2410c; }
    .priority-urgent { background: #fecaca; color: #dc2626; }
    
    .user-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    
    .user-name {
        font-weight: 500;
        color: #0f172a;
        font-size: 14px;
    }
    
    .user-email {
        font-size: 12px;
        color: #94a3b8;
    }
    
    .time-info {
        font-size: 12px;
        color: #94a3b8;
    }
    
    .bulk-actions {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
        display: none;
    }
    
    .bulk-actions.show {
        display: block;
    }
    
    .bulk-actions-content {
        display: flex;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .selected-count {
        font-weight: 600;
        color: #0f172a;
    }
    
    .btn-bulk {
        padding: 8px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: white;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .btn-bulk:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }
    
    .btn-danger {
        background: #fef2f2;
        border-color: #fca5a5;
        color: #dc2626;
    }
    
    .btn-danger:hover {
        background: #fee2e2;
        border-color: #f87171;
    }
    
    .no-tickets {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }
    
    .no-tickets i {
        font-size: 3rem;
        margin-bottom: 16px;
        display: block;
    }
</style>
@endpush

@section('content')

<!-- Page Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
            Support Tickets
        </h2>
        <p style="margin: 8px 0 0 0; color: #64748b; font-size: 14px;">Manage and respond to user support requests</p>
    </div>
</div>

<!-- Statistics -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-number" style="color: #3b82f6;">{{ $stats['total'] }}</div>
        <div class="stat-label">Total Tickets</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #1d4ed8;">{{ $stats['open'] }}</div>
        <div class="stat-label">Open</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #b45309;">{{ $stats['in_progress'] }}</div>
        <div class="stat-label">In Progress</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #7c3aed;">{{ $stats['waiting_user'] }}</div>
        <div class="stat-label">Waiting User</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #047857;">{{ $stats['closed'] }}</div>
        <div class="stat-label">Closed</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color: #dc2626;">{{ $stats['high_priority'] }}</div>
        <div class="stat-label">High Priority</div>
    </div>
</div>

<!-- Filters -->
<div class="filters-section">
    <form action="{{ route('admin.support.index') }}" method="GET" id="filterForm">
        <div class="filters-grid">
            <div class="filter-group">
                <label class="filter-label">Search</label>
                <input type="text" name="search" class="filter-input" placeholder="Ticket #, subject, user..." value="{{ request('search') }}">
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select name="status" class="filter-input">
                    <option value="">All Status</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="waiting_user" {{ request('status') === 'waiting_user' ? 'selected' : '' }}>Waiting User</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label class="filter-label">Priority</label>
                <select name="priority" class="filter-input">
                    <option value="">All Priority</option>
                    <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                    <option value="urgent" {{ request('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                </select>
            </div>
            
            @if($categories->count())
            <div class="filter-group">
                <label class="filter-label">Category</label>
                <select name="category" class="filter-input">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ ucfirst($category) }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            
            <div class="filter-group">
                <label class="filter-label">Assigned To</label>
                <select name="assigned_to" class="filter-input">
                    <option value="">All Admins</option>
                    @foreach($adminUsers as $admin)
                    <option value="{{ $admin->id }}" {{ request('assigned_to') == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="filter-group">
                <button type="submit" class="btn-primary" style="padding: 8px 16px;">
                    <i class="bi bi-search"></i> Filter
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Bulk Actions -->
<div class="bulk-actions" id="bulkActions">
    <form action="{{ route('admin.support.bulk-action') }}" method="POST" id="bulkForm">
        @csrf
        <div class="bulk-actions-content">
            <span class="selected-count"><span id="selectedCount">0</span> tickets selected</span>
            
            <select name="action" class="filter-input" style="width: auto;" id="bulkAction" required>
                <option value="">Choose Action</option>
                <option value="assign">Assign To</option>
                <option value="status">Change Status</option>
                <option value="priority">Change Priority</option>
                <option value="delete">Delete</option>
            </select>
            
            <select name="value" class="filter-input" style="width: auto;" id="bulkValue">
                <option value="">Choose Value</option>
            </select>
            
            <button type="submit" class="btn-bulk btn-primary">Apply</button>
            <button type="button" class="btn-bulk" onclick="clearSelection()">Clear Selection</button>
        </div>
    </form>
</div>

<!-- Tickets Table -->
@if($tickets->count())
<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th style="width: 50px;">
                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()">
                </th>
                <th>Ticket</th>
                <th>User</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Assigned To</th>
                <th>Last Reply</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr class="ticket-row" onclick="window.location='{{ route('admin.support.show', $ticket) }}'">
                <td onclick="event.stopPropagation();">
                    <input type="checkbox" class="ticket-checkbox" value="{{ $ticket->id }}" onchange="updateBulkActions()">
                </td>
                <td>
                    <div>
                        <div class="ticket-number">{{ $ticket->ticket_number }}</div>
                        <div class="ticket-subject">{{ Str::limit($ticket->subject, 40) }}</div>
                        <div class="ticket-preview">{{ Str::limit(strip_tags($ticket->message), 80) }}</div>
                    </div>
                </td>
                <td>
                    <div class="user-info">
                        <div class="user-name">{{ $ticket->user->name }}</div>
                        <div class="user-email">{{ $ticket->user->email }}</div>
                    </div>
                </td>
                <td>
                    <span class="status-badge status-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
                </td>
                <td>
                    <span class="priority-badge priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span>
                </td>
                <td>
                    @if($ticket->assignedTo)
                        <div class="user-name">{{ $ticket->assignedTo->name }}</div>
                    @else
                        <span style="color: #94a3b8; font-style: italic;">Unassigned</span>
                    @endif
                </td>
                <td>
                    <div class="time-info">
                        @if($ticket->lastReplyBy)
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span>{{ $ticket->lastReplyBy->name }}</span>
                                @if($ticket->hasNewUserReplies())
                                <span style="background: #fca5a5; color: #7f1d1d; padding: 2px 6px; border-radius: 3px; font-size: 10px; font-weight: 600;">NEW</span>
                                @endif
                            </div>
                            <div>{{ $ticket->last_reply_time_ago }}</div>
                        @else
                            <span style="color: #94a3b8;">No replies</span>
                        @endif
                    </div>
                </td>
                <td>
                    <div class="time-info">{{ $ticket->time_ago }}</div>
                </td>
                <td onclick="event.stopPropagation();">
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('admin.support.show', $ticket) }}" class="btn-small" style="padding: 4px 8px; text-decoration: none;">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.support.destroy', $ticket) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this ticket?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-small btn-danger" style="padding: 4px 8px;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div style="margin-top: 24px;">
    {{ $tickets->withQueryString()->links() }}
</div>

@else
<div class="no-tickets">
    <i class="bi bi-chat-dots"></i>
    <h3 style="margin: 0 0 8px 0; color: #64748b;">No Support Tickets</h3>
    <p style="margin: 0; color: #94a3b8;">There are no support tickets matching your filters.</p>
</div>
@endif

<script>
// Bulk actions functionality
let selectedTickets = [];

function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.ticket-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.ticket-checkbox:checked');
    selectedTickets = Array.from(checkboxes).map(cb => cb.value);
    
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    
    selectedCount.textContent = selectedTickets.length;
    
    if (selectedTickets.length > 0) {
        bulkActions.classList.add('show');
    } else {
        bulkActions.classList.remove('show');
    }
    
    // Update hidden inputs
    updateHiddenInputs();
}

function updateHiddenInputs() {
    const form = document.getElementById('bulkForm');
    
    // Remove existing hidden inputs
    form.querySelectorAll('input[name="tickets[]"]').forEach(input => input.remove());
    
    // Add new hidden inputs
    selectedTickets.forEach(ticketId => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'tickets[]';
        input.value = ticketId;
        form.appendChild(input);
    });
}

function clearSelection() {
    document.getElementById('selectAll').checked = false;
    document.querySelectorAll('.ticket-checkbox').forEach(cb => cb.checked = false);
    updateBulkActions();
}

// Update bulk value options based on action
document.getElementById('bulkAction').addEventListener('change', function() {
    const valueSelect = document.getElementById('bulkValue');
    const action = this.value;
    
    valueSelect.innerHTML = '<option value="">Choose Value</option>';
    
    if (action === 'assign') {
        @foreach($adminUsers as $admin)
        valueSelect.innerHTML += '<option value="{{ $admin->id }}">{{ $admin->name }}</option>';
        @endforeach
    } else if (action === 'status') {
        valueSelect.innerHTML += '<option value="open">Open</option>';
        valueSelect.innerHTML += '<option value="in_progress">In Progress</option>';
        valueSelect.innerHTML += '<option value="waiting_user">Waiting User</option>';
        valueSelect.innerHTML += '<option value="closed">Closed</option>';
    } else if (action === 'priority') {
        valueSelect.innerHTML += '<option value="low">Low</option>';
        valueSelect.innerHTML += '<option value="medium">Medium</option>';
        valueSelect.innerHTML += '<option value="high">High</option>';
        valueSelect.innerHTML += '<option value="urgent">Urgent</option>';
    } else if (action === 'delete') {
        valueSelect.style.display = 'none';
        valueSelect.required = false;
        return;
    }
    
    valueSelect.style.display = 'block';
    valueSelect.required = true;
});

// Auto-submit filters on change
document.querySelectorAll('select[name="status"], select[name="priority"], select[name="category"], select[name="assigned_to"]').forEach(select => {
    select.addEventListener('change', () => {
        document.getElementById('filterForm').submit();
    });
});
</script>

@endsection