@extends('layouts.user')

@section('title', 'Support Center')
@section('page-title', 'Support Center')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/user_custom.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
@endpush

@section('content')
<div class="support-container">
    <!-- Header -->
    <div class="support-header">
        <span class="header-badge">
            <i class="bi bi-headset"></i> We're Here to Help
        </span>
        <h1>Support Center</h1>
        <p>Get answers to your questions and manage your support tickets with ease</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-icon">
                <i class="bi bi-ticket-detailed"></i>
            </div>
            <div class="stat-number">{{ $stats['total_tickets'] ?? 0 }}</div>
            <div class="stat-label">Total Tickets</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stat-number">{{ $stats['open_tickets'] ?? 0 }}</div>
            <div class="stat-label">Open Tickets</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon">
                <i class="bi bi-check-circle"></i>
            </div>
            <div class="stat-number">{{ $stats['resolved_tickets'] ?? 0 }}</div>
            <div class="stat-label">Resolved</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="support-content">
        <!-- Tickets Panel -->
        <div class="tickets-panel">
            <div class="panel-header">
                <h2>
                    <i class="bi bi-ticket"></i> Your Support Tickets
                </h2>
                <span class="ticket-badge">{{ count($tickets ?? []) }}</span>
            </div>

            <div class="tickets-list">
                @if(count($tickets ?? []) > 0)
                    @foreach($tickets as $ticket)
                        <a href="{{ route('user.support.show', $ticket->id) }}" class="ticket-card" style="text-decoration: none; color: inherit; display: block;">
                            <div class="ticket-header-row">
                                <span class="ticket-id">#{{ $ticket->ticket_number ?? $ticket->id }}</span>
                                <span class="badge-status badge-{{ strtolower($ticket->status) }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </div>
                            <h3 class="ticket-title">{{ $ticket->subject }}</h3>
                            <p class="ticket-preview">{{ Str::limit($ticket->message, 100) }}</p>
                            <div class="ticket-meta">
                                <div class="meta-item">
                                    <i class="bi bi-calendar"></i>
                                    {{ $ticket->created_at->format('M d, Y') }}
                                </div>
                                <div class="meta-item">
                                    <i class="bi bi-reply"></i>
                                    {{ count($ticket->replies ?? []) }} {{ count($ticket->replies ?? []) === 1 ? 'reply' : 'replies' }}
                                </div>
                            </div>
                        </a>
                    @endforeach
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="bi bi-inbox"></i>
                        </div>
                        <div class="empty-title">No Tickets Yet</div>
                        <div class="empty-text">You haven't created any support tickets. Start by creating a new ticket below!</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="support-sidebar">
        
            <!-- New Ticket Form -->
            <div class="ticket-form">
                <h3 class="form-title">
                    <i class="bi bi-plus-circle"></i> New Ticket
                </h3>

                @if ($errors->any())
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <div>
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form action="{{ route('user.support.ticket') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subject" placeholder="Brief subject..." required value="{{ old('subject') }}" maxlength="255">
                        @error('subject')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category" required>
                            <option value="">Select a category...</option>
                            <option value="technical" {{ old('category') === 'technical' ? 'selected' : '' }}>Technical Issue</option>
                            <option value="billing" {{ old('category') === 'billing' ? 'selected' : '' }}>Billing Question</option>
                            <option value="account" {{ old('category') === 'account' ? 'selected' : '' }}>Account Issue</option>
                            <option value="feature" {{ old('category') === 'feature' ? 'selected' : '' }}>Feature Request</option>
                            <option value="other" {{ old('category') === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('category')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Priority</label>
                        <select class="form-select" name="priority" required>
                            <option value="">Select priority...</option>
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                            <option value="urgent" {{ old('priority') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        </select>
                        @error('priority')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea class="form-textarea" name="message" placeholder="Describe your issue in detail..." required minlength="10">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Attachments (Optional)</label>
                        <input type="file" class="form-control" name="attachments[]" multiple accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif" style="padding: 12px 14px;">
                        <small style="color: #94a3b8; margin-top: 6px; display: block;">Accepted formats: PDF, DOC, DOCX, TXT, JPG, JPEG, PNG, GIF (Max 5MB per file)</small>
                        @error('attachments.*')
                            <div class="form-error">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit">Create Ticket</button>
                </form>
            </div>

             <!-- Help Panel -->
            <div class="sidebar-panel">
                <h3 class="sidebar-title">
                    <div class="sidebar-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    Quick Help
                </h3>
                <ul class="help-items">
                    <li>Create a detailed description of your issue</li>
                    <li>Attach relevant screenshots if needed</li>
                    <li>Monitor ticket status in real-time</li>
                    <li>Get updates via email notifications</li>
                    <li>Resolve common issues in FAQ section</li>
                </ul>
            </div>

        </div>
    </div>
</div>

@endsection
