@extends('layouts.admin')

@section('title', 'Transaction Log')

@push('styles')
<link rel="stylesheet" href="{{ asset('asset/css/admin_custom.css') }}">
<style>
    .transaction-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge-credit {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-debit {
        background: #fee2e2;
        color: #7f1d1d;
    }
    
    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-failed {
        background: #fee2e2;
        color: #7f1d1d;
    }
    
    .amount-positive {
        color: #10b981;
        font-weight: 600;
    }
    
    .amount-negative {
        color: #ef4444;
        font-weight: 600;
    }
    
    .filter-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    
    .filter-input {
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
    }
</style>
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Transaction Log
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">View and manage all system transactions</p>
</div>

<!-- Quick Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 24px 0;">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Transactions</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #0f172a;">{{ $total ?? 0 }}</h3>
    </div>

    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Credits</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #10b981;">+{{ currency($totalCredits ?? 0) }}</h3>
    </div>

    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Debits</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #ef4444;">-{{ currency($totalDebits ?? 0) }}</h3>
    </div>

    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Pending</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #f59e0b;">{{ $pending ?? 0 }}</h3>
    </div>
</div>

<!-- Filters -->
<div class="filter-group">
    <form method="GET" action="{{ route('admin.transactions.index') }}" style="display: flex; gap: 12px; flex-wrap: wrap; width: 100%;">
        <input type="text" name="search" class="filter-input" placeholder="Search by user, reference..." value="{{ request('search') }}" style="flex: 1; min-width: 200px;">
        
        <select name="type" class="filter-input">
            <option value="">All Types</option>
            <option value="credit" {{ request('type') === 'credit' ? 'selected' : '' }}>Credit</option>
            <option value="debit" {{ request('type') === 'debit' ? 'selected' : '' }}>Debit</option>
        </select>

        <select name="status" class="filter-input">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>

        <button type="submit" class="btn-primary" style="padding: 8px 16px; font-size: 13px;">
            <i class="bi bi-search"></i> Filter
        </button>

        @if(request('search') || request('type') || request('status'))
        <a href="{{ route('admin.transactions.index') }}" class="btn-primary" style="padding: 8px 16px; font-size: 13px; background: #6b7280; text-decoration: none;">
            <i class="bi bi-x-lg"></i> Clear
        </a>
        @endif
    </form>
</div>

<!-- Transactions Table -->
<div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
    @if($transactions && count($transactions) > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Date</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">User</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Type</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Description</th>
                    <th style="padding: 12px 16px; text-align: right; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Amount</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                    <th style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                    <td style="padding: 12px 16px; font-size: 13px; color: #0f172a;">
                        {{ $transaction->created_at->format('M d, Y') }}<br>
                        <span style="color: #64748b; font-size: 12px;">{{ $transaction->created_at->format('H:i A') }}</span>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px;">
                        <div style="font-weight: 600; color: #0f172a;">{{ $transaction->user->name ?? 'N/A' }}</div>
                        <div style="color: #64748b; font-size: 12px;">{{ $transaction->user->email ?? '' }}</div>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px;">
                        <span class="transaction-badge {{ $transaction->type === 'credit' ? 'badge-credit' : 'badge-debit' }}">
                            {{ ucfirst($transaction->type) }}
                        </span>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px; color: #64748b;">
                        {{ $transaction->description ?? $transaction->transaction_type ?? 'N/A' }}
                        @if($transaction->reference)
                        <br><span style="font-size: 11px; color: #94a3b8;">Ref: {{ $transaction->reference }}</span>
                        @endif
                    </td>
                    <td style="padding: 12px 16px; text-align: right; font-size: 13px;">
                        <span class="{{ strtolower($transaction->transaction_type) === 'deposit' ? 'amount-positive' : 'amount-negative' }}">
                            {{ strtolower($transaction->transaction_type) === 'deposit' ? '+' : '-' }}{{ currency(abs($transaction->amount)) }}
                        </span>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px;">
                        <span class="transaction-badge badge-{{ strtolower($transaction->status) }}">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                    <td style="padding: 12px 16px; text-align: center;">
                        <a href="{{ route('admin.transactions.show', $transaction->id) }}" class="btn-primary" style="padding: 6px 12px; font-size: 12px; text-decoration: none; display: inline-block;">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        @if(method_exists($transactions, 'links'))
        <div style="padding: 16px; border-top: 1px solid #e2e8f0;">
            {{ $transactions->links() }}
        </div>
        @endif
    @else
        <div style="text-align: center; padding: 40px 20px;">
            <i class="bi bi-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 16px;"></i>
            <p style="color: #64748b; margin: 0;">No transactions found. Start making transactions to see them here.</p>
        </div>
    @endif
</div>
@endsection
