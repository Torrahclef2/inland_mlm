@extends('layouts.admin')

@section('title', 'System Settings')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        System Settings
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">Configure application settings and preferences</p>
</div>



<form action="{{ route('admin.settings.update') }}" method="POST" style="max-width: 900px;">
    @csrf

    <!-- KYC Verification Section -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-shield-check"></i>
            <h2 class="section-title">KYC Verification</h2>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <label class="form-checkbox">
                <input type="hidden" name="kyc_enforcement" value="0">
                <input type="checkbox" name="kyc_enforcement" value="1" {{ ($settings->get('kyc_enforcement')->value ?? 'true') === 'true' ? 'checked' : '' }}>
                <span class="checkbox-label">Enforce KYC Verification</span>
                <small class="form-helper" style="display: block; margin-top: 6px;">When enabled, users must complete identity verification before purchasing packages or making withdrawals</small>
            </label>
        </div>

        @if(($settings->get('kyc_enforcement')->value ?? 'true') === 'true')
        <div style="background: rgba(6, 182, 212, 0.1); border: 1px solid #06b6d4; border-radius: 8px; padding: 16px;">
            <div style="display: flex; gap: 12px;">
                <i class="bi bi-info-circle" style="color: #06b6d4; font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                <div>
                    <strong style="color: #0891b2; display: block; margin-bottom: 8px;">KYC Enforcement is Active</strong>
                    <p style="color: #0e7490; font-size: 13px; margin: 0 0 8px 0;">Users must verify their identity with government-issued ID, selfie, and complete personal details before they can:</p>
                    <ul style="color: #0e7490; font-size: 13px; margin: 0; padding-left: 20px;">
                        <li>Purchase or upgrade packages</li>
                        <li>Request withdrawals</li>
                    </ul>
                </div>
            </div>
        </div>
        @else
        <div style="background: rgba(245, 158, 11, 0.1); border: 1px solid #f59e0b; border-radius: 8px; padding: 16px;">
            <div style="display: flex; gap: 12px;">
                <i class="bi bi-exclamation-triangle" style="color: #f59e0b; font-size: 18px; margin-top: 2px; flex-shrink: 0;"></i>
                <div>
                    <strong style="color: #d97706; display: block; margin-bottom: 8px;">KYC Enforcement is Disabled</strong>
                    <p style="color: #92400e; font-size: 13px; margin: 0;">Users can purchase packages and make withdrawals without identity verification. This is not recommended for compliance and security.</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Withdrawal Settings Section -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-cash-flow"></i>
            <h2 class="section-title">Withdrawal Settings</h2>
        </div>

        <div style="background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="margin: 0; color: #4f46e5; font-weight: 600; margin-bottom: 4px;">Advanced Withdrawal Rules</p>
                    <p style="margin: 0; color: #818cf8; font-size: 13px;">Configure detailed withdrawal restrictions, fees, frequency limits, and more</p>
                </div>
                <a href="{{ route('admin.withdrawal-rules.index') }}" class="btn-settings-link">
                    <i class="bi bi-arrow-right"></i> Manage Rules
                </a>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="minimum_withdrawal" class="form-label">Minimum Withdrawal Amount ($) *</label>
                <input type="number" id="minimum_withdrawal" name="minimum_withdrawal" class="form-input @error('minimum_withdrawal') is-invalid @enderror" 
                    value="{{ $settings->get('minimum_withdrawal')->value ?? 10 }}" 
                    min="1" step="1" required>
                <small class="form-helper">Users must withdraw at least this amount</small>
                @error('minimum_withdrawal')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <!-- Commission Levels Section -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-diagram-3"></i>
            <h2 class="section-title">Commission Structure</h2>
        </div>

        <div style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 8px; padding: 16px; margin-bottom: 16px;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <p style="margin: 0; color: #059669; font-weight: 600; margin-bottom: 4px;">Multi-Level Commission System</p>
                    <p style="margin: 0; color: #10b981; font-size: 13px;">Configure commission percentages for 5 referral levels and enable/disable levels</p>
                </div>
                <a href="{{ route('admin.commission-levels.index') }}" class="btn-settings-link">
                    <i class="bi bi-arrow-right"></i> Manage Levels
                </a>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="form-actions">
        <button type="submit" class="btn-primary">
            <i class="bi bi-check-circle"></i>
            <span>Save Settings</span>
        </button>
    </div>
</form>

@push('styles')
<style>
    .btn-settings-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .btn-settings-link:hover {
        transform: translateX(4px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    
    .btn-settings-link i {
        font-size: 14px;
    }
</style>
@endpush

<script>
// Sync color picker with text input - bidirectional
document.querySelectorAll('.color-input').forEach(colorInput => {
    const textInput = colorInput.nextElementSibling;
    
    // Color picker change -> update text
    colorInput.addEventListener('input', function() {
        textInput.value = this.value;
        // Also update the color picker name input
        this.setAttribute('value', this.value);
    });
    
    // Text input change -> update color picker
    textInput.addEventListener('input', function() {
        const value = this.value.trim();
        // Validate hex color
        if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
            colorInput.value = value;
        }
    });
});
</script>
@endsection
