@extends('layouts.admin')

@section('title', 'Commission Levels Configuration')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <div>
            <h1 class="topbar-title mb-0">Commission Levels</h1>
            <p class="topbar-subtitle mb-0">Configure multi-level referral commission structure</p>
        </div>
    </div>
</div>

<div class="admin-main">
    @if (session('error'))
        <div class="admin-alert error">
            <i class="bi bi-exclamation-circle"></i>
            <span class="admin-alert-text">{{ session('error') }}</span>
        </div>
    @endif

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

    <!-- Info Box -->
    <div class="info-box" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
        <div style="display: flex; gap: 12px;">
            <i class="bi bi-info-circle" style="color: #0284c7; font-size: 20px; flex-shrink: 0;"></i>
            <div>
                <p style="margin: 0; color: #0c4a6e; font-weight: 600; margin-bottom: 8px;">Multi-Level Commission System</p>
                <p style="margin: 0; color: #0369a1; font-size: 13px;">
                    Users earn commissions from their entire referral network across 5 levels. When a new user is registered, all ancestors up the tree receive commissions based on their level and configured percentage.
                </p>
                <p style="margin: 8px 0 0 0; color: #0369a1; font-size: 13px;">
                    <strong>Total must not exceed 100%</strong> - Adjust percentages to control your payout structure.
                </p>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.commission-levels.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Commission Levels Configuration -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-diagram-3"></i>
                <h2 class="section-title">Referral Commission Levels</h2>
            </div>

            @foreach($levels as $levelNum => $levelData)
            <div class="level-card">
                <div class="level-header">
                    <div class="level-info">
                        <h3 class="level-title">Level {{ $levelNum }}</h3>
                        <p class="level-desc">{{ $levelData['description'] }}</p>
                    </div>
                    <label class="form-checkbox">
                        <input type="checkbox" name="level_{{ $levelNum }}_enabled" value="1" 
                               {{ $levelData['enabled'] ? 'checked' : '' }}>
                        <span class="checkbox-label">Enabled</span>
                    </label>
                </div>

                <div class="level-body">
                    <div class="form-group">
                        <label for="level_{{ $levelNum }}_percentage" class="form-label">
                            Commission Percentage <span class="text-danger">*</span>
                        </label>
                        <div class="input-with-suffix">
                            <input type="number" 
                                   id="level_{{ $levelNum }}_percentage" 
                                   name="level_{{ $levelNum }}_percentage" 
                                   class="form-input @error('level_' . $levelNum . '_percentage') is-invalid @enderror"
                                   value="{{ old('level_' . $levelNum . '_percentage', $levelData['percentage']) }}" 
                                   min="0" max="100" step="0.1" required
                                   placeholder="0.00">
                            <span class="suffix">%</span>
                        </div>
                        <small class="form-helper">Percentage of new user's package price paid as commission</small>
                        @error('level_' . $levelNum . '_percentage')
                        <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="level-example">
                        <p style="margin: 0; color: #6b7280; font-size: 13px;">
                            <strong>Example:</strong> If Level {{ $levelNum }} = {{ $levelData['percentage'] }}% and a new user buys a {{ currency(1000) }} package, 
                            their Level {{ $levelNum }} ancestors earn {{ currency(($levelData['percentage'] / 100) * 1000) }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Total Display -->
            <div class="total-box">
                <div class="total-row">
                    <span class="total-label">Total Commission Percentage:</span>
                    <span class="total-value" id="totalPercentage">0%</span>
                </div>
                <div class="status-indicator">
                    <span id="statusText">Calculating...</span>
                </div>
            </div>
        </div>

        <!-- Example Structure -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-diagram-2"></i>
                <h2 class="section-title">Commission Flow Example</h2>
            </div>

            <div class="example-structure">
                <div class="example-level">
                    <div class="example-label">Level 1 (You)</div>
                    <div class="example-person">Your Recruits</div>
                </div>
                <div class="example-arrow">↓</div>
                <div class="example-level">
                    <div class="example-label">Level 2</div>
                    <div class="example-person">Their Recruits</div>
                </div>
                <div class="example-arrow">↓</div>
                <div class="example-level">
                    <div class="example-label">Level 3</div>
                    <div class="example-person">Their Recruits</div>
                </div>
                <div class="example-arrow">↓</div>
                <div class="example-level" style="opacity: 0.6;">
                    <div class="example-label">Level 4 & 5</div>
                    <div class="example-person">Deeper Network</div>
                </div>
            </div>

            <div class="note-box">
                <p>When a new user at any level purchases a package, <strong>all ancestors up the tree</strong> receive commissions based on their respective level percentages.</p>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i>
                <span>Save Commission Levels</span>
            </button>
        </div>
    </form>
</div>

@push('styles')
<style>
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e5e7eb;
    }

    .section-header i {
        color: #667eea;
        font-size: 24px;
    }

    .section-title {
        margin: 0;
        color: #1f2937;
        font-weight: 700;
        font-size: 18px;
    }

    .level-card {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 16px;
        transition: all 0.3s;
    }

    .level-card:hover {
        border-color: #667eea;
        background: #f8f7ff;
    }

    .level-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .level-info h3 {
        margin: 0;
        color: #1f2937;
        font-weight: 700;
        font-size: 16px;
    }

    .level-desc {
        margin: 4px 0 0 0;
        color: #6b7280;
        font-size: 13px;
    }

    .level-body {
        padding-top: 12px;
    }

    .form-group {
        margin-bottom: 12px;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        color: #1f2937;
        font-weight: 600;
        font-size: 14px;
    }

    .text-danger {
        color: #dc2626;
    }

    .input-with-suffix {
        position: relative;
        display: flex;
        align-items: center;
    }

    .form-input {
        width: 100%;
        padding: 10px 40px 10px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .suffix {
        position: absolute;
        right: 12px;
        color: #6b7280;
        font-weight: 600;
        pointer-events: none;
    }

    .form-helper {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #6b7280;
    }

    .form-checkbox {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .form-checkbox input[type="checkbox"] {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .checkbox-label {
        font-weight: 600;
        color: #1f2937;
        font-size: 14px;
    }

    .level-example {
        background: white;
        border-left: 3px solid #667eea;
        padding: 12px;
        border-radius: 6px;
        margin-top: 12px;
    }

    .total-box {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        padding: 20px;
        margin-top: 24px;
        color: white;
    }

    .total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .total-label {
        font-size: 16px;
        font-weight: 600;
    }

    .total-value {
        font-size: 24px;
        font-weight: 700;
    }

    .status-indicator {
        padding: 8px 12px;
        border-radius: 6px;
        background: rgba(255,255,255,0.2);
        color: white;
        font-size: 14px;
        font-weight: 600;
    }

    .example-structure {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 12px;
        margin: 20px 0;
        align-items: center;
    }

    .example-level {
        background: #f3f4f6;
        border: 2px solid #667eea;
        border-radius: 8px;
        padding: 12px;
        text-align: center;
    }

    .example-label {
        color: #667eea;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .example-person {
        color: #1f2937;
        font-size: 13px;
        font-weight: 500;
    }

    .example-arrow {
        color: #667eea;
        font-size: 24px;
        text-align: center;
        font-weight: 700;
    }

    .note-box {
        background: #fef3c7;
        border: 1px solid #fcd34d;
        border-radius: 8px;
        padding: 12px;
        margin-top: 12px;
    }

    .note-box p {
        margin: 0;
        color: #854d0e;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
    }

    .admin-alert {
        padding: 16px;
        border-radius: 8px;
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
    }

    .admin-alert.success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #059669;
    }

    .admin-alert.error {
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        color: #7f1d1d;
    }

    .admin-alert i {
        font-size: 20px;
        flex-shrink: 0;
    }

    .admin-alert-text {
        flex: 1;
    }

    .admin-alert-text ul {
        margin: 8px 0 0 0;
        padding-left: 20px;
    }

    .info-box {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }

    @media (max-width: 768px) {
        .level-header {
            flex-direction: column;
            gap: 12px;
        }

        .example-structure {
            grid-template-columns: 1fr;
            gap: 8px;
        }

        .example-arrow {
            transform: rotate(90deg);
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    
    function calculateTotal() {
        let total = 0;
        for (let i = 1; i <= 5; i++) {
            const checkbox = document.querySelector(`input[name="level_${i}_enabled"]`);
            const percentage = parseFloat(document.querySelector(`input[name="level_${i}_percentage"]`).value) || 0;
            
            if (checkbox.checked) {
                total += percentage;
            }
        }
        
        const totalElement = document.getElementById('totalPercentage');
        const statusElement = document.getElementById('statusText');
        
        totalElement.textContent = total.toFixed(1) + '%';
        
        if (total > 100) {
            statusElement.textContent = '⚠️ Total exceeds 100% - Please adjust';
            statusElement.parentElement.style.background = 'rgba(239, 68, 68, 0.2)';
        } else if (total === 100) {
            statusElement.textContent = '✓ Perfect - All commission allocated';
            statusElement.parentElement.style.background = 'rgba(16, 185, 129, 0.2)';
        } else {
            statusElement.textContent = '○ ' + (100 - total).toFixed(1) + '% unallocated';
            statusElement.parentElement.style.background = 'rgba(255, 255, 255, 0.2)';
        }
    }
    
    // Listen to all inputs
    form.querySelectorAll('input[type="number"], input[type="checkbox"]').forEach(input => {
        input.addEventListener('change', calculateTotal);
        input.addEventListener('input', calculateTotal);
    });
    
    // Initial calculation
    calculateTotal();
});
</script>
@endpush

@endsection
