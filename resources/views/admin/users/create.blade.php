@extends('layouts.admin')

@section('title', 'Add New User')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.users.index') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Users</span>
</a>

<div class="edit-container">
    <div class="edit-header">
        <div>
            <h1 class="edit-title">Add New User</h1>
            <p class="edit-subtitle">Create a new user account in the system</p>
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

    <form action="{{ route('admin.users.store') }}" method="POST" class="edit-form">
        @csrf

        <!-- Personal Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-person-fill"></i>
                <h2 class="section-title">Personal Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Full Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name') }}"
                        required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="username" class="form-label">Username *</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        class="form-control @error('username') is-invalid @enderror" 
                        value="{{ old('username') }}"
                        required>
                    @error('username')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email') }}"
                        required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        class="form-control @error('phone') is-invalid @enderror" 
                        value="{{ old('phone') }}">
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                    <input 
                        type="date" 
                        id="date_of_birth" 
                        name="date_of_birth" 
                        class="form-control @error('date_of_birth') is-invalid @enderror" 
                        value="{{ old('date_of_birth') }}">
                    @error('date_of_birth')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="is_active" class="form-label">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                        <span>Active Status</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Security Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-shield-lock"></i>
                <h2 class="section-title">Security Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="password" class="form-label">Password *</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        required
                        minlength="8">
                    <small class="form-text text-muted">Minimum 8 characters</small>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password *</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-control @error('password_confirmation') is-invalid @enderror" 
                        required
                        minlength="8">
                    @error('password_confirmation')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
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
                    <input 
                        type="text" 
                        id="address" 
                        name="address" 
                        class="form-control @error('address') is-invalid @enderror" 
                        value="{{ old('address') }}">
                    @error('address')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="city" class="form-label">City</label>
                    <input 
                        type="text" 
                        id="city" 
                        name="city" 
                        class="form-control @error('city') is-invalid @enderror" 
                        value="{{ old('city') }}">
                    @error('city')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="state" class="form-label">State/Province</label>
                    <input 
                        type="text" 
                        id="state" 
                        name="state" 
                        class="form-control @error('state') is-invalid @enderror" 
                        value="{{ old('state') }}">
                    @error('state')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="country" class="form-label">Country</label>
                    <input 
                        type="text" 
                        id="country" 
                        name="country" 
                        class="form-control @error('country') is-invalid @enderror" 
                        value="{{ old('country') }}">
                    @error('country')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="postal_code" class="form-label">Postal Code</label>
                    <input 
                        type="text" 
                        id="postal_code" 
                        name="postal_code" 
                        class="form-control @error('postal_code') is-invalid @enderror" 
                        value="{{ old('postal_code') }}">
                    @error('postal_code')
                        <span class="invalid-feedback">{{ $message }}</span>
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
                    <input 
                        type="text" 
                        id="bank_name" 
                        name="bank_name" 
                        class="form-control @error('bank_name') is-invalid @enderror" 
                        value="{{ old('bank_name') }}">
                    @error('bank_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_account_name" class="form-label">Account Holder Name</label>
                    <input 
                        type="text" 
                        id="bank_account_name" 
                        name="bank_account_name" 
                        class="form-control @error('bank_account_name') is-invalid @enderror" 
                        value="{{ old('bank_account_name') }}">
                    @error('bank_account_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_account_number" class="form-label">Account Number</label>
                    <input 
                        type="text" 
                        id="bank_account_number" 
                        name="bank_account_number" 
                        class="form-control @error('bank_account_number') is-invalid @enderror" 
                        value="{{ old('bank_account_number') }}">
                    @error('bank_account_number')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_swift_code" class="form-label">SWIFT Code</label>
                    <input 
                        type="text" 
                        id="bank_swift_code" 
                        name="bank_swift_code" 
                        class="form-control @error('bank_swift_code') is-invalid @enderror" 
                        value="{{ old('bank_swift_code') }}">
                    @error('bank_swift_code')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="bank_iban" class="form-label">IBAN</label>
                    <input 
                        type="text" 
                        id="bank_iban" 
                        name="bank_iban" 
                        class="form-control @error('bank_iban') is-invalid @enderror" 
                        value="{{ old('bank_iban') }}">
                    @error('bank_iban')
                        <span class="invalid-feedback">{{ $message }}</span>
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
                    <select id="crypto_type" name="crypto_type" class="form-control @error('crypto_type') is-invalid @enderror">
                        <option value="">Select Cryptocurrency</option>
                        <option value="bitcoin" {{ old('crypto_type') === 'bitcoin' ? 'selected' : '' }}>Bitcoin</option>
                        <option value="ethereum" {{ old('crypto_type') === 'ethereum' ? 'selected' : '' }}>Ethereum</option>
                        <option value="usdc" {{ old('crypto_type') === 'usdc' ? 'selected' : '' }}>USDC</option>
                        <option value="usdt" {{ old('crypto_type') === 'usdt' ? 'selected' : '' }}>USDT</option>
                    </select>
                    @error('crypto_type')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="crypto_network" class="form-label">Network</label>
                    <select id="crypto_network" name="crypto_network" class="form-control @error('crypto_network') is-invalid @enderror">
                        <option value="">Select Network</option>
                        <option value="mainnet" {{ old('crypto_network') === 'mainnet' ? 'selected' : '' }}>Mainnet</option>
                        <option value="ethereum_network" {{ old('crypto_network') === 'ethereum_network' ? 'selected' : '' }}>Ethereum Network</option>
                        <option value="tron_network" {{ old('crypto_network') === 'tron_network' ? 'selected' : '' }}>TRON Network</option>
                        <option value="binance_smart_chain" {{ old('crypto_network') === 'binance_smart_chain' ? 'selected' : '' }}>Binance Smart Chain</option>
                    </select>
                    @error('crypto_network')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="crypto_wallet_address" class="form-label">Wallet Address</label>
                    <input 
                        type="text" 
                        id="crypto_wallet_address" 
                        name="crypto_wallet_address" 
                        class="form-control @error('crypto_wallet_address') is-invalid @enderror" 
                        value="{{ old('crypto_wallet_address') }}"
                        placeholder="Enter wallet address">
                    @error('crypto_wallet_address')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                <i class="bi bi-x-lg"></i>
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg"></i>
                Create User
            </button>
        </div>
    </form>
</div>

<style>
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f0f4f8;
    }

    .section-header i {
        font-size: 20px;
        color: var(--primary-color);
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .form-control {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 99 102 241) / 0.1);
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .invalid-feedback {
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }

    .form-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(var(--primary-rgb, 99 102 241) / 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(var(--primary-rgb, 99 102 241) / 0.4);
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #0f172a;
        border: 1px solid #e2e8f0;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
    }

    .admin-alert {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.05) 0%, rgba(220, 38, 38, 0.05) 100%);
        border: 1px solid rgba(239, 68, 68, 0.2);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 24px;
        display: flex;
        gap: 12px;
    }

    .admin-alert i {
        color: #ef4444;
        font-size: 18px;
        flex-shrink: 0;
    }

    .admin-alert-text {
        flex: 1;
    }

    .admin-alert-text strong {
        color: #0f172a;
        display: block;
        margin-bottom: 8px;
    }

    .admin-alert-text ul {
        margin: 0;
        padding-left: 20px;
        color: #64748b;
        font-size: 13px;
    }

    .admin-alert-text li {
        margin-bottom: 4px;
    }
</style>
@endsection
