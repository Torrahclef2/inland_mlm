@extends('layouts.admin')

@section('title', 'Edit Package - ' . $package->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.packages.show', $package->id) }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Package</span>
</a>

<div class="edit-container">
    <div class="edit-header">
        <div>
            <h1 class="edit-title">Edit Package</h1>
            <p class="edit-subtitle">Update package information and commission structure</p>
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

    <form action="{{ route('admin.packages.update', $package->id) }}" method="POST" class="edit-form">
        @csrf
        @method('PUT')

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
                           value="{{ old('name', $package->name) }}" required>
                    @error('name')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="price" class="form-label">Package Price *</label>
                    <input type="number" id="price" name="price" class="form-input @error('price') is-invalid @enderror" 
                           value="{{ old('price', $package->price) }}" step="0.01" min="0" required>
                    @error('price')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="summernote @error('description') is-invalid @enderror">{{ old('description', $package->description) }}</textarea>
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
                           value="{{ old('direct_referral_bonus', $package->direct_referral_bonus) }}" step="0.01" min="0" required>
                    @error('direct_referral_bonus')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="pair_commission" class="form-label">Pair Commission *</label>
                    <input type="number" id="pair_commission" name="pair_commission" 
                           class="form-input @error('pair_commission') is-invalid @enderror" 
                           value="{{ old('pair_commission', $package->pair_commission) }}" step="0.01" min="0" required>
                    @error('pair_commission')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="capping_limit" class="form-label">Capping Limit (Optional)</label>
                    <input type="number" id="capping_limit" name="capping_limit" 
                           class="form-input @error('capping_limit') is-invalid @enderror" 
                           value="{{ old('capping_limit', $package->capping_limit) }}" step="0.01" min="0">
                    <small class="form-helper">Leave empty for unlimited capping</small>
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
                        <input type="checkbox" id="is_popular" name="is_popular" value="1" 
                               @if(old('is_popular', $package->is_popular))checked @endif>
                        <span class="checkbox-label">Mark as Popular</span>
                        <small class="form-helper" style="display: block; margin-top: 6px;">Show "POPULAR" badge and highlight this package</small>
                    </label>
                </div>

                <div class="form-group">
                    <label for="billing_period" class="form-label">Billing Period</label>
                    <input type="text" id="billing_period" name="billing_period" class="form-input @error('billing_period') is-invalid @enderror" 
                           value="{{ old('billing_period', $package->billing_period ?? 'month') }}" placeholder="e.g., month, year, one-time">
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
                    <input type="checkbox" id="is_active" name="is_active" value="1" 
                           {{ old('is_active', $package->is_active) ? 'checked' : '' }}>
                    <span class="checkbox-label">Active</span>
                    <small class="form-helper" style="display: block; margin-top: 6px;">Enable or disable this package for new registrations</small>
                </label>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.packages.show', $package->id) }}" class="btn-secondary">
                <i class="bi bi-x-circle"></i>
                <span>Cancel</span>
            </a>
            <button type="submit" class="btn-primary">
                <i class="bi bi-check-circle"></i>
                <span>Save Changes</span>
            </button>
        </div>
    </form>
</div>


@endsection
