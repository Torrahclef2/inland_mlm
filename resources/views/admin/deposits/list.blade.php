@extends('layouts.admin')

@section('title', 'Deposit History')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge-completed {
        background: #d1fae5;
        color: #065f46;
    }
    
    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }
    
    .badge-failed {
        background: #fee2e2;
        color: #7f1d1d;
    }
</style>
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Deposit History
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">View all user deposits and payment history</p>
</div>

<!-- Quick Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin: 24px 0;">
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Deposits</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #0f172a;">{{ $totalDeposits ?? 0 }}</h3>
    </div>

    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Deposited</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #10b981;">{{ currency($totalAmount ?? 0) }}</h3>
    </div>

    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Completed</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #10b981;">{{ $completedCount ?? 0 }}</h3>
    </div>

    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
        <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Pending</p>
        <h3 style="margin: 0; font-size: 24px; font-weight: 700; color: #f59e0b;">{{ $pendingCount ?? 0 }}</h3>
    </div>
</div>

<!-- Filters -->
<div style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px;">
    <form method="GET" action="{{ route('admin.deposits.list') }}" style="display: flex; gap: 12px; flex-wrap: wrap; width: 100%;">
        <input type="text" name="search" placeholder="Search by user, email..." value="{{ request('search') }}" style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px; flex: 1; min-width: 200px;">
        
        <select name="status" style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
            <option value="">All Status</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>

        <select name="method" style="padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 13px;">
            <option value="">All Methods</option>
            <option value="bank_transfer" {{ request('method') === 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
            <option value="credit_card" {{ request('method') === 'credit_card' ? 'selected' : '' }}>Credit Card</option>
            <option value="wallet" {{ request('method') === 'wallet' ? 'selected' : '' }}>Wallet</option>
            <option value="crypto" {{ request('method') === 'crypto' ? 'selected' : '' }}>Crypto</option>
        </select>

        <button type="submit" class="btn-primary" style="padding: 8px 16px; font-size: 13px;">
            <i class="bi bi-search"></i> Filter
        </button>

        @if(request('search') || request('status') || request('method'))
        <a href="{{ route('admin.deposits.list') }}" class="btn-primary" style="padding: 8px 16px; font-size: 13px; background: #6b7280; text-decoration: none;">
            <i class="bi bi-x-lg"></i> Clear
        </a>
        @endif
    </form>
</div>

<!-- Deposits Table -->
<div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
    @if($deposits && count($deposits) > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Date</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">User</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Method</th>
                    <th style="padding: 12px 16px; text-align: right; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Amount</th>
                    <th style="padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                    <th style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Reference</th>
                    <th style="padding: 12px 16px; text-align: center; font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deposits as $deposit)
                <tr style="border-bottom: 1px solid #e2e8f0; transition: all 0.2s ease;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
                    <td style="padding: 12px 16px; font-size: 13px; color: #0f172a;">
                        {{ $deposit->created_at->format('M d, Y') }}<br>
                        <span style="color: #64748b; font-size: 12px;">{{ $deposit->created_at->format('H:i A') }}</span>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px;">
                        <div style="font-weight: 600; color: #0f172a;">{{ $deposit->user->name ?? 'N/A' }}</div>
                        <div style="color: #64748b; font-size: 12px;">{{ $deposit->user->email ?? '' }}</div>
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px; color: #0f172a;">
                        {{ $deposit->payment_method ? ucfirst(str_replace('_', ' ', $deposit->payment_method)) : 'N/A' }}
                    </td>
                    <td style="padding: 12px 16px; text-align: right; font-size: 13px; font-weight: 600; color: #10b981;">
                        +{{ currency($deposit->amount) }}
                    </td>
                    <td style="padding: 12px 16px; font-size: 13px;">
                        <span class="status-badge badge-{{ strtolower($deposit->status) }}">
                            {{ ucfirst($deposit->status) }}
                        </span>
                    </td>
                    <td style="padding: 12px 16px; text-align: center; font-size: 12px; color: #64748b; font-family: 'Courier New', monospace;">
                        {{ $deposit->reference ?? 'N/A' }}
                    </td>
                    <td style="padding: 12px 16px; text-align: center;">
                        <a href="{{ route('admin.deposits.show', $deposit->id) }}" class="btn-primary" style="padding: 6px 12px; font-size: 12px; text-decoration: none; display: inline-block;">
                            <i class="bi bi-eye"></i> View
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if(method_exists($deposits, 'links'))
        <div style="padding: 16px; border-top: 1px solid #e2e8f0;">
            {{ $deposits->links() }}
        </div>
        @endif
    @else
        <div style="text-align: center; padding: 40px 20px;">
            <i class="bi bi-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 16px;"></i>
            <p style="color: #64748b; margin: 0;">No deposits found in the system.</p>
        </div>
    @endif
</div>
@endsection
