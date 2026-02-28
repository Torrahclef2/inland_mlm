@extends('layouts.admin')

@section('title', 'Blockchain Configuration')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">Blockchain Configuration</h1>
            <p class="topbar-subtitle mb-0">Accept Bitcoin and cryptocurrency payments</p>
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
                    <h5 class="mb-0"><i class="bi bi-shield-lock"></i> Blockchain Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.payment-gateways.update-blockchain') }}" method="POST">
                        @csrf

                        <!-- Enable/Disable Toggle -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableBlockchain" name="enabled" 
                                    {{ $data['enabled'] ? 'checked' : '' }} style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2" for="enableBlockchain" style="cursor: pointer;">
                                    <strong>Enable Blockchain Payments</strong>
                                    <small class="text-muted d-block mt-1">Toggle this to enable cryptocurrency payments</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- API Key -->
                        <div class="mb-4">
                            <label for="api_key" class="form-label fw-600">API Key <span class="text-danger">*</span></label>
                            <input type="text" name="api_key" id="api_key" class="form-control @error('api_key') is-invalid @enderror"
                                value="{{ old('api_key', $data['api_key']) }}" placeholder="Your Blockchain API Key" required>
                            <small class="form-text text-muted d-block mt-1">
                                Get your API Key from <a href="https://www.blockchain.com/api" target="_blank">Blockchain.com API</a>
                            </small>
                            @error('api_key')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- XPUB -->
                        <div class="mb-4">
                            <label for="xpub" class="form-label fw-600">Extended Public Key (XPUB) <span class="text-danger">*</span></label>
                            <textarea name="xpub" id="xpub" class="form-control @error('xpub') is-invalid @enderror"
                                rows="3" placeholder="Your Bitcoin wallet XPUB" required>{{ old('xpub', $data['xpub']) }}</textarea>
                            <small class="form-text text-muted d-block mt-1">
                                Your Bitcoin wallet's extended public key for receiving payments
                            </small>
                            @error('xpub')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Webhook URL -->
                        <div class="mb-4">
                            <label for="webhook_url" class="form-label fw-600">Webhook URL <span class="text-danger">*</span></label>
                            <input type="url" name="webhook_url" id="webhook_url" class="form-control @error('webhook_url') is-invalid @enderror"
                                value="{{ old('webhook_url', $data['webhook_url']) }}" placeholder="https://your-domain.com/webhook/blockchain" required>
                            <small class="form-text text-muted d-block mt-1">
                                URL where Blockchain will send payment notifications
                            </small>
                            @error('webhook_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Information Box -->
                        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                            <i class="bi bi-info-circle"></i> <strong>Blockchain Integration</strong>
                            <div class="mt-2 small">
                                <p class="mb-1">To set up Blockchain cryptocurrency payments:</p>
                                <ol class="mb-0">
                                    <li>Visit <a href="https://www.blockchain.com/" target="_blank">blockchain.com</a></li>
                                    <li>Create a wallet and log in</li>
                                    <li>Go to Settings → API Key to get your API key</li>
                                    <li>Export your Extended Public Key (XPUB) from wallet settings</li>
                                    <li>Configure webhooks to receive payment notifications</li>
                                    <li>Enter your webhook URL above</li>
                                </ol>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save Blockchain Configuration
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
                        Follow these steps to set up Blockchain:
                    </p>
                    <ul class="small text-muted list-unstyled">
                        <li class="mb-2">
                            <strong>1. Create Account</strong>
                            <p class="mb-1">Visit blockchain.com and sign up</p>
                        </li>
                        <li class="mb-2">
                            <strong>2. Verify Email</strong>
                            <p class="mb-1">Complete email verification</p>
                        </li>
                        <li class="mb-2">
                            <strong>3. Create Wallet</strong>
                            <p class="mb-1">Set up a new Bitcoin wallet</p>
                        </li>
                        <li class="mb-2">
                            <strong>4. Get API Key</strong>
                            <p class="mb-1">Go to Settings → API to generate key</p>
                        </li>
                        <li class="mb-2">
                            <strong>5. Export XPUB</strong>
                            <p class="mb-1">Find and copy your extended public key</p>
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
