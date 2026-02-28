@extends('layouts.user')

@section('title', 'Notifications')
@section('page-title', 'All Notifications')

@section('content')
<!-- Notification Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Notifications</h4>
        <p class="text-muted mb-0">Stay updated with your account activities</p>
    </div>
    @if($notifications->where('is_read', false)->count() > 0)
        <form action="{{ route('user.notifications.markAllRead') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-all"></i> Mark All as Read
            </button>
        </form>
    @endif
</div>

<!-- Notifications List -->
<div class="card">
    <div class="card-body p-0">
        @forelse($notifications as $notification)
            <div class="notification-list-item {{ !$notification->is_read ? 'unread' : '' }}">
                <div class="notification-list-content">
                    <div class="notification-list-icon notification-{{ $notification->color }}">
                        <i class="bi bi-{{ $notification->icon }}"></i>
                    </div>
                    <div class="notification-list-text">
                        <h6 class="notification-list-title">{{ $notification->title }}</h6>
                        <p class="notification-list-message">{{ $notification->message }}</p>
                        <div class="notification-list-meta">
                            <span class="notification-list-time">
                                <i class="bi bi-clock"></i> {{ $notification->created_at->diffForHumans() }}
                            </span>
                            <span class="notification-list-date">
                                {{ $notification->created_at->format('M d, Y h:i A') }}
                            </span>
                        </div>
                    </div>
                    <div class="notification-list-actions">
                        @if(!$notification->is_read)
                            <form action="{{ route('user.notifications.read', $notification->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Mark as read">
                                    <i class="bi bi-check"></i>
                                </button>
                            </form>
                        @endif
                        @if($notification->link)
                            <a href="{{ $notification->link }}" class="btn btn-sm btn-primary" title="View details">
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                        <form action="{{ route('user.notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this notification?')" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-notifications-state">
                <i class="bi bi-bell-slash"></i>
                <h5>No Notifications</h5>
                <p>You don't have any notifications yet. We'll notify you when something important happens.</p>
            </div>
        @endforelse
    </div>
    
    @if($notifications->hasPages())
        <div class="card-footer">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@push('styles')
<style>
.notification-list-item {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #F1F5F9;
    transition: all 0.2s ease;
}

.notification-list-item:last-child {
    border-bottom: none;
}

.notification-list-item.unread {
    background: rgba(102, 126, 234, 0.05);
    border-left: 4px solid var(--primary-color);
}

.notification-list-item:hover {
    background: #F8FAFC;
}

.notification-list-content {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.notification-list-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.25rem;
}

.notification-list-icon.notification-primary {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: white;
}

.notification-list-icon.notification-success {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%);
    color: white;
}

.notification-list-icon.notification-warning {
    background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
    color: white;
}

.notification-list-icon.notification-danger {
    background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
    color: white;
}

.notification-list-icon.notification-info {
    background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);
    color: white;
}

.notification-list-text {
    flex: 1;
    min-width: 0;
}

.notification-list-title {
    font-size: 1rem;
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 0.375rem;
}

.notification-list-message {
    font-size: 0.9375rem;
    color: #64748B;
    line-height: 1.5;
    margin-bottom: 0.625rem;
}

.notification-list-meta {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.notification-list-time {
    font-size: 0.8125rem;
    color: #94A3B8;
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-weight: 500;
}

.notification-list-date {
    font-size: 0.8125rem;
    color: #CBD5E1;
}

.notification-list-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-shrink: 0;
}

.empty-notifications-state {
    text-align: center;
    padding: 5rem 2rem;
}

.empty-notifications-state i {
    font-size: 5rem;
    color: #CBD5E1;
    margin-bottom: 1.5rem;
}

.empty-notifications-state h5 {
    color: #475569;
    font-weight: 600;
    margin-bottom: 0.75rem;
}

.empty-notifications-state p {
    color: #94A3B8;
    font-size: 0.9375rem;
    max-width: 400px;
    margin: 0 auto;
}

@media (max-width: 768px) {
    .notification-list-item {
        padding: 1rem;
    }
    
    .notification-list-content {
        flex-direction: column;
    }
    
    .notification-list-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>
@endpush
@endsection
