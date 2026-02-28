@extends('layouts.admin')

@section('title', 'Withdrawal Rules & Restrictions')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div>
            <h1 class="topbar-title mb-0">Withdrawal Rules</h1>
            <p class="topbar-subtitle mb-0">Configure withdrawal restrictions and fees</p>
        </div>
    </div>
</div>

<div class="admin-main">


    @if ($errors->any())
        <div class="admin-alert error">
            <i class="bi bi-exclamation-circle"></i>
            <span class="admin-alert-text">
                <strong>Please fix the following errors:</strong>
                <ul style="margin-top: 8px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </span>
        </div>
    @endif

    <form action="{{ route('admin.withdrawal-rules.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Amount Restrictions -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-cash-coin"></i>
                <h2 class="section-title">Amount Restrictions</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="minimum_withdrawal" class="form-label">Minimum Withdrawal Amount <span class="text-danger">*</span></label>
                    <div class="input-with-prefix">
                        <span class="prefix">$</span>
                        <input type="number" id="minimum_withdrawal" name="minimum_withdrawal" 
                               class="form-input @error('minimum_withdrawal') is-invalid @enderror"
                               value="{{ old('minimum_withdrawal', $rules['minimum_withdrawal']) }}" 
                               min="0" step="0.01" required>
                    </div>
                    <small class="form-helper">Minimum amount users can withdraw in one request</small>
                    @error('minimum_withdrawal')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="maximum_withdrawal" class="form-label">Maximum Withdrawal Amount <span class="text-danger">*</span></label>
                    <div class="input-with-prefix">
                        <span class="prefix">$</span>
                        <input type="number" id="maximum_withdrawal" name="maximum_withdrawal" 
                               class="form-input @error('maximum_withdrawal') is-invalid @enderror"
                               value="{{ old('maximum_withdrawal', $rules['maximum_withdrawal']) }}" 
                               min="0" step="0.01" required>
                    </div>
                    <small class="form-helper">Maximum amount users can withdraw in one request</small>
                    @error('maximum_withdrawal')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="daily_limit" class="form-label">Daily Withdrawal Limit <span class="text-danger">*</span></label>
                    <div class="input-with-prefix">
                        <span class="prefix">$</span>
                        <input type="number" id="daily_limit" name="daily_limit" 
                               class="form-input @error('daily_limit') is-invalid @enderror"
                               value="{{ old('daily_limit', $rules['daily_limit']) }}" 
                               min="0" step="0.01" required>
                    </div>
                    <small class="form-helper">Total amount that can be withdrawn per day across all users</small>
                    @error('daily_limit')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Frequency Restrictions -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-calendar-check"></i>
                <h2 class="section-title">Frequency Restrictions</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="max_withdrawals_per_day" class="form-label">Max Withdrawals Per Day <span class="text-danger">*</span></label>
                    <input type="number" id="max_withdrawals_per_day" name="max_withdrawals_per_day" 
                           class="form-input @error('max_withdrawals_per_day') is-invalid @enderror"
                           value="{{ old('max_withdrawals_per_day', $rules['max_withdrawals_per_day']) }}" 
                           min="1" required>
                    <small class="form-helper">Number of withdrawal requests allowed per day per user</small>
                    @error('max_withdrawals_per_day')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="max_withdrawals_per_month" class="form-label">Max Withdrawals Per Month <span class="text-danger">*</span></label>
                    <input type="number" id="max_withdrawals_per_month" name="max_withdrawals_per_month" 
                           class="form-input @error('max_withdrawals_per_month') is-invalid @enderror"
                           value="{{ old('max_withdrawals_per_month', $rules['max_withdrawals_per_month']) }}" 
                           min="1" required>
                    <small class="form-helper">Number of withdrawal requests allowed per month per user</small>
                    @error('max_withdrawals_per_month')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="processing_days" class="form-label">Processing Time (Days) <span class="text-danger">*</span></label>
                    <input type="number" id="processing_days" name="processing_days" 
                           class="form-input @error('processing_days') is-invalid @enderror"
                           value="{{ old('processing_days', $rules['processing_days']) }}" 
                           min="1" required>
                    <small class="form-helper">Expected business days to process withdrawal requests</small>
                    @error('processing_days')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- KYC & Balance Requirements -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-shield-check"></i>
                <h2 class="section-title">Requirements</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" id="require_kyc" name="require_kyc" value="1" 
                               {{ old('require_kyc', $rules['require_kyc']) ? 'checked' : '' }}>
                        <span class="checkbox-label">Require KYC Verification</span>
                        <small class="form-helper" style="display: block; margin-top: 6px;">Users must complete KYC before withdrawing</small>
                    </label>
                </div>

                <div class="form-group">
                    <label for="minimum_commission" class="form-label">Minimum Commission Balance <span class="text-danger">*</span></label>
                    <div class="input-with-prefix">
                        <span class="prefix">$</span>
                        <input type="number" id="minimum_commission" name="minimum_commission" 
                               class="form-input @error('minimum_commission') is-invalid @enderror"
                               value="{{ old('minimum_commission', $rules['minimum_commission']) }}" 
                               min="0" step="0.01" required>
                    </div>
                    <small class="form-helper">Minimum commission earned before user can withdraw</small>
                    @error('minimum_commission')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="hold_period_days" class="form-label">Hold Period (Days) <span class="text-danger">*</span></label>
                    <input type="number" id="hold_period_days" name="hold_period_days" 
                           class="form-input @error('hold_period_days') is-invalid @enderror"
                           value="{{ old('hold_period_days', $rules['hold_period_days']) }}" 
                           min="0" required>
                    <small class="form-helper">Days to hold funds before allowing withdrawal (0 = no hold period)</small>
                    @error('hold_period_days')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Withdrawal Fees -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-percent"></i>
                <h2 class="section-title">Withdrawal Fees</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="fee_percentage" class="form-label">Percentage Fee <span class="text-danger">*</span></label>
                    <div class="input-with-prefix">
                        <input type="number" id="fee_percentage" name="fee_percentage" 
                               class="form-input @error('fee_percentage') is-invalid @enderror"
                               value="{{ old('fee_percentage', $rules['fee_percentage']) }}" 
                               min="0" max="100" step="0.01" required>
                        <span class="suffix">%</span>
                    </div>
                    <small class="form-helper">Percentage of withdrawal amount charged as fee</small>
                    @error('fee_percentage')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="fee_fixed" class="form-label">Fixed Fee <span class="text-danger">*</span></label>
                    <div class="input-with-prefix">
                        <span class="prefix">$</span>
                        <input type="number" id="fee_fixed" name="fee_fixed" 
                               class="form-input @error('fee_fixed') is-invalid @enderror"
                               value="{{ old('fee_fixed', $rules['fee_fixed']) }}" 
                               min="0" step="0.01" required>
                    </div>
                    <small class="form-helper">Fixed fee charged on every withdrawal (in addition to percentage)</small>
                    @error('fee_fixed')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <div style="background: #f0f9ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px;">
                        <p style="margin: 0; color: #1e40af; font-weight: 600; font-size: 14px;">
                            <i class="bi bi-info-circle"></i> Fee Calculation
                        </p>
                        <p style="margin: 8px 0 0 0; color: #3730a3; font-size: 13px;">
                            Total Fee = (Amount × Percentage%) + Fixed Fee
                        </p>
                        <p style="margin: 4px 0 0 0; color: #3730a3; font-size: 13px;">
                            User Receives = Amount - Total Fee
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i>
                <span>Save Rules</span>
            </button>
        </div>
    </form>
</div>

@push('styles')
<style>
    .form-section { background: white; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
    .section-header { display: flex; align-items: center; gap: 12px; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #e5e7eb; }
    .section-header i { color: #667eea; font-size: 1.25rem; }
    .section-title { margin: 0; color: #1f2937; font-weight: 700; font-size: 1.1rem; }

    .form-grid { display: grid; gap: 1.5rem; }
    @media (min-width: 768px) { .form-grid { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); } }

    .form-group { display: flex; flex-direction: column; }
    .form-label { margin-bottom: 0.5rem; font-weight: 600; color: #1f2937; font-size: 0.95rem; }
    .text-danger { color: #dc2626; }

    .input-with-prefix { display: flex; align-items: center; position: relative; }
    .input-with-prefix .prefix, .input-with-prefix .suffix { position: absolute; padding: 0 12px; color: #6b7280; font-weight: 600; font-size: 14px; }
    .input-with-prefix .prefix { left: 0; }
    .input-with-prefix .suffix { right: 0; }
    .input-with-prefix .form-input { padding-left: 36px; }
    .input-with-prefix .form-input.with-suffix { padding-right: 36px; }

    .form-input { padding: 0.75rem 1rem; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; transition: all 0.3s; }
    .form-input:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); outline: none; }
    .form-input.is-invalid { border-color: #dc2626; }

    .form-checkbox { display: flex; align-items: flex-start; gap: 10px; cursor: pointer; }
    .form-checkbox input[type="checkbox"] { margin-top: 4px; width: 18px; height: 18px; cursor: pointer; }
    .checkbox-label { font-weight: 600; color: #1f2937; }

    .form-helper { display: block; margin-top: 0.5rem; font-size: 0.8rem; color: #6b7280; }
    .form-error { display: block; margin-top: 0.25rem; font-size: 0.8rem; color: #dc2626; font-weight: 600; }

    .form-actions { margin-top: 2rem; display: flex; gap: 1rem; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3); }

    .admin-alert { padding: 1rem; border-radius: 8px; display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem; }
    .admin-alert.success { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #059669; }
    .admin-alert.error { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #7f1d1d; }
    .admin-alert i { font-size: 1.25rem; flex-shrink: 0; }
    .admin-alert-text { flex: 1; }
    .admin-alert-text ul { margin: 0; padding-left: 20px; }
</style>
@endpush

@endsection
