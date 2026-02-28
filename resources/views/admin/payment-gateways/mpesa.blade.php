@extends('layouts.admin')

@section('title', 'M-Pesa Configuration')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">M-Pesa Configuration</h1>
            <p class="topbar-subtitle mb-0">Accept mobile money payments via M-Pesa</p>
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
                    <h5 class="mb-0"><i class="bi bi-phone"></i> M-Pesa Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.payment-gateways.update-mpesa') }}" method="POST">
                        @csrf

                        <!-- Enable/Disable Toggle -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableMpesa" name="enabled" 
                                    {{ $data['enabled'] ? 'checked' : '' }} style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2" for="enableMpesa" style="cursor: pointer;">
                                    <strong>Enable M-Pesa Payments</strong>
                                    <small class="text-muted d-block mt-1">Toggle this to enable M-Pesa mobile money payments</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Environment Selection -->
                        <div class="mb-4">
                            <label for="environment" class="form-label fw-600">Environment <span class="text-danger">*</span></label>
                            <select name="environment" id="environment" class="form-select @error('environment') is-invalid @enderror" required>
                                <option value="sandbox" {{ $data['environment'] === 'sandbox' ? 'selected' : '' }}>
                                    Sandbox (Testing)
                                </option>
                                <option value="production" {{ $data['environment'] === 'production' ? 'selected' : '' }}>
                                    Production (Live)
                                </option>
                            </select>
                            <small class="form-text text-muted d-block mt-1">
                                Use Sandbox for testing. Switch to Production when ready.
                            </small>
                            @error('environment')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Consumer Key -->
                        <div class="mb-4">
                            <label for="consumer_key" class="form-label fw-600">Consumer Key <span class="text-danger">*</span></label>
                            <input type="text" name="consumer_key" id="consumer_key" class="form-control @error('consumer_key') is-invalid @enderror"
                                value="{{ old('consumer_key', $data['consumer_key']) }}" placeholder="Your M-Pesa Consumer Key" required>
                            <small class="form-text text-muted d-block mt-1">
                                Get your Consumer Key from <a href="https://developer.safaricom.co.ke/" target="_blank">Safaricom Developer Portal</a>
                            </small>
                            @error('consumer_key')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Consumer Secret -->
                        <div class="mb-4">
                            <label for="consumer_secret" class="form-label fw-600">Consumer Secret <span class="text-danger">*</span></label>
                            <input type="password" name="consumer_secret" id="consumer_secret" class="form-control @error('consumer_secret') is-invalid @enderror"
                                value="{{ old('consumer_secret', $data['consumer_secret']) }}" placeholder="Your M-Pesa Consumer Secret" required>
                            <small class="form-text text-muted d-block mt-1">
                                Keep this secret safe. Never share it publicly.
                            </small>
                            @error('consumer_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Business Shortcode -->
                        <div class="mb-4">
                            <label for="business_shortcode" class="form-label fw-600">Business Shortcode <span class="text-danger">*</span></label>
                            <input type="text" name="business_shortcode" id="business_shortcode" class="form-control @error('business_shortcode') is-invalid @enderror"
                                value="{{ old('business_shortcode', $data['business_shortcode']) }}" placeholder="Your M-Pesa Shortcode (5-6 digits)" required>
                            <small class="form-text text-muted d-block mt-1">
                                Your unique M-Pesa business shortcode for receiving payments
                            </small>
                            @error('business_shortcode')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Pass Key -->
                        <div class="mb-4">
                            <label for="passkey" class="form-label fw-600">Pass Key <span class="text-danger">*</span></label>
                            <input type="password" name="passkey" id="passkey" class="form-control @error('passkey') is-invalid @enderror"
                                value="{{ old('passkey', $data['passkey']) }}" placeholder="Your M-Pesa Pass Key" required>
                            <small class="form-text text-muted d-block mt-1">
                                Unique passkey for transaction processing security
                            </small>
                            @error('passkey')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Information Box -->
                        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                            <i class="bi bi-info-circle"></i> <strong>M-Pesa Integration</strong>
                            <div class="mt-2 small">
                                <p class="mb-1">To set up M-Pesa payments:</p>
                                <ol class="mb-0">
                                    <li>Visit <a href="https://developer.safaricom.co.ke/" target="_blank">developer.safaricom.co.ke</a></li>
                                    <li>Create a developer account</li>
                                    <li>Create an application (Business to Consumer - B2C)</li>
                                    <li>Get Consumer Key, Consumer Secret, and Business Shortcode</li>
                                    <li>Generate your Pass Key from settings</li>
                                    <li>Configure callback URLs for payment notifications</li>
                                </ol>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save M-Pesa Configuration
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
                        Follow these steps to set up M-Pesa:
                    </p>
                    <ul class="small text-muted list-unstyled">
                        <li class="mb-2">
                            <strong>1. Safaricom Account</strong>
                            <p class="mb-1">Ensure you have a Safaricom account</p>
                        </li>
                        <li class="mb-2">
                            <strong>2. Register Business</strong>
                            <p class="mb-1">Register your business with M-Pesa</p>
                        </li>
                        <li class="mb-2">
                            <strong>3. Developer Portal</strong>
                            <p class="mb-1">Log in to developer.safaricom.co.ke</p>
                        </li>
                        <li class="mb-2">
                            <strong>4. Create App</strong>
                            <p class="mb-1">Create a new application with B2C type</p>
                        </li>
                        <li class="mb-2">
                            <strong>5. Get Credentials</strong>
                            <p class="mb-1">Copy all required keys and shortcodes</p>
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
