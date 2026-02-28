@extends('layouts.admin')

@section('title', 'Ticket #' . $ticket->ticket_number)

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    .ticket-header {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
    }
    
    .ticket-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .ticket-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    
    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    
    .meta-label {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .meta-value {
        font-weight: 500;
        color: #0f172a;
    }
    
    .quick-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 16px;
        border-top: 1px solid #e2e8f0;
    }
    
    .conversation {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    
    .conversation-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    
    .conversation-title {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }
    
    .message {
        padding: 20px 24px;
        border-bottom: 1px solid #f1f5f9;
        position: relative;
    }
    
    .message:last-child {
        border-bottom: none;
    }
    
    .message-admin {
        background: #f8fafc;
        border-left: 4px solid #3b82f6;
    }
    
    .message-user {
        background: white;
        border-left: 4px solid #10b981;
    }
    
    .message-internal {
        background: #fef3c7;
        border-left: 4px solid #f59e0b;
    }
    
    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .message-author {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .author-name {
        font-weight: 600;
        color: #0f172a;
    }
    
    .author-badge {
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .badge-admin {
        background: #dbeafe;
        color: #1d4ed8;
    }
    
    .badge-user {
        background: #d1fae5;
        color: #047857;
    }
    
    .badge-internal {
        background: #fef3c7;
        color: #b45309;
    }
    
    .message-time {
        font-size: 12px;
        color: #64748b;
    }
    
    .message-content {
        color: #374151;
        line-height: 1.6;
        word-wrap: break-word;
    }
    
    .reply-form {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
    }
    
    .reply-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    
    .reply-title {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }
    
    .reply-type-toggle {
        display: flex;
        gap: 8px;
    }
    
    .toggle-btn {
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: white;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .toggle-btn.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    .form-group {
        margin-bottom: 16px;
    }
    
    .form-label {
        display: block;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        resize: vertical;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.1);
    }
    
    .reply-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
    }
    
    .status-priority-update {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    
    .quick-select {
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 12px;
        background: white;
    }
    
    .internal-note-warning {
        background: #fef3c7;
        border: 1px solid #fbbf24;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
        display: none;
    }
    
    .internal-note-warning.show {
        display: block;
    }
    
    .warning-text {
        font-size: 12px;
        color: #b45309;
        font-weight: 500;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .attachment-info {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        margin-top: 12px;
        font-size: 12px;
        color: #64748b;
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
    
    @media (max-width: 768px) {
        .ticket-meta {
            grid-template-columns: 1fr;
        }
        
        .quick-actions {
            flex-direction: column;
        }
        
        .reply-actions {
            flex-direction: column;
            align-items: stretch;
        }
        
        .status-priority-update {
            justify-content: space-between;
        }
    }
</style>
@endpush

@section('content')

<!-- Back Button -->
<div style="margin-bottom: 16px;">
    <a href="{{ route('admin.support.index') }}" class="btn-secondary" style="text-decoration: none;">
        <i class="bi bi-arrow-left"></i> Back to Tickets
    </a>
</div>

<!-- Ticket Header -->
<div class="ticket-header">
    <div class="ticket-title">
        <span>{{ $ticket->subject }}</span>
        <span class="status-badge status-{{ $ticket->status }}">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
        <span class="priority-badge priority-{{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span>
    </div>
    
    <div class="ticket-meta">
        <div class="meta-item">
            <div class="meta-label">Ticket Number</div>
            <div class="meta-value">{{ $ticket->ticket_number }}</div>
        </div>
        
        <div class="meta-item">
            <div class="meta-label">User</div>
            <div class="meta-value">
                {{ $ticket->user->name }}<br>
                <span style="font-size: 12px; color: #64748b;">{{ $ticket->user->email }}</span>
            </div>
        </div>
        
        <div class="meta-item">
            <div class="meta-label">Category</div>
            <div class="meta-value">{{ ucfirst($ticket->category ?: 'General') }}</div>
        </div>
        
        <div class="meta-item">
            <div class="meta-label">Assigned To</div>
            <div class="meta-value">
                @if($ticket->assignedTo)
                    {{ $ticket->assignedTo->name }}
                @else
                    <span style="color: #94a3b8; font-style: italic;">Unassigned</span>
                @endif
            </div>
        </div>
        
        <div class="meta-item">
            <div class="meta-label">Created</div>
            <div class="meta-value">
                {{ $ticket->created_at->format('M j, Y \a\t g:i A') }}<br>
                <span style="font-size: 12px; color: #64748b;">{{ $ticket->time_ago }}</span>
            </div>
        </div>
        
        <div class="meta-item">
            <div class="meta-label">Last Activity</div>
            <div class="meta-value">
                @if($ticket->lastReplyBy)
                    {{ $ticket->updated_at->format('M j, Y \a\t g:i A') }}<br>
                    <span style="font-size: 12px; color: #64748b;">by {{ $ticket->lastReplyBy->name }}</span>
                @else
                    <span style="color: #94a3b8; font-style: italic;">No activity</span>
                @endif
            </div>
        </div>
    </div>
    
    <div class="quick-actions">
        <form action="{{ route('admin.support.update-status', $ticket) }}" method="POST" style="display: inline;">
            @csrf
            @method('PATCH')
            <select name="status" class="quick-select" onchange="this.form.submit()">
                <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Open</option>
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="waiting_user" {{ $ticket->status === 'waiting_user' ? 'selected' : '' }}>Waiting User</option>
                <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </form>
        
        <form action="{{ route('admin.support.update-priority', $ticket) }}" method="POST" style="display: inline;">
            @csrf
            @method('PATCH')
            <select name="priority" class="quick-select" onchange="this.form.submit()">
                <option value="low" {{ $ticket->priority === 'low' ? 'selected' : '' }}>Low Priority</option>
                <option value="medium" {{ $ticket->priority === 'medium' ? 'selected' : '' }}>Medium Priority</option>
                <option value="high" {{ $ticket->priority === 'high' ? 'selected' : '' }}>High Priority</option>
                <option value="urgent" {{ $ticket->priority === 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </form>
        
        <form action="{{ route('admin.support.assign', $ticket) }}" method="POST" style="display: inline;">
            @csrf
            @method('PATCH')
            <select name="assigned_to" class="quick-select" onchange="this.form.submit()">
                <option value="">Unassigned</option>
                @foreach($adminUsers as $admin)
                <option value="{{ $admin->id }}" {{ $ticket->assigned_to == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>
                @endforeach
            </select>
        </form>
        
        <form action="{{ route('admin.support.destroy', $ticket) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this ticket? This action cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">
                <i class="bi bi-trash"></i> Delete Ticket
            </button>
        </form>
    </div>
</div>

<!-- Status Notifications -->
@if(session('success'))
<div style="background: #d1fae5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #065f46; display: flex; align-items: center; gap: 12px;">
    <i class="bi bi-check-circle"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

@if(session('error'))
<div style="background: #fee2e2; border: 1px solid #fecaca; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #dc2626; display: flex; align-items: center; gap: 12px;">
    <i class="bi bi-exclamation-circle"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

@if($errors->any())
<div style="background: #fee2e2; border: 1px solid #fecaca; border-radius: 8px; padding: 16px; margin-bottom: 24px; color: #dc2626;">
    <h4 style="margin-top: 0; margin-bottom: 8px; font-weight: 600;">
        <i class="bi bi-exclamation-circle"></i> Form Errors
    </h4>
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
        <li style="margin-bottom: 4px;">{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Conversation -->
<div class="conversation">
    <div class="conversation-header">
        <h3 class="conversation-title">
            <i class="bi bi-chat-dots"></i> Conversation
        </h3>
    </div>
    
    <!-- Original Message -->
    <div class="message message-user">
        <div class="message-header">
            <div class="message-author">
                <span class="author-name">{{ $ticket->user->name }}</span>
                <span class="author-badge badge-user">User</span>
            </div>
            <div class="message-time">{{ $ticket->created_at->format('M j, Y \a\t g:i A') }}</div>
        </div>
        <div class="message-content">
            {!! nl2br(e($ticket->message)) !!}
        </div>
    </div>
    
    <!-- Replies -->
    @foreach($ticket->replies->sortBy('created_at') as $reply)
    <div class="message {{ $reply->is_admin ? ($reply->is_internal ? 'message-internal' : 'message-admin') : 'message-user' }}">
        <div class="message-header">
            <div class="message-author">
                <span class="author-name">{{ $reply->user->name }}</span>
                @if($reply->is_admin && $reply->is_internal)
                    <span class="author-badge badge-internal">Internal Note</span>
                @elseif($reply->is_admin)
                    <span class="author-badge badge-admin">Admin</span>
                @else
                    <span class="author-badge badge-user">User</span>
                @endif
            </div>
            <div class="message-time">{{ $reply->created_at->format('M j, Y \a\t g:i A') }}</div>
        </div>
        <div class="message-content">
            {!! nl2br(e($reply->message)) !!}
        </div>
        
        @if($reply->attachments)
        <div class="attachment-info">
            <i class="bi bi-paperclip"></i> 
            {{ count(json_decode($reply->attachments, true)) }} attachment(s)
        </div>
        @endif
    </div>
    @endforeach
</div>

<!-- Reply Form -->
<div class="reply-form">
    <div class="reply-header">
        <h3 class="reply-title">
            <i class="bi bi-reply"></i> Reply to Ticket
        </h3>
        <div class="reply-type-toggle">
            <button type="button" class="toggle-btn active" onclick="setReplyType('public')">Public Reply</button>
            <button type="button" class="toggle-btn" onclick="setReplyType('internal')">Internal Note</button>
        </div>
    </div>
    
    <div class="internal-note-warning" id="internalWarning">
        <p class="warning-text">
            <i class="bi bi-exclamation-triangle"></i>
            This is an internal note - only admins can see this message. The user will not be notified.
        </p>
    </div>

    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 12px; margin-bottom: 16px; display: block;">
        <p style="font-size: 12px; color: #166534; margin: 0; display: flex; align-items: center; gap: 8px;">
            <i class="bi bi-info-circle"></i>
            <strong>Public replies will notify the user.</strong> Use internal notes for team discussions.
        </p>
    </div>
    
    <form action="{{ route('admin.support.reply', $ticket) }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <input type="hidden" name="is_internal" value="0" id="isInternalInput">
        
        <div class="form-group">
            <label for="message" class="form-label">Message</label>
            <textarea name="message" id="message" class="form-control" rows="6" required placeholder="Type your response here...">{{ old('message') }}</textarea>
            @error('message')
                <div style="color: #dc2626; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="attachments" class="form-label">Attachments (Optional)</label>
            <input type="file" name="attachments[]" id="attachments" class="form-control" multiple>
            <div style="font-size: 12px; color: #64748b; margin-top: 4px;">
                You can upload multiple files. Supported formats: PDF, DOC, DOCX, TXT, JPG, PNG, GIF (Max: 5MB each)
            </div>
        </div>
        
        <div class="reply-actions">
            <div class="status-priority-update">
                <label style="font-size: 12px; color: #64748b; margin-right: 8px; font-weight: 600;">After sending, user will be notified about:</label>
                
                <select name="update_status" class="quick-select" title="Status change will be notified to user">
                    <option value="">Keep Status ({{ ucfirst(str_replace('_', ' ', $ticket->status)) }})</option>
                    <option value="open">Set to Open</option>
                    <option value="in_progress">Set to In Progress</option>
                    <option value="waiting_user">Set to Waiting User</option>
                    <option value="closed">Set to Closed</option>
                </select>
                
                <select name="update_priority" class="quick-select">
                    <option value="">Keep Priority ({{ ucfirst($ticket->priority) }})</option>
                    <option value="low">Set to Low</option>
                    <option value="medium">Set to Medium</option>
                    <option value="high">Set to High</option>
                    <option value="urgent">Set to Urgent</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="button" class="btn-secondary" onclick="clearForm()">Clear</button>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-send"></i> Send Reply
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function setReplyType(type) {
    const toggleBtns = document.querySelectorAll('.toggle-btn');
    const internalInput = document.getElementById('isInternalInput');
    const internalWarning = document.getElementById('internalWarning');
    
    toggleBtns.forEach(btn => btn.classList.remove('active'));
    
    if (type === 'internal') {
        toggleBtns[1].classList.add('active');
        internalInput.value = '1';
        internalWarning.classList.add('show');
    } else {
        toggleBtns[0].classList.add('active');
        internalInput.value = '0';
        internalWarning.classList.remove('show');
    }
}

function clearForm() {
    document.getElementById('message').value = '';
    document.getElementById('attachments').value = '';
    document.querySelector('select[name="update_status"]').value = '';
    document.querySelector('select[name="update_priority"]').value = '';
    setReplyType('public');
}
</script>

@endsection