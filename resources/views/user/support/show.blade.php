@extends('layouts.user')

@section('title', 'Support Ticket #' . $ticket->ticket_number)
@section('page-title', 'Support Ticket')

@push('styles')
<link rel="stylesheet" href="{{ asset('asset/css/user_custom.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endpush

@section('content')
<div class="support-container">
    <!-- Breadcrumb -->
    <div style="max-width: 1200px; margin: 0 auto 30px;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb" style="background-color: transparent; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="{{ route('user.support.index') }}">Support Center</a></li>
                <li class="breadcrumb-item active">Ticket #{{ $ticket->ticket_number }}</li>
            </ol>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="support-content" style="grid-template-columns: 1fr;">
        <!-- Ticket Details Panel -->
        <div class="tickets-panel">
            <!-- Ticket Header -->
            <div class="panel-header">
                <div style="flex: 1;">
                    <h2 style="margin: 0; font-size: 1.5rem; display: flex; align-items: center; gap: 12px;">
                        <i class="bi bi-ticket"></i>
                        <span>{{ $ticket->subject }}</span>
                    </h2>
                    <p style="margin: 8px 0 0; color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                        Ticket #{{ $ticket->ticket_number }}
                    </p>
                </div>
                <span class="badge-status badge-{{ strtolower($ticket->status) }}">
                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </div>

            <!-- Ticket Info -->
            <div style="padding: 24px 32px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                <div>
                    <div style="font-size: 0.85rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Created</div>
                    <div style="font-size: 1rem; color: var(--dark);">{{ $ticket->created_at->format('M d, Y') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Category</div>
                    <div style="font-size: 1rem; color: var(--dark);">{{ ucfirst($ticket->category) }}</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Priority</div>
                    <div style="font-size: 1rem; color: var(--dark);">{{ ucfirst($ticket->priority ?? 'Normal') }}</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #64748b; font-weight: 600; margin-bottom: 4px;">Last Updated</div>
                    <div style="font-size: 1rem; color: var(--dark);">{{ $ticket->updated_at->format('M d, Y H:i') }}</div>
                </div>
            </div>

            <!-- Original Message -->
            <div style="padding: 32px;">
                <div class="detail-title">
                    <i class="bi bi-info-circle"></i> Original Message
                </div>
                <div class="message-box">{{ $ticket->message }}</div>
            </div>

            <!-- Conversation Thread -->
            @if(count($ticket->replies ?? []) > 0)
                <div style="padding: 32px; border-top: 1px solid #e2e8f0;">
                    <div class="detail-title">
                        <i class="bi bi-chat-dots"></i> Conversation
                        <span style="margin-left: auto; font-size: 0.9rem; color: #94a3b8;">{{ count($ticket->replies) }} {{ count($ticket->replies) === 1 ? 'reply' : 'replies' }}</span>
                    </div>
                    <div class="replies" style="margin-top: 20px;">
                        @foreach($ticket->replies as $reply)
                            <div class="reply-item {{ $reply->is_admin ? 'reply-admin' : 'reply-user' }}">
                                <div class="reply-header">
                                    <span class="reply-author">
                                        <i class="bi bi-person-circle"></i>
                                        {{ $reply->is_admin ? 'Support Team' : auth('web')->user()->name }}
                                        @if($reply->is_admin)
                                            <span class="reply-badge">ADMIN</span>
                                        @endif
                                    </span>
                                    <span class="reply-time">
                                        {{ $reply->created_at->format('M d, Y \a\t H:i') }}
                                    </span>
                                </div>
                                <p class="reply-text">{{ $reply->message }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Reply Form -->
            @if(strtolower($ticket->status) !== 'closed')
                <div style="padding: 32px; border-top: 1px solid #e2e8f0; background: #f8fafc;">
                    <div class="detail-title">
                        <i class="bi bi-reply"></i> Add Reply
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-error" style="margin-top: 16px;">
                            <i class="bi bi-exclamation-circle"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('user.support.reply', $ticket->id) }}" method="POST" style="margin-top: 20px;">
                        @csrf
                        <div class="form-group">
                            <textarea class="form-textarea" name="message" placeholder="Type your reply here..." required style="min-height: 150px;">{{ old('message') }}</textarea>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send"></i> Send Reply
                            </button>
                            <a href="{{ route('user.support.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                        </div>
                    </form>
                </div>
            @else
                <div style="padding: 32px; border-top: 1px solid #e2e8f0; background: #f8fafc; text-align: center;">
                    <i class="bi bi-lock-fill" style="font-size: 2rem; color: #94a3b8; margin-bottom: 12px; display: block;"></i>
                    <p style="color: #64748b; margin: 0;">This ticket is closed and cannot receive new replies.</p>
                    <a href="{{ route('user.support.index') }}" class="btn btn-secondary" style="margin-top: 16px;">
                        <i class="bi bi-arrow-left"></i> Back to Support Center
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .breadcrumb-item a {
        color: var(--primary);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--secondary);
        text-decoration: underline;
    }
</style>
@endsection
