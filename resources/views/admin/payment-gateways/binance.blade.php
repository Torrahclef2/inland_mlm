@extends('layouts.admin')

@section('title', 'Binance Configuration')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">Binance Configuration</h1>
            <p class="topbar-subtitle mb-0">Set up Binance cryptocurrency payment processing</p>
        </div>
    </div>
</div>

<div class="admin-main">
    @if (session('success'))
        <div class="admin-alert success">
            <i class="bi bi-check-circle"></i>
            <span class="admin-alert-text">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="admin-alert error">
            <i class="bi bi-exclamation-circle"></i>
            <span class="admin-alert-text">Please fix the validation errors below</span>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h5 class="mb-0"><i class="bi bi-coin"></i> Binance Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.payment-gateways.update-binance') }}" method="POST">
                        @csrf

                        <!-- Enable/Disable Toggle -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableBinance" name="enabled" 
                                    {{ $data['enabled'] ? 'checked' : '' }} style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2" for="enableBinance" style="cursor: pointer;">
                                    <strong>Enable Binance Payments</strong>
                                    <small class="text-muted d-block mt-1">Toggle this to enable or disable Binance cryptocurrency payments</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- API Key -->
                        <div class="mb-4">
                            <label for="api_key" class="form-label fw-600">API Key <span class="text-danger">*</span></label>
                            <input type="text" name="api_key" id="api_key" class="form-control @error('api_key') is-invalid @enderror"
                                value="{{ old('api_key', $data['api_key']) }}" placeholder="Your Binance API Key" required>
                            <small class="form-text text-muted d-block mt-1">
                                Get your API Key from <a href="https://www.binance.com/en/user/settings/api-management" target="_blank">Binance API Management</a>
                            </small>
                            @error('api_key')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- API Secret -->
                        <div class="mb-4">
                            <label for="api_secret" class="form-label fw-600">API Secret <span class="text-danger">*</span></label>
                            <input type="password" name="api_secret" id="api_secret" class="form-control @error('api_secret') is-invalid @enderror"
                                value="{{ old('api_secret', $data['api_secret']) }}" placeholder="Your Binance API Secret" required>
                            <small class="form-text text-muted d-block mt-1">
                                Keep this secret safe. Never share it publicly.
                            </small>
                            @error('api_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Merchant ID -->
                        <div class="mb-4">
                            <label for="merchant_id" class="form-label fw-600">Merchant ID <span class="text-danger">*</span></label>
                            <input type="text" name="merchant_id" id="merchant_id" class="form-control @error('merchant_id') is-invalid @enderror"
                                value="{{ old('merchant_id', $data['merchant_id']) }}" placeholder="Your Binance Merchant ID" required>
                            <small class="form-text text-muted d-block mt-1">
                                Your unique identifier for Binance Pay integration
                            </small>
                            @error('merchant_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Information Box -->
                        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                            <i class="bi bi-info-circle"></i> <strong>Binance Integration</strong>
                            <div class="mt-2 small">
                                <p class="mb-1">To get your credentials:</p>
                                <ol class="mb-0">
                                    <li>Visit <a href="https://www.binance.com/" target="_blank">binance.com</a> and log in</li>
                                    <li>Go to Account → API Management</li>
                                    <li>Create a new API key</li>
                                    <li>Enable Binance Pay API access</li>
                                    <li>Copy API Key and Secret</li>
                                    <li>Get your Merchant ID from Binance Pay settings</li>
                                </ol>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save Binance Configuration
                            </button>
                            <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Section -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h6 class="mb-0"><i class="bi bi-question-circle"></i> Need Help?</h6>
                </div>
                <div class="card-body p-4">
                    <p class="small text-muted mb-3">
                        Follow these steps to set up Binance payments:
                    </p>
                    <ul class="small text-muted list-unstyled">
                        <li class="mb-2">
                            <strong>1. Create Binance Account</strong>
                            <p class="mb-1">Visit binance.com and sign up</p>
                        </li>
                        <li class="mb-2">
                            <strong>2. Enable 2FA</strong>
                            <p class="mb-1">Set up two-factor authentication for security</p>
                        </li>
                        <li class="mb-2">
                            <strong>3. API Management</strong>
                            <p class="mb-1">Go to Account → API Management</p>
                        </li>
                        <li class="mb-2">
                            <strong>4. Create API Key</strong>
                            <p class="mb-1">Create new API key with Binance Pay access</p>
                        </li>
                        <li class="mb-2">
                            <strong>5. Enable Binance Pay</strong>
                            <p class="mb-1">Activate Binance Pay in your account settings</p>
                        </li>
                        <li>
                            <strong>6. Save Credentials</strong>
                            <p class="mb-0">Paste all credentials above and save</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .fw-600 {
        font-weight: 600;
    }
</style>
@endsection
