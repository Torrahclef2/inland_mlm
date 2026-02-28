@extends('layouts.admin')

@section('title', 'PayU Configuration')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">PayU Configuration</h1>
            <p class="topbar-subtitle mb-0">Accept payments across 18 countries in Asia, Latin America & Middle East</p>
        </div>
    </div>
</div>

<div class="admin-main">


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
                    <h5 class="mb-0"><i class="bi bi-credit-card"></i> PayU Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.payment-gateways.update-payu') }}" method="POST">
                        @csrf

                        <!-- Enable/Disable Toggle -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enablePayu" name="enabled" 
                                    {{ $data['enabled'] ? 'checked' : '' }} style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2" for="enablePayu" style="cursor: pointer;">
                                    <strong>Enable PayU Payments</strong>
                                    <small class="text-muted d-block mt-1">Toggle this to enable PayU payments</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Mode Selection -->
                        <div class="mb-4">
                            <label for="mode" class="form-label fw-600">Environment Mode <span class="text-danger">*</span></label>
                            <select name="mode" id="mode" class="form-select @error('mode') is-invalid @enderror" required>
                                <option value="test" {{ $data['mode'] === 'test' ? 'selected' : '' }}>
                                    Test (Testing)
                                </option>
                                <option value="production" {{ $data['mode'] === 'production' ? 'selected' : '' }}>
                                    Production (Live)
                                </option>
                            </select>
                            <small class="form-text text-muted d-block mt-1">
                                Use Test mode for testing. Switch to Production mode when ready for live payments.
                            </small>
                            @error('mode')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Merchant Key -->
                        <div class="mb-4">
                            <label for="merchant_key" class="form-label fw-600">Merchant Key <span class="text-danger">*</span></label>
                            <input type="text" name="merchant_key" id="merchant_key" class="form-control @error('merchant_key') is-invalid @enderror"
                                value="{{ old('merchant_key', $data['merchant_key']) }}" placeholder="Your PayU Merchant Key" required>
                            <small class="form-text text-muted d-block mt-1">
                                Get your Merchant Key from <a href="https://merchant.payumoney.com/" target="_blank">PayU Merchant Dashboard</a>
                            </small>
                            @error('merchant_key')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Merchant Salt -->
                        <div class="mb-4">
                            <label for="merchant_salt" class="form-label fw-600">Merchant Salt <span class="text-danger">*</span></label>
                            <input type="password" name="merchant_salt" id="merchant_salt" class="form-control @error('merchant_salt') is-invalid @enderror"
                                value="{{ old('merchant_salt', $data['merchant_salt']) }}" placeholder="Your PayU Merchant Salt" required>
                            <small class="form-text text-muted d-block mt-1">
                                Keep this salt safe. Used for transaction verification.
                            </small>
                            @error('merchant_salt')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Information Box -->
                        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                            <i class="bi bi-info-circle"></i> <strong>PayU Integration</strong>
                            <div class="mt-2 small">
                                <p class="mb-1">To get your credentials:</p>
                                <ol class="mb-0">
                                    <li>Visit <a href="https://merchant.payumoney.com/" target="_blank">merchant.payumoney.com</a></li>
                                    <li>Log in with your PayU account</li>
                                    <li>Go to Integration → Credentials</li>
                                    <li>Copy your Merchant Key and Merchant Salt</li>
                                    <li>Paste them in the fields above</li>
                                </ol>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save PayU Configuration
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
                        Follow these steps to set up PayU:
                    </p>
                    <ul class="small text-muted list-unstyled">
                        <li class="mb-2">
                            <strong>1. Create PayU Account</strong>
                            <p class="mb-1">Visit payumoney.com and sign up</p>
                        </li>
                        <li class="mb-2">
                            <strong>2. Complete KYC</strong>
                            <p class="mb-1">Verify your business details and banking info</p>
                        </li>
                        <li class="mb-2">
                            <strong>3. Access Merchant Dashboard</strong>
                            <p class="mb-1">Log in to merchant.payumoney.com</p>
                        </li>
                        <li class="mb-2">
                            <strong>4. Get Credentials</strong>
                            <p class="mb-1">Go to Integration section for keys</p>
                        </li>
                        <li class="mb-2">
                            <strong>5. Test First</strong>
                            <p class="mb-1">Use Test mode before going to Production</p>
                        </li>
                        <li>
                            <strong>6. Save Settings</strong>
                            <p class="mb-0">Paste credentials above and save</p>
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
