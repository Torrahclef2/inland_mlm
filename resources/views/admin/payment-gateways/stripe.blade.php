@extends('layouts.admin')

@section('title', 'Stripe Configuration')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">Stripe Configuration</h1>
            <p class="topbar-subtitle mb-0">Accept card payments with Stripe</p>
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
                    <h5 class="mb-0"><i class="bi bi-credit-card-2-front"></i> Stripe Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.payment-gateways.update-stripe') }}" method="POST">
                        @csrf

                        <!-- Enable/Disable Toggle -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableStripe" name="enabled" 
                                    {{ $data['enabled'] ? 'checked' : '' }} style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2" for="enableStripe" style="cursor: pointer;">
                                    <strong>Enable Stripe Payments</strong>
                                    <small class="text-muted d-block mt-1">Toggle this to enable or disable Stripe card payments</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Public Key -->
                        <div class="mb-4">
                            <label for="public_key" class="form-label fw-600">Publishable Key <span class="text-danger">*</span></label>
                            <input type="text" name="public_key" id="public_key" class="form-control @error('public_key') is-invalid @enderror"
                                value="{{ old('public_key', $data['public_key']) }}" placeholder="pk_test_... or pk_live_..." required>
                            <small class="form-text text-muted d-block mt-1">
                                Get your Publishable Key from <a href="https://dashboard.stripe.com/" target="_blank">Stripe Dashboard</a>
                            </small>
                            @error('public_key')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Secret Key -->
                        <div class="mb-4">
                            <label for="secret_key" class="form-label fw-600">Secret Key <span class="text-danger">*</span></label>
                            <input type="password" name="secret_key" id="secret_key" class="form-control @error('secret_key') is-invalid @enderror"
                                value="{{ old('secret_key', $data['secret_key']) }}" placeholder="sk_test_... or sk_live_..." required>
                            <small class="form-text text-muted d-block mt-1">
                                Keep this secret safe. Never share it publicly.
                            </small>
                            @error('secret_key')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Webhook Secret -->
                        <div class="mb-4">
                            <label for="webhook_secret" class="form-label fw-600">Webhook Secret <span class="text-danger">*</span></label>
                            <input type="password" name="webhook_secret" id="webhook_secret" class="form-control @error('webhook_secret') is-invalid @enderror"
                                value="{{ old('webhook_secret', $data['webhook_secret']) }}" placeholder="whsec_..." required>
                            <small class="form-text text-muted d-block mt-1">
                                Webhook signing secret for secure event verification
                            </small>
                            @error('webhook_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Information Box -->
                        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                            <i class="bi bi-info-circle"></i> <strong>Stripe Integration</strong>
                            <div class="mt-2 small">
                                <p class="mb-1">To get your credentials:</p>
                                <ol class="mb-0">
                                    <li>Visit <a href="https://dashboard.stripe.com/" target="_blank">dashboard.stripe.com</a></li>
                                    <li>Log in with your Stripe account</li>
                                    <li>Go to Developers → API Keys</li>
                                    <li>Copy Publishable Key and Secret Key</li>
                                    <li>Go to Webhooks and add endpoint for payment events</li>
                                    <li>Copy the Webhook Signing Secret</li>
                                </ol>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save Stripe Configuration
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
                        Follow these steps to set up Stripe:
                    </p>
                    <ul class="small text-muted list-unstyled">
                        <li class="mb-2">
                            <strong>1. Create Stripe Account</strong>
                            <p class="mb-1">Visit stripe.com and sign up</p>
                        </li>
                        <li class="mb-2">
                            <strong>2. Complete Verification</strong>
                            <p class="mb-1">Provide business and banking information</p>
                        </li>
                        <li class="mb-2">
                            <strong>3. Access API Keys</strong>
                            <p class="mb-1">Go to Dashboard → Developers → API Keys</p>
                        </li>
                        <li class="mb-2">
                            <strong>4. Copy Keys</strong>
                            <p class="mb-1">Note both Publishable and Secret Keys</p>
                        </li>
                        <li class="mb-2">
                            <strong>5. Set Webhooks</strong>
                            <p class="mb-1">Go to Webhooks and add your endpoint</p>
                        </li>
                        <li>
                            <strong>6. Save Settings</strong>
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
