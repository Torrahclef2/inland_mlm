@extends('layouts.admin')

@section('title', 'PayPal Configuration')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.payment-gateways.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">PayPal Configuration</h1>
            <p class="topbar-subtitle mb-0">Set up PayPal payment processing</p>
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
                    <h5 class="mb-0"><i class="bi bi-paypal"></i> PayPal Settings</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.payment-gateways.update-paypal') }}" method="POST" id="paypalForm">
                        @csrf

                        <!-- Enable/Disable Toggle -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enablePayPal" name="enabled" value="1"
                                    {{ $data['enabled'] ? 'checked' : '' }} style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2" for="enablePayPal" style="cursor: pointer;">
                                    <strong>Enable PayPal Payments</strong>
                                    <small class="text-muted d-block mt-1">Toggle this to enable or disable PayPal on your platform</small>
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Mode Selection -->
                        <div class="mb-4">
                            <label for="mode" class="form-label fw-600">Environment Mode <span class="text-danger">*</span></label>
                            <select name="mode" id="mode" class="form-select @error('mode') is-invalid @enderror">
                                <option value="">-- Select Mode --</option>
                                <option value="sandbox" {{ $data['mode'] === 'sandbox' ? 'selected' : '' }}>
                                    Sandbox (Testing)
                                </option>
                                <option value="live" {{ $data['mode'] === 'live' ? 'selected' : '' }}>
                                    Live (Production)
                                </option>
                            </select>
                            <small class="form-text text-muted d-block mt-1">
                                Use Sandbox mode for testing. Switch to Live mode when ready to accept real payments.
                            </small>
                            @error('mode')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Client ID -->
                        <div class="mb-4">
                            <label for="client_id" class="form-label fw-600">Client ID <span class="text-danger">*</span></label>
                            <input type="text" name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror"
                                value="{{ old('client_id', $data['client_id']) }}" placeholder="Your PayPal Client ID">
                            <small class="form-text text-muted d-block mt-1">
                                Get your Client ID from <a href="https://developer.paypal.com/" target="_blank">PayPal Developer Portal</a>
                            </small>
                            @error('client_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Client Secret -->
                        <div class="mb-4">
                            <label for="client_secret" class="form-label fw-600">Client Secret <span class="text-danger">*</span></label>
                            <input type="password" name="client_secret" id="client_secret" class="form-control @error('client_secret') is-invalid @enderror"
                                value="{{ old('client_secret', $data['client_secret']) }}" placeholder="Your PayPal Client Secret">
                            <small class="form-text text-muted d-block mt-1">
                                Keep this secret safe. Never share it publicly.
                            </small>
                            @error('client_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Information Box -->
                        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                            <i class="bi bi-info-circle"></i> <strong>PayPal Integration</strong>
                            <div class="mt-2 small">
                                <p class="mb-1">To get your credentials:</p>
                                <ol class="mb-0">
                                    <li>Visit <a href="https://developer.paypal.com/" target="_blank">developer.paypal.com</a></li>
                                    <li>Log in with your PayPal account</li>
                                    <li>Create an app to get Client ID and Secret</li>
                                    <li>Paste them in the fields above</li>
                                </ol>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Save PayPal Configuration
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
                        Follow these steps to set up PayPal payments:
                    </p>
                    <ul class="small text-muted list-unstyled">
                        <li class="mb-2">
                            <strong>1. Create Developer Account</strong>
                            <p class="mb-1">Visit developer.paypal.com and sign up or log in</p>
                        </li>
                        <li class="mb-2">
                            <strong>2. Create an App</strong>
                            <p class="mb-1">Go to Apps & Credentials and create a new app</p>
                        </li>
                        <li class="mb-2">
                            <strong>3. Get Credentials</strong>
                            <p class="mb-1">Copy Client ID and Secret from your app dashboard</p>
                        </li>
                        <li class="mb-2">
                            <strong>4. Test Mode First</strong>
                            <p class="mb-1">Use Sandbox mode to test before going live</p>
                        </li>
                        <li>
                            <strong>5. Go Live</strong>
                            <p class="mb-0">Switch to Live mode when ready</p>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const enableCheckbox = document.getElementById('enablePayPal');
        const modeField = document.getElementById('mode');
        const clientIdField = document.getElementById('client_id');
        const clientSecretField = document.getElementById('client_secret');
        const form = document.getElementById('paypalForm');

        // Function to update required attributes
        function updateFieldRequirements() {
            const isEnabled = enableCheckbox.checked;
            
            if (isEnabled) {
                // Make fields required when enabled
                modeField.required = true;
                clientIdField.required = true;
                clientSecretField.required = true;
                
                // Enable fields
                modeField.disabled = false;
                clientIdField.disabled = false;
                clientSecretField.disabled = false;
            } else {
                // Remove required when disabled
                modeField.required = false;
                clientIdField.required = false;
                clientSecretField.required = false;
                
                // Disable fields
                modeField.disabled = true;
                clientIdField.disabled = true;
                clientSecretField.disabled = true;
            }
        }

        // Listen for checkbox changes
        enableCheckbox.addEventListener('change', updateFieldRequirements);

        // Initial state
        updateFieldRequirements();

        // Form submission - ensure enabled is properly set
        form.addEventListener('submit', function(e) {
            // This is handled by the checkbox value="1" attribute
        });
    });
</script>
@endsection
