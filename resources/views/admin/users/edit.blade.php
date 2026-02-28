@extends('layouts.admin')

@section('title', 'Edit User - ' . $user->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.users.show', $user->id) }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to User</span>
</a>

<div class="edit-container">
    <div class="edit-header">
        <div>
            <h1 class="edit-title">Edit User</h1>
            <p class="edit-subtitle">Update user information and settings</p>
        </div>
    </div>

    @if ($errors->any())
    <div class="admin-alert error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div class="admin-alert-text">
            <strong>Please fix the following errors:</strong>
            <ul style="margin-top: 8px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="edit-form">
        @csrf
        @method('PUT')

        <!-- Personal Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-person-fill"></i>
                <h2 class="section-title">Personal Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name *</label>
                    <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" 
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input type="email" id="email" name="email" class="form-input @error('email') is-invalid @enderror" 
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="username" class="form-label">Username *</label>
                    <input type="text" id="username" name="username" class="form-input @error('username') is-invalid @enderror" 
                           value="{{ old('username', $user->username) }}" readonly>
                    <small class="form-helper">Username cannot be changed</small>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" id="phone" name="phone" class="form-input @error('phone') is-invalid @enderror" 
                           value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- MLM Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-diagram-3"></i>
                <h2 class="section-title">MLM Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="package_id" class="form-label">Package</label>
                    <select id="package_id" name="package_id" class="form-input @error('package_id') is-invalid @enderror">
                        <option value="">-- No Package --</option>
                        @foreach($packages as $package)
                        <option value="{{ $package->id }}" {{ old('package_id', $user->package_id) == $package->id ? 'selected' : '' }}>
                            {{ $package->name }} - {{ currency($package->price) }}
                        </option>
                        @endforeach
                    </select>
                    @error('package_id')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="sponsor_id" class="form-label">Sponsor</label>
                    <input type="text" class="form-input" value="{{ $user->sponsor ? $user->sponsor->name . ' (@' . $user->sponsor->username . ')' : 'Self/No Sponsor' }}" readonly>
                    <small class="form-helper">Sponsor cannot be changed after registration</small>
                </div>

                <div class="form-group">
                    <label for="position" class="form-label">Position in Tree</label>
                    <input type="text" class="form-input" value="{{ $user->position ? ucfirst($user->position) : 'N/A' }}" readonly>
                    <small class="form-helper">Position cannot be changed</small>
                </div>
            </div>
        </div>

        <!-- Account Status -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-shield-check"></i>
                <h2 class="section-title">Account Status</h2>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                           {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    <span class="checkbox-label">Active</span>
                    <small class="form-helper" style="display: block; margin-top: 6px;">Enable or disable this user account</small>
                </label>
            </div>
        </div>

        <!-- Address Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-geo-alt-fill"></i>
                <h2 class="section-title">Address Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="address" class="form-label">Street Address</label>
                    <input type="text" id="address" name="address" class="form-input @error('address') is-invalid @enderror" 
                           value="{{ old('address', $user->address) }}" placeholder="Enter street address">
                    @error('address')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <input type="text" id="city" name="city" class="form-input @error('city') is-invalid @enderror" 
                           value="{{ old('city', $user->city) }}" placeholder="Enter city">
                    @error('city')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="state" class="form-label">State/Province</label>
                    <input type="text" id="state" name="state" class="form-input @error('state') is-invalid @enderror" 
                           value="{{ old('state', $user->state) }}" placeholder="Enter state/province">
                    @error('state')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="country" class="form-label">Country</label>
                    <input type="text" id="country" name="country" class="form-input @error('country') is-invalid @enderror" 
                           value="{{ old('country', $user->country) }}" placeholder="Enter country">
                    @error('country')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="postal_code" class="form-label">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code" class="form-input @error('postal_code') is-invalid @enderror" 
                           value="{{ old('postal_code', $user->postal_code) }}" placeholder="Enter postal code">
                    @error('postal_code')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-input @error('date_of_birth') is-invalid @enderror" 
                           value="{{ old('date_of_birth', $user->date_of_birth) }}">
                    @error('date_of_birth')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Bank Details -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-bank2"></i>
                <h2 class="section-title">Bank Details</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="bank_name" class="form-label">Bank Name</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-input @error('bank_name') is-invalid @enderror" 
                           value="{{ old('bank_name', $user->bank_name) }}" placeholder="Enter bank name">
                    @error('bank_name')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_account_name" class="form-label">Account Holder Name</label>
                    <input type="text" id="bank_account_name" name="bank_account_name" class="form-input @error('bank_account_name') is-invalid @enderror" 
                           value="{{ old('bank_account_name', $user->bank_account_name) }}" placeholder="Name on bank account">
                    @error('bank_account_name')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_account_number" class="form-label">Account Number</label>
                    <input type="text" id="bank_account_number" name="bank_account_number" class="form-input @error('bank_account_number') is-invalid @enderror" 
                           value="{{ old('bank_account_number', $user->bank_account_number) }}" placeholder="Bank account number">
                    @error('bank_account_number')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_swift_code" class="form-label">SWIFT Code</label>
                    <input type="text" id="bank_swift_code" name="bank_swift_code" class="form-input @error('bank_swift_code') is-invalid @enderror" 
                           value="{{ old('bank_swift_code', $user->bank_swift_code) }}" placeholder="SWIFT code (e.g., ABCDUSDX)">
                    @error('bank_swift_code')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_iban" class="form-label">IBAN</label>
                    <input type="text" id="bank_iban" name="bank_iban" class="form-input @error('bank_iban') is-invalid @enderror" 
                           value="{{ old('bank_iban', $user->bank_iban) }}" placeholder="International Bank Account Number">
                    @error('bank_iban')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Cryptocurrency Details -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-coin"></i>
                <h2 class="section-title">Cryptocurrency Details</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="crypto_type" class="form-label">Cryptocurrency Type</label>
                    <select id="crypto_type" name="crypto_type" class="form-input @error('crypto_type') is-invalid @enderror">
                        <option value="">-- Select Cryptocurrency --</option>
                        <option value="bitcoin" {{ old('crypto_type', $user->crypto_type) === 'bitcoin' ? 'selected' : '' }}>Bitcoin (BTC)</option>
                        <option value="ethereum" {{ old('crypto_type', $user->crypto_type) === 'ethereum' ? 'selected' : '' }}>Ethereum (ETH)</option>
                        <option value="usdt" {{ old('crypto_type', $user->crypto_type) === 'usdt' ? 'selected' : '' }}>Tether (USDT)</option>
                        <option value="usdc" {{ old('crypto_type', $user->crypto_type) === 'usdc' ? 'selected' : '' }}>USD Coin (USDC)</option>
                        <option value="binance" {{ old('crypto_type', $user->crypto_type) === 'binance' ? 'selected' : '' }}>Binance Coin (BNB)</option>
                        <option value="litecoin" {{ old('crypto_type', $user->crypto_type) === 'litecoin' ? 'selected' : '' }}>Litecoin (LTC)</option>
                        <option value="ripple" {{ old('crypto_type', $user->crypto_type) === 'ripple' ? 'selected' : '' }}>Ripple (XRP)</option>
                        <option value="other" {{ old('crypto_type', $user->crypto_type) === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('crypto_type')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="crypto_network" class="form-label">Network</label>
                    <select id="crypto_network" name="crypto_network" class="form-input @error('crypto_network') is-invalid @enderror">
                        <option value="">-- Select Network --</option>
                        <option value="mainnet" {{ old('crypto_network', $user->crypto_network) === 'mainnet' ? 'selected' : '' }}>Mainnet</option>
                        <option value="testnet" {{ old('crypto_network', $user->crypto_network) === 'testnet' ? 'selected' : '' }}>Testnet</option>
                        <option value="bsc" {{ old('crypto_network', $user->crypto_network) === 'bsc' ? 'selected' : '' }}>Binance Smart Chain (BSC)</option>
                        <option value="polygon" {{ old('crypto_network', $user->crypto_network) === 'polygon' ? 'selected' : '' }}>Polygon</option>
                        <option value="arbitrum" {{ old('crypto_network', $user->crypto_network) === 'arbitrum' ? 'selected' : '' }}>Arbitrum</option>
                        <option value="optimism" {{ old('crypto_network', $user->crypto_network) === 'optimism' ? 'selected' : '' }}>Optimism</option>
                    </select>
                    @error('crypto_network')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="crypto_wallet_address" class="form-label">Wallet Address</label>
                    <input type="text" id="crypto_wallet_address" name="crypto_wallet_address" class="form-input @error('crypto_wallet_address') is-invalid @enderror" 
                           value="{{ old('crypto_wallet_address', $user->crypto_wallet_address) }}" placeholder="Enter wallet address">
                    <small class="form-helper">Paste the complete wallet address for receiving payments</small>
                    @error('crypto_wallet_address')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- KYC Status -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-file-check"></i>
                <h2 class="section-title">KYC Status</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="kyc_status" class="form-label">KYC Verification Status</label>
                    <select id="kyc_status" name="kyc_status" class="form-input @error('kyc_status') is-invalid @enderror">
                        <option value="">-- Select Status --</option>
                        <option value="pending" {{ old('kyc_status', $user->kyc_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ old('kyc_status', $user->kyc_status) === 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ old('kyc_status', $user->kyc_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    @error('kyc_status')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">KYC Submitted At</label>
                    <input type="text" class="form-input" value="{{ $user->kyc_submitted_at ? $user->kyc_submitted_at->format('M d, Y H:i A') : 'Not submitted' }}" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">KYC Verified At</label>
                    <input type="text" class="form-input" value="{{ $user->kyc_verified_at ? $user->kyc_verified_at->format('M d, Y H:i A') : 'Not verified' }}" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">ID Type</label>
                    <input type="text" class="form-input" value="{{ $user->id_type ? ucfirst(str_replace('_', ' ', $user->id_type)) : 'Not provided' }}" readonly>
                </div>

                <div class="form-group">
                    <label class="form-label">ID Number</label>
                    <input type="text" class="form-input" value="{{ $user->id_number ?? 'Not provided' }}" readonly>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.users.show', $user->id) }}" class="btn-secondary">
                <i class="bi bi-x-circle"></i>
                <span>Cancel</span>
            </a>
            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i>
                <span>Save Changes</span>
            </button>
        </div>
    </form>
</div>


@endsection
