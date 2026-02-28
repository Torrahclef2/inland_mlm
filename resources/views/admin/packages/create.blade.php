@extends('layouts.admin')

@section('title', 'Create Package')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.packages.index') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Packages</span>
</a>

<div class="edit-container">
    <div class="edit-header">
        <div>
            <h1 class="edit-title">Create New Package</h1>
            <p class="edit-subtitle">Add a new MLM package to the system</p>
        </div>
    </div>

    @if ($errors->any())
    <div class="admin-alert error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div class="admin-alert-text">
            <strong>Please fix the following errors:</strong>
            <ul style="margin-top: 8px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form action="{{ route('admin.packages.store') }}" method="POST" class="edit-form">
        @csrf

        <!-- Basic Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-box-seam"></i>
                <h2 class="section-title">Basic Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="name" class="form-label">Package Name *</label>
                    <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" placeholder="e.g., Starter, Professional, Premium" required>
                    @error('name')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Package Price *</label>
                    <input type="number" id="price" name="price" class="form-input @error('price') is-invalid @enderror" 
                           value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                    @error('price')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="summernote @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Commission Structure -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-cash-stack"></i>
                <h2 class="section-title">Commission Structure</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="direct_referral_bonus" class="form-label">Direct Referral Bonus *</label>
                    <input type="number" id="direct_referral_bonus" name="direct_referral_bonus" 
                           class="form-input @error('direct_referral_bonus') is-invalid @enderror" 
                           value="{{ old('direct_referral_bonus') }}" placeholder="0.00" step="0.01" min="0" required>
                    <small class="form-helper">Commission earned from direct referrals</small>
                    @error('direct_referral_bonus')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="pair_commission" class="form-label">Pair Commission *</label>
                    <input type="number" id="pair_commission" name="pair_commission" 
                           class="form-input @error('pair_commission') is-invalid @enderror" 
                           value="{{ old('pair_commission') }}" placeholder="0.00" step="0.01" min="0" required>
                    <small class="form-helper">Commission from paired network sales</small>
                    @error('pair_commission')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capping_limit" class="form-label">Capping Limit (Optional)</label>
                    <input type="number" id="capping_limit" name="capping_limit" 
                           class="form-input @error('capping_limit') is-invalid @enderror" 
                           value="{{ old('capping_limit') }}" placeholder="0.00" step="0.01" min="0">
                    <small class="form-helper">Maximum earnings cap (leave empty for unlimited)</small>
                    @error('capping_limit')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Package Highlight -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-badge-check"></i>
                <h2 class="section-title">Highlight Settings</h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="hidden" name="is_popular" value="0">
                        <input type="checkbox" id="is_popular" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }}>
                        <span class="checkbox-label">Mark as Popular</span>
                        <small class="form-helper" style="display: block; margin-top: 6px;">Show "POPULAR" badge and highlight this package</small>
                    </label>
                </div>

                <div class="form-group">
                    <label for="billing_period" class="form-label">Billing Period</label>
                    <input type="text" id="billing_period" name="billing_period" class="form-input @error('billing_period') is-invalid @enderror" 
                           value="{{ old('billing_period', 'month') }}" placeholder="e.g., month, year, one-time">
                    @error('billing_period')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Package Status -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-toggle-on"></i>
                <h2 class="section-title">Status</h2>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked>
                    <span class="checkbox-label">Active</span>
                    <small class="form-helper" style="display: block; margin-top: 6px;">Make this package available for registration</small>
                </label>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.packages.index') }}" class="btn-secondary">
                <i class="bi bi-x-circle"></i>
                <span>Cancel</span>
            </a>
            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i>
                <span>Create Package</span>
            </button>
        </div>
    </form>
</div>


@endsection
