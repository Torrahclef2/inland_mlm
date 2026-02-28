@extends('layouts.user')

@section('title', 'Profile & KYC')
@section('page-title', 'Profile Settings')

@section('content')
<div class="row">
    <!-- Left Column - Profile Card -->
    <div class="col-lg-4 mb-4">
        <div class="card profile-card">
            <div class="card-body text-center">
                <div class="profile-avatar-wrapper">
                    @if($user->avatar)
                        <img src="{{ asset('public/'.$user->avatar) }}" alt="Profile" class="profile-avatar" id="avatarPreview">
                    @else
                        <div class="profile-avatar-placeholder" id="avatarPreview">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                    <label for="avatarInput" class="avatar-upload-btn" title="Change profile picture">
                        <i class="bi bi-camera-fill"></i>
                    </label>
                </div>
                
                <h4 class="mt-3 mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-2"><span>@</span>{{ $user->username }}</p>
                
                <!-- KYC Status Badge -->
                @if($user->kyc_status === 'verified')
                    <span class="badge bg-success"><i class="bi bi-patch-check-fill me-1"></i>KYC Verified</span>
                @elseif($user->kyc_status === 'pending')
                    <span class="badge bg-warning"><i class="bi bi-clock-fill me-1"></i>KYC Pending</span>
                @elseif($user->kyc_status === 'rejected')
                    <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>KYC Rejected</span>
                @else
                    <span class="badge bg-secondary"><i class="bi bi-shield-exclamation me-1"></i>KYC Required</span>
                @endif
                
                <div class="profile-stats mt-4">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="stat-item">
                                <h5>{{ currency($user->commission_balance) }}</h5>
                                <small class="text-muted">Commission</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item">
                                <h5>{{ currency($user->wallet_balance) }}</h5>
                                <small class="text-muted">Wallet</small>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('user.profile.avatar') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                    @csrf
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;" onchange="previewAndSubmitAvatar(this)">
                </form>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Account Information</h6>
            </div>
            <div class="card-body">
                <div class="info-item">
                    <span class="label">Member Since:</span>
                    <span class="value">{{ $user->created_at->format('M d, Y') }}</span>
                </div>
                @if($user->package)
                <div class="info-item">
                    <span class="label">Package:</span>
                    <span class="value">{{ $user->package->name }}</span>
                </div>
                @endif
                <div class="info-item">
                    <span class="label">Personal Volume:</span>
                    <span class="value">{{ number_format($user->personal_volume, 0) }} BV</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Tabbed Settings -->
    <div class="col-lg-8">
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Tabs Navigation -->
        <ul class="nav nav-pills mb-4" id="profileTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="personal-tab" data-bs-toggle="pill" data-bs-target="#personal" type="button">
                    <i class="bi bi-person"></i> Personal Info
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="kyc-tab" data-bs-toggle="pill" data-bs-target="#kyc" type="button">
                    <i class="bi bi-shield-check"></i> KYC Verification
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="bank-tab" data-bs-toggle="pill" data-bs-target="#bank" type="button">
                    <i class="bi bi-bank"></i> Bank Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="crypto-tab" data-bs-toggle="pill" data-bs-target="#crypto" type="button">
                    <i class="bi bi-currency-bitcoin"></i> Crypto
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="security-tab" data-bs-toggle="pill" data-bs-target="#security" type="button">
                    <i class="bi bi-lock"></i> Security
                </button>
            </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content">
            <!-- Personal Information Tab -->
            <div class="tab-pane fade show active" id="personal" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.profile.update') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                    @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                                    @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="{{ $user->username }}" disabled>
                                    <small class="text-muted">Username cannot be changed</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                                    @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Update Profile
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- KYC Verification Tab -->
            <div class="tab-pane fade" id="kyc" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Identity Verification (KYC)</h5>
                    </div>
                    <div class="card-body">
                        @if($user->kyc_status === 'verified')
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Your identity has been verified on {{ $user->kyc_verified_at ? \Carbon\Carbon::parse($user->kyc_verified_at)->format('M d, Y h:i A') : 'N/A' }}
                            </div>
                        @elseif($user->kyc_status === 'rejected')
                            <div class="alert alert-danger">
                                <i class="bi bi-x-circle-fill me-2"></i>
                                Your KYC was rejected. Reason: {{ $user->kyc_rejection_reason }}. Please update and resubmit.
                            </div>
                        @elseif($user->kyc_status === 'pending')
                            <div class="alert alert-warning">
                                <i class="bi bi-clock-fill me-2"></i>
                                Your KYC is pending admin verification. Submitted on {{ $user->kyc_submitted_at ? \Carbon\Carbon::parse($user->kyc_submitted_at)->format('M d, Y h:i A') : 'N/A' }}
                            </div>
                        @endif

                        <form action="{{ route('user.profile.kyc') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row g-3 mb-4">
                                <!-- ID Type -->
                                <div class="col-md-6">
                                    <label class="form-label">ID Type <span class="text-danger">*</span></label>
                                    <select name="id_type" class="form-select" required>
                                        <option value="">Select ID Type</option>
                                        <option value="passport" {{ old('id_type', $user->id_type) === 'passport' ? 'selected' : '' }}>Passport</option>
                                        <option value="national_id" {{ old('id_type', $user->id_type) === 'national_id' ? 'selected' : '' }}>National ID Card</option>
                                        <option value="drivers_license" {{ old('id_type', $user->id_type) === 'drivers_license' ? 'selected' : '' }}>Driver's License</option>
                                    </select>
                                    @error('id_type')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- ID Number -->
                                <div class="col-md-6">
                                    <label class="form-label">ID Number <span class="text-danger">*</span></label>
                                    <input type="text" name="id_number" class="form-control" value="{{ old('id_number', $user->id_number) }}" required>
                                    @error('id_number')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- ID Front Image -->
                                <div class="col-12">
                                    <label class="form-label">ID Image <span class="text-danger">*</span></label>
                                    <input type="file" name="id_front_image" class="form-control" accept="image/*">
                                    @if($user->id_front_image)
                                        <div class="mt-2">
                                            <a href="{{ asset('public/' . $user->id_front_image) }}" target="_blank" class="small text-primary">
                                                <i class="bi bi-image"></i> View Current Image
                                            </a>
                                        </div>
                                    @endif
                                    @error('id_front_image')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Date of Birth -->
                                <div class="col-md-6">
                                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $user->date_of_birth) }}" required>
                                    @error('date_of_birth')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Country -->
                                <div class="col-md-6">
                                    <label class="form-label">Country <span class="text-danger">*</span></label>
                                    <select name="country" id="countrySelect" class="form-select" required>
                                        <option value="">Select Country</option>
                                    </select>
                                    @error('country')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- State/Province -->
                                <div class="col-md-6">
                                    <label class="form-label">State/Province <span class="text-danger">*</span></label>
                                    <input type="text" name="state" class="form-control" value="{{ old('state', $user->state) }}" required>
                                    @error('state')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- City -->
                                <div class="col-md-6">
                                    <label class="form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control" value="{{ old('city', $user->city) }}" required>
                                    @error('city')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Postal Code (Optional) -->
                                <div class="col-md-6">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $user->postal_code) }}">
                                    @error('postal_code')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>

                                <!-- Full Address -->
                                <div class="col-12">
                                    <label class="form-label">Full Address <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="3" required placeholder="Enter your complete address">{{ old('address', $user->address) }}</textarea>
                                    @error('address')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success" {{ $user->kyc_status === 'verified' ? 'disabled' : '' }}>
                                    <i class="bi bi-shield-check me-2"></i>{{ $user->kyc_status === 'verified' ? 'Verified' : 'Submit KYC' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bank Details Tab -->
            <div class="tab-pane fade" id="bank" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bank me-2"></i>Bank Account Details</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Add your bank account for withdrawal payments</p>
                        <form action="{{ route('user.profile.bank') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Bank Name *</label>
                                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $user->bank_name) }}" required>
                                    @error('bank_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Account Holder Name *</label>
                                    <input type="text" name="bank_account_name" class="form-control" value="{{ old('bank_account_name', $user->bank_account_name) }}" required>
                                    @error('bank_account_name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Account Number *</label>
                                    <input type="text" name="bank_account_number" class="form-control" value="{{ old('bank_account_number', $user->bank_account_number) }}" required>
                                    @error('bank_account_number')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">SWIFT/BIC Code</label>
                                    <input type="text" name="bank_swift_code" class="form-control" value="{{ old('bank_swift_code', $user->bank_swift_code) }}">
                                    @error('bank_swift_code')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">IBAN (if applicable)</label>
                                    <input type="text" name="bank_iban" class="form-control" value="{{ old('bank_iban', $user->bank_iban) }}">
                                    @error('bank_iban')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Save Bank Details
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Crypto Payout Tab -->
            <div class="tab-pane fade" id="crypto" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-currency-bitcoin me-2"></i>Cryptocurrency Payout</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Configure crypto wallet for receiving payouts</p>
                        <form action="{{ route('user.profile.crypto') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Crypto Currency *</label>
                                    <select name="crypto_type" class="form-select" required>
                                        <option value="">Select Cryptocurrency</option>
                                        <option value="BTC" {{ old('crypto_type', $user->crypto_type) === 'BTC' ? 'selected' : '' }}>Bitcoin (BTC)</option>
                                        <option value="ETH" {{ old('crypto_type', $user->crypto_type) === 'ETH' ? 'selected' : '' }}>Ethereum (ETH)</option>
                                        <option value="USDT" {{ old('crypto_type', $user->crypto_type) === 'USDT' ? 'selected' : '' }}>Tether (USDT)</option>
                                        <option value="BNB" {{ old('crypto_type', $user->crypto_type) === 'BNB' ? 'selected' : '' }}>Binance Coin (BNB)</option>
                                        <option value="TRX" {{ old('crypto_type', $user->crypto_type) === 'TRX' ? 'selected' : '' }}>Tron (TRX)</option>
                                        <option value="BUSD" {{ old('crypto_type', $user->crypto_type) === 'BUSD' ? 'selected' : '' }}>Binance USD (BUSD)</option>
                                    </select>
                                    @error('crypto_type')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Network *</label>
                                    <select name="crypto_network" class="form-select" required>
                                        <option value="">Select Network</option>
                                        <option value="Bitcoin" {{ old('crypto_network', $user->crypto_network) === 'Bitcoin' ? 'selected' : '' }}>Bitcoin Network</option>
                                        <option value="Ethereum" {{ old('crypto_network', $user->crypto_network) === 'Ethereum' ? 'selected' : '' }}>Ethereum (ERC20)</option>
                                        <option value="Tron" {{ old('crypto_network', $user->crypto_network) === 'Tron' ? 'selected' : '' }}>Tron (TRC20)</option>
                                        <option value="BSC" {{ old('crypto_network', $user->crypto_network) === 'BSC' ? 'selected' : '' }}>Binance Smart Chain (BEP20)</option>
                                        <option value="Polygon" {{ old('crypto_network', $user->crypto_network) === 'Polygon' ? 'selected' : '' }}>Polygon (MATIC)</option>
                                    </select>
                                    @error('crypto_network')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Wallet Address *</label>
                                    <input type="text" name="crypto_wallet_address" class="form-control" value="{{ old('crypto_wallet_address', $user->crypto_wallet_address) }}" required placeholder="Enter your wallet address">
                                    @error('crypto_wallet_address')<div class="text-danger small">{{ $message }}</div>@enderror
                                    <small class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Double-check your wallet address. Funds sent to wrong address cannot be recovered!</small>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i>Save Crypto Details
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Security Tab -->
            <div class="tab-pane fade" id="security" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-lock me-2"></i>Security Settings</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="mb-3">Change Password</h6>
                        <form action="{{ route('user.profile.password') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                    @error('current_password')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                    @error('new_password')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="new_password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-warning">
                                    <i class="bi bi-key me-2"></i>Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.profile-card {
    border: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border-radius: 12px;
}

.profile-avatar-wrapper {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto;
}

.profile-avatar {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #667EEA;
}

.profile-avatar-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
    font-weight: 700;
}

.avatar-upload-btn {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #667EEA;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.avatar-upload-btn:hover {
    background: #764BA2;
    transform: scale(1.1);
}

.profile-stats {
    padding-top: 1rem;
    border-top: 1px solid #E2E8F0;
}

.stat-item h5 {
    color: #667EEA;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid #F1F5F9;
}

.info-item .label {
    color: #64748B;
    font-size: 0.875rem;
}

.info-item .value {
    font-weight: 600;
    color: #0F172A;
}

.nav-pills .nav-link {
    border-radius: 8px;
    color: #64748B;
    font-weight: 500;
    padding: 0.75rem 1.25rem;
    transition: all 0.3s;
}

.nav-pills .nav-link:hover {
    background: #F8FAFC;
    color: #667EEA;
}

.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    color: white;
}

.nav-pills .nav-link i {
    margin-right: 0.5rem;
}

.card {
    border: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border-radius: 12px;
}

.card-header {
    background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%);
    border-bottom: 2px solid #E2E8F0;
    padding: 1.25rem 1.5rem;
    border-radius: 12px 12px 0 0 !important;
}

.form-label {
    font-weight: 600;
    color: #0F172A;
    margin-bottom: 0.5rem;
}

.form-control, .form-select {
    border: 2px solid #E2E8F0;
    border-radius: 8px;
    padding: 0.625rem 0.875rem;
    transition: all 0.3s;
}

.form-control:focus, .form-select:focus {
    border-color: #667EEA;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn {
    border-radius: 8px;
    padding: 0.625rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-primary {
    background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
}

@media (max-width: 768px) {
    .nav-pills {
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    
    .nav-pills .nav-link {
        white-space: nowrap;
    }
}
</style>
@endpush

@push('scripts')
<script>
function previewAndSubmitAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                preview.outerHTML = '<img src="' + e.target.result + '" alt="Profile" class="profile-avatar" id="avatarPreview">';
            }
        }
        reader.readAsDataURL(input.files[0]);
        
        // Auto-submit form
        document.getElementById('avatarForm').submit();
    }
}

// Load countries from local JSON file
document.addEventListener('DOMContentLoaded', function() {
    const countrySelect = document.getElementById('countrySelect');
    const currentCountry = "{{ old('country', $user->country) }}";
    
    fetch("{{ asset('js/countries.json') }}")
        .then(response => response.json())
        .then(countries => {
            countries.forEach(country => {
                const option = document.createElement('option');
                option.value = country.name;
                option.textContent = country.name;
                if (country.name === currentCountry) {
                    option.selected = true;
                }
                countrySelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Error loading countries:', error);
            // Fallback: add a few common countries
            const fallbackCountries = ['United States', 'United Kingdom', 'Canada', 'Australia', 'India', 'Nigeria', 'South Africa', 'Germany', 'France', 'Japan', 'China', 'Brazil'];
            fallbackCountries.forEach(country => {
                const option = document.createElement('option');
                option.value = country;
                option.textContent = country;
                if (country === currentCountry) {
                    option.selected = true;
                }
                countrySelect.appendChild(option);
            });
        });
});
</script>
@endpush
@endsection
