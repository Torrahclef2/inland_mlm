@extends('layouts.admin')

@section('title', 'Transaction Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div>
    <a href="{{ route('admin.transactions.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #6366f1; text-decoration: none; margin-bottom: 16px; font-size: 14px;">
        <i class="bi bi-arrow-left"></i> Back to Transactions
    </a>
    
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Transaction Details
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">View complete transaction information</p>
</div>

<!-- Transaction Header -->
<div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; margin: 24px 0;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: start;">
        <div>
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Transaction Amount</p>
            <h1 style="margin: 0; font-size: 36px; font-weight: 700; {{ strtolower($transaction->transaction_type) === 'deposit' ? 'color: #10b981' : 'color: #ef4444' }};">
                {{ strtolower($transaction->transaction_type) === 'deposit' ? '+' : '-' }}{{ currency(abs($transaction->amount)) }}
            </h1>
        </div>
        <div style="text-align: right;">
            <p style="margin: 0 0 12px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Status</p>
            <span style="display: inline-block; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; 
                @if($transaction->status === 'completed')
                    background: #d1fae5; color: #065f46;
                @elseif($transaction->status === 'pending')
                    background: #fef3c7; color: #92400e;
                @else
                    background: #fee2e2; color: #7f1d1d;
                @endif
            ">
                {{ ucfirst($transaction->status) }}
            </span>
        </div>
    </div>
</div>

<!-- Transaction Details Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px;">
    <!-- User Information -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-person"></i>
            <h2 class="section-title">User Information</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Name</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px; font-weight: 600;">{{ $transaction->user->name ?? 'N/A' }}</p>
            </div>
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Email</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ $transaction->user->email ?? 'N/A' }}</p>
            </div>
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">User ID</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px; font-family: 'Courier New', monospace;">{{ $transaction->user_id }}</p>
            </div>
            <a href="{{ route('admin.users.show', $transaction->user_id) }}" class="btn-primary" style="text-decoration: none; display: inline-block; margin-top: 8px;">
                <i class="bi bi-person-circle"></i> View User Profile
            </a>
        </div>
    </div>

    <!-- Transaction Information -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-receipt"></i>
            <h2 class="section-title">Transaction Information</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Type</p>
                <span style="display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; {{ $transaction->type === 'credit' ? 'background: #d1fae5; color: #065f46;' : 'background: #fee2e2; color: #7f1d1d;' }}">
                    {{ ucfirst($transaction->type) }}
                </span>
            </div>

            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Transaction Type</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ ucfirst($transaction->transaction_type) }}</p>
            </div>

            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Description</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ $transaction->description ?? 'N/A' }}</p>
            </div>

            @if($transaction->reference)
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Reference</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px; font-family: 'Courier New', monospace;">{{ $transaction->reference }}</p>
            </div>
            @endif

            @if($transaction->payment_method)
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Payment Method</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ ucfirst($transaction->payment_method) }}</p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Balance Information -->
<div class="form-section">
    <div class="section-header">
        <i class="bi bi-wallet2"></i>
        <h2 class="section-title">Balance Information</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Balance Before</p>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">
                {{ currency($transaction->balance_before ?? 0) }}
            </h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Balance After</p>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">
                {{ currency($transaction->balance_after ?? 0) }}
            </h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Date & Time</p>
            <h3 style="margin: 0; font-size: 16px; font-weight: 600; color: #0f172a;">
                {{ $transaction->created_at->format('M d, Y H:i A') }}
            </h3>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div style="display: flex; gap: 12px; margin-top: 24px;">
    <a href="{{ route('admin.transactions.index') }}" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="bi bi-arrow-left"></i> Back to List
    </a>
</div>
@endsection
