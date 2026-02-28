@extends('layouts.admin')

@section('title', 'Withdrawal Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.withdrawals.index') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Withdrawals</span>
</a>

<div style="max-width: 900px;">
    <!-- Withdrawal Header -->
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
        <div style="display: flex; justify-content: space-between; align-items: start; gap: 24px;">
            <div>
                <h1 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 32px; font-weight: 700; color: #0f172a;">
                    Withdrawal Request
                </h1>
                <p style="margin: 0; color: #64748b; font-size: 14px;">
                    ID: #{{ str_pad($withdrawal->id, 6, '0', STR_PAD_LEFT) }}
                </p>
                <div style="margin-top: 16px;">
                    <span class="status-badge {{ strtolower($withdrawal->status ?? 'pending') }}">
                        {{ ucfirst($withdrawal->status ?? 'pending') }}
                    </span>
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Withdrawal Amount</div>
                <div style="font-family: 'Sora', sans-serif; font-size: 36px; font-weight: 700; color: #f59e0b; margin-bottom: 16px;">
                    {{ currency($withdrawal->amount) }}
                </div>
            </div>
        </div>
    </div>

    <!-- User & Payment Information -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 24px;">
        <!-- User Information -->
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6366f1; font-size: 18px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <h3 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: #0f172a;">User Information</h3>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Name</span>
                <span style="font-weight: 600; font-size: 14px; color: #0f172a;">{{ $withdrawal->user->name }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Email</span>
                <span style="font-weight: 600; font-size: 14px; color: #0f172a;">{{ $withdrawal->user->email }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Username</span>
                <span style="font-weight: 600; font-size: 14px; color: #0f172a;">@{{ $withdrawal->user->username }}</span>
            </div>
        </div>

        <!-- Payment Information -->
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 18px;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <h3 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: #0f172a;">Payment Method</h3>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Method</span>
                <span style="font-weight: 600; font-size: 14px; color: #0f172a;">{{ ucfirst($withdrawal->payment_method) }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Amount</span>
                <span style="font-weight: 700; font-size: 16px; color: #0f172a;">{{ currency($withdrawal->amount) }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Requested</span>
                <span style="font-weight: 600; font-size: 14px; color: #64748b;">{{ $withdrawal->created_at->format('M d, Y h:i A') }}</span>
            </div>
        </div>
    </div>

    <!-- Action Section -->
    @if($withdrawal->status === 'pending')
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(245, 158, 11, 0.1) 0%, rgba(249, 115, 22, 0.1) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #f59e0b; font-size: 18px;">
                <i class="bi bi-clock-history"></i>
            </div>
            <h3 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: #0f172a;">Actions</h3>
        </div>

        <div style="display: flex; gap: 12px;">
            <form action="{{ route('admin.withdrawals.update', $withdrawal->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="approved">
                <button type="submit" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                    <i class="bi bi-check-circle"></i>
                    <span>Approve Withdrawal</span>
                </button>
            </form>

            <form action="{{ route('admin.withdrawals.update', $withdrawal->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="rejected">
                <button type="submit" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #ef4444; border: 1.5px solid #ef4444; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    <i class="bi bi-x-circle"></i>
                    <span>Reject</span>
                </button>
            </form>
        </div>
    </div>
    @endif

    <!-- Back Button -->
    <div style="display: flex; gap: 12px; justify-content: flex-start;">
        <a href="{{ route('admin.withdrawals.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #6366f1; border: 1.5px solid #e2e8f0; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Withdrawals</span>
        </a>
    </div>
</div>
@endsection
