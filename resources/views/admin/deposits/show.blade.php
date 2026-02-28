@extends('layouts.admin')

@section('title', 'Deposit Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div>
    <a href="{{ route('admin.deposits.requests') }}" style="display: inline-flex; align-items: center; gap: 8px; color: #6366f1; text-decoration: none; margin-bottom: 16px; font-size: 14px;">
        <i class="bi bi-arrow-left"></i> Back to Deposits
    </a>
    
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Deposit Details
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">Review complete deposit information</p>
</div>

<!-- Deposit Header -->
<div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; margin: 24px 0;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px; align-items: start;">
        <div>
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Deposit Amount</p>
            <h1 style="margin: 0; font-size: 36px; font-weight: 700; color: #10b981;">
                +{{ currency($deposit->amount) }}
            </h1>
        </div>
        <div style="text-align: right;">
            <p style="margin: 0 0 12px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Status</p>
            <span style="display: inline-block; padding: 8px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; 
                @if($deposit->status === 'completed' || $deposit->status === 'approved')
                    background: #d1fae5; color: #065f46;
                @elseif($deposit->status === 'pending')
                    background: #fef3c7; color: #92400e;
                @else
                    background: #fee2e2; color: #7f1d1d;
                @endif
            ">
                {{ ucfirst($deposit->status) }}
            </span>
        </div>
    </div>
</div>

<!-- Deposit Details Grid -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 24px;">
    <!-- User Information -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-person"></i>
            <h2 class="section-title">User Information</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            @if($deposit->user && $deposit->user_id)
                <div style="margin-bottom: 16px;">
                    <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Full Name</p>
                    <p style="margin: 0; color: #0f172a; font-size: 14px; font-weight: 600;">{{ $deposit->user->name }}</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Email Address</p>
                    <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ $deposit->user->email }}</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Phone Number</p>
                    <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ $deposit->user->phone ?? 'Not provided' }}</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">User ID</p>
                    <p style="margin: 0; color: #0f172a; font-size: 14px; font-family: 'Courier New', monospace;">#{{ $deposit->user_id }}</p>
                </div>
                <a href="{{ route('admin.users.show', $deposit->user_id) }}" class="btn-primary" style="text-decoration: none; display: inline-block; margin-top: 8px;">
                    <i class="bi bi-person-circle"></i> View User Profile
                </a>
            @else
                <div style="background: #fee2e2; border: 1px solid #fecaca; border-radius: 6px; padding: 12px; color: #7f1d1d;">
                    <i class="bi bi-exclamation-triangle"></i> User information not available
                    @if($deposit->user_id)
                    <p style="margin: 8px 0 0 0; font-size: 12px;">User ID: #{{ $deposit->user_id }}</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Deposit Information -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-arrow-down-circle"></i>
            <h2 class="section-title">Deposit Information</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Transaction ID</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px; font-family: 'Courier New', monospace; font-weight: 600;">#{{ $deposit->id }}</p>
            </div>
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Payment Method</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px; text-transform: capitalize;">
                    <i class="bi bi-wallet2" style="margin-right: 6px;"></i>
                    {{ $deposit->payment_method ? ucfirst(str_replace('_', ' ', $deposit->payment_method)) : 'Not specified' }}
                </p>
            </div>
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Deposit Date</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">
                    <i class="bi bi-calendar-event" style="margin-right: 6px;"></i>
                    {{ $deposit->created_at ? $deposit->created_at->format('M d, Y @ h:i A') : 'Not available' }}
                </p>
            </div>
            <div style="margin-bottom: 0;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Last Updated</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">{{ $deposit->updated_at ? $deposit->updated_at->format('M d, Y @ h:i A') : 'Not available' }}</p>
            </div>
        </div>
    </div>

    <!-- Deposit Amount Details -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-cash-coin"></i>
            <h2 class="section-title">Amount Details</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Deposit Amount</p>
                <p style="margin: 0; color: #10b981; font-size: 18px; font-weight: 700;">+{{ currency($deposit->amount) }}</p>
            </div>
            <div style="margin-bottom: 16px;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Balance Before</p>
                <p style="margin: 0; color: #0f172a; font-size: 14px;">
                    {{ currency($deposit->balance_before ?? 0) }}
                </p>
            </div>
            <div style="margin-bottom: 0; padding-top: 12px; border-top: 1px solid #e2e8f0;">
                <p style="margin: 0 0 4px 0; color: #64748b; font-size: 12px; font-weight: 600;">Balance After</p>
                <p style="margin: 0; color: #10b981; font-size: 18px; font-weight: 700;">
                    {{ currency($deposit->balance_after ?? 0) }}
                </p>
            </div>
        </div>
    </div>

    <!-- Description -->
    @if($deposit->description)
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-info-circle"></i>
            <h2 class="section-title">Description</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0; color: #0f172a; font-size: 14px; line-height: 1.6;">
                {{ $deposit->description }}
            </p>
        </div>
    </div>
    @endif

    <!-- Payment Proof (for manual payment methods) -->
    @if($deposit->payment_proof)
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-file-earmark-image"></i>
            <h2 class="section-title">Payment Proof</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            @php
                $fileExt = strtolower(pathinfo($deposit->payment_proof, PATHINFO_EXTENSION));
                $isPDF = $fileExt === 'pdf';
                $isImage = in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif']);
            @endphp
            
            @if($isImage)
                <img src="{{ asset('public/storage/' . $deposit->payment_proof) }}" alt="Payment Proof" style="max-width: 100%; max-height: 400px; border-radius: 6px;">
            @elseif($isPDF)
                <div style="padding: 40px; text-align: center; background: #f1f5f9; border-radius: 6px;">
                    <i class="bi bi-file-pdf" style="font-size: 3rem; color: #ef4444; margin-bottom: 12px;"></i>
                    <p style="margin: 12px 0 0 0; color: #0f172a; font-weight: 600;">
                        <a href="{{ asset('public/storage/' . $deposit->payment_proof) }}" target="_blank" style="color: #3b82f6; text-decoration: none;">
                            Download Payment Proof (PDF)
                        </a>
                    </p>
                </div>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- Action Buttons -->
<div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;">
    @if($deposit->status === 'pending')
        <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-start;">
            <!-- Approve Button -->
            <form method="POST" action="{{ route('admin.deposits.approve', $deposit->id) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-primary" style="border: none; cursor: pointer; padding: 8px 16px; border-radius: 6px;">
                    <i class="bi bi-check-circle"></i> Approve Deposit
                </button>
            </form>

            <!-- Reject Button with Modal -->
            <button type="button" class="btn-danger" style="border: none; cursor: pointer; padding: 8px 16px; border-radius: 6px; background: #ef4444; color: white; display: inline-flex; align-items: center; gap: 6px;" onclick="document.getElementById('rejectModal').style.display = 'block';">
                <i class="bi bi-x-circle"></i> Reject Deposit
            </button>
        </div>

        <!-- Rejection Modal -->
        <div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
            <div style="background: white; border-radius: 8px; padding: 24px; max-width: 500px; width: 90%;">
                <h3 style="margin: 0 0 16px 0; color: #0f172a; font-size: 18px; font-weight: 700;">Reject Deposit</h3>
                <p style="margin: 0 0 16px 0; color: #64748b; font-size: 14px;">Please provide a reason for rejecting this deposit. The user will be notified.</p>

                <form method="POST" action="{{ route('admin.deposits.reject', $deposit->id) }}">
                    @csrf
                    <textarea name="reason" style="width: 100%; height: 120px; padding: 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-family: inherit; font-size: 14px; margin-bottom: 16px;" placeholder="Enter reason for rejection..." required></textarea>

                    <div style="display: flex; gap: 12px;">
                        <button type="submit" class="btn-danger" style="border: none; cursor: pointer; padding: 8px 16px; border-radius: 6px; background: #ef4444; color: white;">
                            Confirm Rejection
                        </button>
                        <button type="button" style="border: 1px solid #e2e8f0; cursor: pointer; padding: 8px 16px; border-radius: 6px; background: white; color: #0f172a;" onclick="document.getElementById('rejectModal').style.display = 'none';">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px; color: #15803d; display: inline-flex; align-items: center; gap: 8px;">
            <i class="bi bi-lock"></i> This deposit is {{ $deposit->status }} and cannot be modified
        </div>
    @endif
    
    <div style="margin-top: 16px;">
        <a href="{{ route('admin.deposits.requests') }}" class="btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border: 1px solid #e2e8f0; border-radius: 6px; color: #0f172a;">
            <i class="bi bi-arrow-left"></i> Back to Deposits
        </a>
    </div>
</div>

@endsection
