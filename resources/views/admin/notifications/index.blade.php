@extends('layouts.admin')

@section('title', 'Notifications')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div class="notifications-header">
    <div>
        <h1 class="notifications-title">Notifications</h1>
        <p class="notifications-subtitle">{{ $notifications->total() }} total notifications</p>
    </div>
    @if($notifications->total() > 0)
    <div class="notifications-actions">
        <form action="{{ route('admin.notifications.mark-all-as-read') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-secondary">
                <i class="bi bi-check-all"></i>
                Mark All as Read
            </button>
        </form>
        <form action="{{ route('admin.notifications.clear-all') }}" method="POST" style="display: inline;" onsubmit="return confirm('Clear all notifications?');">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash"></i>
                Clear All
            </button>
        </form>
    </div>
    @endif
</div>

@if($notifications->count())
<div class="notifications-list">
    @foreach($notifications as $notification)
    <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }}">
        <div class="notification-icon">
            <i class="bi {{ $notification->icon }}"></i>
        </div>
        <div class="notification-content">
            <div class="notification-header">
                <h3 class="notification-title">{{ $notification->title }}</h3>
                <span class="notification-type">{{ ucfirst(str_replace('_', ' ', $notification->type)) }}</span>
            </div>
            <p class="notification-message">{{ $notification->message }}</p>
            <div class="notification-footer">
                <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                <div class="notification-actions">
                    @if($notification->link)
                    <a href="{{ route('admin.notifications.mark-as-read', $notification->id) }}" class="btn-action">
                        <i class="bi bi-arrow-right"></i>
                        View
                    </a>
                    @endif
                    @if(!$notification->is_read)
                    <form action="{{ route('admin.notifications.mark-as-read', $notification->id) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-action">
                            <i class="bi bi-check"></i>
                            Mark as Read
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('admin.notifications.destroy', $notification->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete notification?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-action danger">
                            <i class="bi bi-trash"></i>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
<div class="notifications-pagination">
    {{ $notifications->links() }}
</div>
@else
<div class="empty-state">
    <i class="bi bi-inbox"></i>
    <h3>No Notifications</h3>
    <p>You're all caught up! No new notifications at the moment.</p>
</div>
@endif

<style>
    .notifications-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 32px;
    }

    .notifications-title {
        font-size: 32px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 8px;
    }

    .notifications-subtitle {
        font-size: 16px;
        color: #64748b;
        margin: 0;
    }

    .notifications-actions {
        display: flex;
        gap: 12px;
    }

    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #0f172a;
        border: 1px solid #e2e8f0;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    .btn-danger {
        background: #fecaca;
        color: #7f1d1d;
        border: 1px solid #fca5a5;
    }

    .btn-danger:hover {
        background: #fca5a5;
    }

    .notifications-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .notification-item {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        display: flex;
        gap: 16px;
        transition: all 0.2s;
    }

    .notification-item:hover {
        box-shadow: 0 4px 15px rgba(var(--primary-rgb, 99 102 241) / 0.1);
        border-color: var(--primary-color);
    }

    .notification-item.unread {
        background: linear-gradient(135deg, rgba(var(--primary-rgb, 99 102 241) / 0.02) 0%, rgba(59, 130, 246, 0.02) 100%);
        border-left: 4px solid var(--primary-color);
    }

    .notification-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        border-radius: 8px;
        font-size: 24px;
    }

    .notification-content {
        flex: 1;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 8px;
        gap: 12px;
    }

    .notification-title {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }

    .notification-type {
        background: #f1f5f9;
        color: #64748b;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .notification-message {
        color: #64748b;
        font-size: 14px;
        margin: 0 0 12px;
        line-height: 1.5;
    }

    .notification-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .notification-time {
        font-size: 12px;
        color: #94a3b8;
    }

    .notification-actions {
        display: flex;
        gap: 8px;
    }

    .btn-action {
        font-size: 12px;
        padding: 6px 12px;
        background: #f1f5f9;
        color: #0f172a;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-action:hover {
        background: #e2e8f0;
    }

    .btn-action.danger {
        color: #ef4444;
    }

    .btn-action.danger:hover {
        background: #fee2e2;
    }

    .notifications-pagination {
        margin-top: 32px;
        display: flex;
        justify-content: center;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .empty-state i {
        font-size: 64px;
        color: #cbd5e1;
        margin-bottom: 16px;
        display: block;
    }

    .empty-state h3 {
        font-size: 20px;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 8px;
    }

    .empty-state p {
        color: #64748b;
        margin: 0;
    }
</style>
@endsection
