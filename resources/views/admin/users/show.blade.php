@extends('layouts.admin')

@section('title', 'User Details - ' . $user->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.users.index') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Users</span>
</a>

<!-- User Header -->
<div class="user-header">
    <div class="user-header-info">
        <div class="user-avatar-large">
            @if($user->avatar)
                <img src="{{ asset('public/' . $user->avatar) }}" alt="{{ $user->name }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: inherit;">
            @else
                {{ strtoupper(substr($user->name, 0, 1)) }}
            @endif
        </div>
        <div class="user-title">
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-username">@ {{ $user->username }}</div>
        </div>
    </div>
    <div class="user-actions">
        <a href="{{ route('admin.users.edit', $user->id) }}" class="action-btn">
            <i class="bi bi-pencil"></i>
            <span>Edit</span>
        </a>
        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="action-btn danger">
                <i class="bi bi-trash"></i>
                <span>Delete</span>
            </button>
        </form>
    </div>
</div>

<!-- Content Grid -->
<div class="content-grid">
    <!-- Personal Information -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-person-fill"></i>
                Personal Information
            </h3>
        </div>
        <div class="card-body">
            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Username</span>
                <span class="info-value">@ {{ $user->username }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone</span>
                <span class="info-value">{{ $user->phone ?? 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Member Since</span>
                <span class="info-value">{{ $user->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <!-- MLM Information -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="bi bi-diagram-3"></i>
                MLM Information
            </h3>
        </div>
        <div class="card-body">
            <div class="info-row">
                <span class="info-label">Package</span>
                <span class="badge-primary">
                    {{ $user->package ? $user->package->name : 'No Package' }}
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Package Amount</span>
                <span class="info-value">
                    @if($user->package)
                        {{ currency($user->package->amount) }}
                    @else
                        N/A
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Sponsor</span>
                <span class="info-value">
                    @if($user->sponsor)
                        {{ $user->sponsor->name }}
                    @else
                        Self/No Sponsor
                    @endif
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Position</span>
                <span class="info-value">
                    {{ $user->position ? ucfirst($user->position) : 'N/A' }}
                </span>
            </div>
            <div class="divider"></div>
            <div class="stats-row">
                <div class="stat-box">
                    <div class="stat-label">Left Leg</div>
                    <div class="stat-value">{{ $user->left_leg_count ?? 0 }}</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Right Leg</div>
                    <div class="stat-value">{{ $user->right_leg_count ?? 0 }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Financial Information -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-wallet2"></i>
            Financial Information
        </h3>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
            <div class="stat-box">
                <div class="stat-label">Wallet Balance</div>
                <div class="stat-value">{{ currency($user->wallet_balance ?? 0) }}</div>
            </div>
            <div class="stat-box" style="border-left-color: #10b981;">
                <div class="stat-label">Commission Balance</div>
                <div class="stat-value">{{ currency($user->commission_balance ?? 0) }}</div>
            </div>
            <div class="stat-box" style="border-left-color: #f59e0b;">
                <div class="stat-label">Personal Volume</div>
                <div class="stat-value">{{ currency($user->personal_volume ?? 0) }}</div>
            </div>
            <div class="stat-box" style="border-left-color: #6b7280;">
                <div class="stat-label">Total Business</div>
                <div class="stat-value">{{ currency(($user->left_business ?? 0) + ($user->right_business ?? 0)) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Address Information -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-geo-alt-fill"></i>
            Address Information
        </h3>
    </div>
    <div class="card-body">
        <div class="info-row">
            <span class="info-label">Street Address</span>
            <span class="info-value">{{ $user->address ?? 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">City</span>
            <span class="info-value">{{ $user->city ?? 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">State/Province</span>
            <span class="info-value">{{ $user->state ?? 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Country</span>
            <span class="info-value">{{ $user->country ?? 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Postal Code</span>
            <span class="info-value">{{ $user->postal_code ?? 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Date of Birth</span>
            <span class="info-value">{{ $user->date_of_birth ? $user->date_of_birth->format('M d, Y') : 'Not provided' }}</span>
        </div>
    </div>
</div>

<!-- Bank Details -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-bank2"></i>
            Bank Details
        </h3>
    </div>
    <div class="card-body">
        @if($user->bank_name || $user->bank_account_name || $user->bank_account_number)
            <div class="info-row">
                <span class="info-label">Bank Name</span>
                <span class="info-value">{{ $user->bank_name ?? 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Account Holder Name</span>
                <span class="info-value">{{ $user->bank_account_name ?? 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Account Number</span>
                <span class="info-value">{{ $user->bank_account_number ?? 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">SWIFT Code</span>
                <span class="info-value">{{ $user->bank_swift_code ?? 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">IBAN</span>
                <span class="info-value">{{ $user->bank_iban ?? 'Not provided' }}</span>
            </div>
        @else
            <p style="color: #6b7280; text-align: center; padding: 16px;">No bank details provided</p>
        @endif
    </div>
</div>

<!-- Cryptocurrency Details -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-coin"></i>
            Cryptocurrency Details
        </h3>
    </div>
    <div class="card-body">
        @if($user->crypto_type || $user->crypto_wallet_address)
            <div class="info-row">
                <span class="info-label">Cryptocurrency Type</span>
                <span class="info-value">{{ $user->crypto_type ? strtoupper($user->crypto_type) : 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Network</span>
                <span class="info-value">{{ $user->crypto_network ? ucfirst(str_replace('_', ' ', $user->crypto_network)) : 'Not provided' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Wallet Address</span>
                <span class="info-value" style="word-break: break-all;">
                    {{ $user->crypto_wallet_address ?? 'Not provided' }}
                </span>
            </div>
        @else
            <p style="color: #6b7280; text-align: center; padding: 16px;">No cryptocurrency details provided</p>
        @endif
    </div>
</div>

<!-- KYC Information -->
<div class="card mt-4">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-file-check"></i>
            KYC Information
        </h3>
    </div>
    <div class="card-body">
        <div class="info-row">
            <span class="info-label">KYC Status</span>
            <span class="status-badge @switch($user->kyc_status)
                @case('verified') verified @break
                @case('rejected') rejected @break
                @default pending @endswitch">
                {{ $user->kyc_status ? ucfirst($user->kyc_status) : 'Pending' }}
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">ID Type</span>
            <span class="info-value">{{ $user->id_type ? ucfirst(str_replace('_', ' ', $user->id_type)) : 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">ID Number</span>
            <span class="info-value">{{ $user->id_number ?? 'Not provided' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">KYC Submitted At</span>
            <span class="info-value">{{ $user->kyc_submitted_at ? $user->kyc_submitted_at->format('M d, Y H:i A') : 'Not submitted' }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">KYC Verified At</span>
            <span class="info-value">{{ $user->kyc_verified_at ? $user->kyc_verified_at->format('M d, Y H:i A') : 'Not verified' }}</span>
        </div>
        @if($user->kyc_front_image || $user->id_front_image)
            <div class="info-row">
                <span class="info-label">ID Image</span>
                <span class="info-value">
                    @if($user->id_front_image)
                        <a href="{{ Storage::url($user->id_front_image) }}" target="_blank" class="link-primary">
                            <i class="bi bi-image"></i> View Image
                        </a>
                    @else
                        Not provided
                    @endif
                </span>
            </div>
        @endif
       
      
    </div>
</div>
@endsection
