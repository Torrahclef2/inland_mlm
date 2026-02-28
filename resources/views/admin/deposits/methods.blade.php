@extends('layouts.admin')

@section('title', 'Deposit Methods')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    .method-card {
        background: white;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.2s ease;
    }
    
    .method-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    
    .method-card.disabled {
        opacity: 0.6;
        background: #f8fafc;
    }
    
    .method-icon {
        width: 56px;
        height: 56px;
        background: #f0f4ff;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #6366f1;
        margin-right: 16px;
    }
    
    .method-info h3 {
        margin: 0 0 4px 0;
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
    }
    
    .method-info p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }
    
    .status-toggle {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .toggle-switch {
        position: relative;
        width: 50px;
        height: 26px;
    }
    
    .toggle-switch input {
        display: none;
    }
    
    .toggle-label {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #cbd5e1;
        border-radius: 13px;
        transition: 0.3s;
    }
    
    .toggle-switch input:checked + .toggle-label {
        background-color: #10b981;
    }
    
    .toggle-label:after {
        content: '';
        position: absolute;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background-color: white;
        top: 2px;
        left: 2px;
        transition: 0.3s;
    }
    
    .toggle-switch input:checked + .toggle-label:after {
        left: 26px;
    }
</style>
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Deposit Methods
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">Configure and manage available payment methods for deposits</p>
</div>

@if(session('success'))
<div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 8px; padding: 12px 16px; margin: 24px 0; display: flex; gap: 12px; align-items: flex-start;">
    <i class="bi bi-check-circle-fill" style="color: #10b981; font-size: 18px; margin-top: 2px;"></i>
    <div style="color: #10b981; font-weight: 500;">{{ session('success') }}</div>
</div>
@endif

<!-- Available Methods -->
<div class="form-section">
    <div class="section-header">
        <i class="bi bi-credit-card"></i>
        <h2 class="section-title">Payment Methods</h2>
    </div>

    <div style="display: grid; gap: 12px;">
        <!-- Bank Transfer -->
        <form action="{{ route('admin.deposits.update-method', 'bank_transfer') }}" method="POST" class="method-card">
            @csrf
            <div style="display: flex; align-items: center; flex: 1;">
                <div class="method-icon">
                    <i class="bi bi-bank"></i>
                </div>
                <div class="method-info">
                    <h3>Bank Transfer</h3>
                    <p>Direct bank account deposits</p>
                </div>
            </div>
            <div class="status-toggle">
                <span style="color: #64748b; font-size: 13px;">{{ ($methods['bank_transfer'] ?? false) ? 'Enabled' : 'Disabled' }}</span>
                <label class="toggle-switch">
                    <input type="checkbox" name="enabled" value="1" {{ ($methods['bank_transfer'] ?? false) ? 'checked' : '' }} onchange="this.form.submit();">
                    <label class="toggle-label"></label>
                </label>
            </div>
        </form>

        <!-- Credit Card -->
        <form action="{{ route('admin.deposits.update-method', 'credit_card') }}" method="POST" class="method-card">
            @csrf
            <div style="display: flex; align-items: center; flex: 1;">
                <div class="method-icon">
                    <i class="bi bi-credit-card"></i>
                </div>
                <div class="method-info">
                    <h3>Credit Card</h3>
                    <p>Visa, Mastercard, and American Express</p>
                </div>
            </div>
            <div class="status-toggle">
                <span style="color: #64748b; font-size: 13px;">{{ ($methods['credit_card'] ?? false) ? 'Enabled' : 'Disabled' }}</span>
                <label class="toggle-switch">
                    <input type="checkbox" name="enabled" value="1" {{ ($methods['credit_card'] ?? false) ? 'checked' : '' }} onchange="this.form.submit();">
                    <label class="toggle-label"></label>
                </label>
            </div>
        </form>

        <!-- E-Wallet -->
        <form action="{{ route('admin.deposits.update-method', 'wallet') }}" method="POST" class="method-card">
            @csrf
            <div style="display: flex; align-items: center; flex: 1;">
                <div class="method-icon">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="method-info">
                    <h3>E-Wallet</h3>
                    <p>PayPal, Apple Pay, Google Pay</p>
                </div>
            </div>
            <div class="status-toggle">
                <span style="color: #64748b; font-size: 13px;">{{ ($methods['wallet'] ?? false) ? 'Enabled' : 'Disabled' }}</span>
                <label class="toggle-switch">
                    <input type="checkbox" name="enabled" value="1" {{ ($methods['wallet'] ?? false) ? 'checked' : '' }} onchange="this.form.submit();">
                    <label class="toggle-label"></label>
                </label>
            </div>
        </form>

        <!-- Cryptocurrency -->
        <form action="{{ route('admin.deposits.update-method', 'crypto') }}" method="POST" class="method-card">
            @csrf
            <div style="display: flex; align-items: center; flex: 1;">
                <div class="method-icon">
                    <i class="bi bi-coin"></i>
                </div>
                <div class="method-info">
                    <h3>Cryptocurrency</h3>
                    <p>Bitcoin, Ethereum, and other cryptos</p>
                </div>
            </div>
            <div class="status-toggle">
                <span style="color: #64748b; font-size: 13px;">{{ ($methods['crypto'] ?? false) ? 'Enabled' : 'Disabled' }}</span>
                <label class="toggle-switch">
                    <input type="checkbox" name="enabled" value="1" {{ ($methods['crypto'] ?? false) ? 'checked' : '' }} onchange="this.form.submit();">
                    <label class="toggle-label"></label>
                </label>
            </div>
        </form>
    </div>
</div>

<!-- Method Configuration -->
<div class="form-section">
    <div class="section-header">
        <i class="bi bi-sliders"></i>
        <h2 class="section-title">Method Configuration</h2>
    </div>

    <form action="{{ route('admin.deposits.configure-methods') }}" method="POST" style="max-width: 900px;">
        @csrf

        <div class="form-grid">
            <div class="form-group">
                <label for="min_deposit" class="form-label">Minimum Deposit Amount ($)</label>
                <input type="number" id="min_deposit" name="min_deposit" class="form-input @error('min_deposit') is-invalid @enderror" 
                    value="{{ $config['min_deposit'] ?? 10 }}" 
                    min="1" step="1" required>
                <small class="form-helper">Minimum amount users can deposit</small>
                @error('min_deposit')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="max_deposit" class="form-label">Maximum Deposit Amount ($)</label>
                <input type="number" id="max_deposit" name="max_deposit" class="form-input @error('max_deposit') is-invalid @enderror" 
                    value="{{ $config['max_deposit'] ?? 50000 }}" 
                    min="1" step="1" required>
                <small class="form-helper">Maximum amount users can deposit at once</small>
                @error('max_deposit')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="auto_approve" class="form-label">Auto-Approve Deposits</label>
                <label class="form-checkbox">
                    <input type="checkbox" name="auto_approve" value="1" {{ ($config['auto_approve'] ?? false) ? 'checked' : '' }}>
                    <span class="checkbox-label">Automatically approve deposits above verification limit</span>
                </label>
                <small class="form-helper">Enable to automatically approve smaller deposits</small>
            </div>

            <div class="form-group">
                <label for="processing_fee" class="form-label">Processing Fee (%)</label>
                <input type="number" id="processing_fee" name="processing_fee" class="form-input @error('processing_fee') is-invalid @enderror" 
                    value="{{ $config['processing_fee'] ?? 0 }}" 
                    min="0" step="0.01">
                <small class="form-helper">Percentage fee charged on each deposit</small>
                @error('processing_fee')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 16px;">
            <i class="bi bi-check-circle"></i>
            <span>Save Configuration</span>
        </button>
    </form>
</div>

<!-- Method Statistics -->
<div style="margin-top: 40px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
    <h3 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #0f172a;">
        <i class="bi bi-graph-up"></i> Method Statistics
    </h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Bank Transfers</p>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">{{ $stats['bank_transfer'] ?? 0 }}</h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Credit Cards</p>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">{{ $stats['credit_card'] ?? 0 }}</h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">E-Wallets</p>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">{{ $stats['wallet'] ?? 0 }}</h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Crypto</p>
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">{{ $stats['crypto'] ?? 0 }}</h3>
        </div>
    </div>
</div>
@endsection
