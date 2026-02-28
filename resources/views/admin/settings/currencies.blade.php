@extends('layouts.admin')

@section('title', 'Currency Settings')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    .currency-card {
        background: white;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .currency-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    
    .currency-card.active {
        background: rgba(99, 102, 241, 0.05);
        border-color: #6366f1;
    }
    
    .currency-info h3 {
        margin: 0 0 4px 0;
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
    }
    
    .currency-info p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }
    
    .currency-badge {
        background: #f1f5f9;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
    }
    
    .currency-badge.active {
        background: #6366f1;
        color: white;
    }
</style>
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Currency Settings
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">Manage currencies and set the default currency for your platform</p>
</div>


<!-- Add New Currency Section -->
<div class="form-section">
    <div class="section-header">
        <i class="bi bi-plus-circle"></i>
        <h2 class="section-title">Add New Currency</h2>
    </div>

    <form action="{{ route('admin.settings.currencies.store') }}" method="POST" style="max-width: 700px;">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label for="currency_code" class="form-label">Currency Code *</label>
                <input type="text" id="currency_code" name="code" class="form-input @error('code') is-invalid @enderror" 
                    placeholder="USD, EUR, GBP, etc." 
                    maxlength="3" 
                    style="text-transform: uppercase;" required>
                <small class="form-helper">3-letter ISO currency code</small>
                @error('code')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="currency_name" class="form-label">Currency Name *</label>
                <input type="text" id="currency_name" name="name" class="form-input @error('name') is-invalid @enderror" 
                    placeholder="US Dollar, Euro, British Pound" required>
                <small class="form-helper">Full name of the currency</small>
                @error('name')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="currency_symbol" class="form-label">Currency Symbol *</label>
                <input type="text" id="currency_symbol" name="symbol" class="form-input @error('symbol') is-invalid @enderror" 
                    placeholder="$, €, £, ¥" 
                    maxlength="3" required>
                <small class="form-helper">Currency symbol or abbreviation</small>
                @error('symbol')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="exchange_rate" class="form-label">Exchange Rate (to Base) *</label>
                <input type="number" id="exchange_rate" name="exchange_rate" class="form-input @error('exchange_rate') is-invalid @enderror" 
                    placeholder="1.00" 
                    step="0.0001" 
                    min="0.0001" required>
                <small class="form-helper">Exchange rate relative to base currency</small>
                @error('exchange_rate')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label class="form-checkbox">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span class="checkbox-label">Activate Currency</span>
                </label>
            </div>
        </div>

        <button type="submit" class="btn-primary" style="margin-top: 16px;">
            <i class="bi bi-plus-circle"></i>
            <span>Add Currency</span>
        </button>
    </form>
</div>

<!-- Available Currencies Section -->
<div class="form-section">
    <div class="section-header">
        <i class="bi bi-list-ul"></i>
        <h2 class="section-title">Available Currencies</h2>
    </div>

    @if($currencies && count($currencies) > 0)
        <form action="{{ route('admin.settings.currencies.update-default') }}" method="POST">
            @csrf
            
            <div style="display: grid; gap: 12px; margin-bottom: 24px;">
                @foreach($currencies as $currency)
                <label class="currency-card {{ $currency->id === ($defaultCurrency->id ?? null) ? 'active' : '' }}">
                    <div class="currency-info">
                        <h3>{{ $currency->code }} - {{ $currency->name }}</h3>
                        <p>{{ $currency->symbol }} • Exchange Rate: {{ number_format($currency->exchange_rate, 4) }}</p>
                    </div>
                    <input type="radio" name="default_currency_id" value="{{ $currency->id }}" 
                        {{ $currency->id === ($defaultCurrency->id ?? null) ? 'checked' : '' }} 
                        style="margin-right: 16px; cursor: pointer;">
                </label>
                @endforeach
            </div>

            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i>
                <span>Set as Default</span>
            </button>
        </form>
    @else
        <div style="text-align: center; padding: 40px 20px;">
            <i class="bi bi-inbox" style="font-size: 48px; color: #cbd5e1; display: block; margin-bottom: 16px;"></i>
            <p style="color: #64748b; margin: 0;">No currencies added yet. Add one above to get started.</p>
        </div>
    @endif
</div>

<!-- Current Settings -->
<div class="form-section">
    <div class="section-header">
        <i class="bi bi-gear"></i>
        <h2 class="section-title">Current Settings</h2>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Default Currency</p>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">
                {{ $defaultCurrency->code ?? 'Not Set' }} 
                <span style="font-size: 16px; color: #64748b;">{{ $defaultCurrency->symbol ?? '' }}</span>
            </h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Currencies</p>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">
                {{ count($currencies ?? []) }}
            </h3>
        </div>

        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Active Currencies</p>
            <h3 style="margin: 0; font-size: 20px; font-weight: 700; color: #0f172a;">
                {{ ($currencies ?? collect())->where('is_active', true)->count() }}
            </h3>
        </div>
    </div>
</div>

<script>
// Auto-uppercase currency code input
document.getElementById('currency_code').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script>
@endsection
