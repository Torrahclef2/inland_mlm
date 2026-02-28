@extends('layouts.admin')

@section('title', 'Edit Manual Payment Method')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.manual-payment-methods.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">Edit Payment Method</h1>
            <p class="topbar-subtitle mb-0">Update payment method details</p>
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
                    <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit: {{ $manualPaymentMethod->name }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.manual-payment-methods.update', $manualPaymentMethod->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Method Name -->
                        <div class="mb-4">
                            <label for="name" class="form-label fw-600">Method Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $manualPaymentMethod->name) }}" placeholder="e.g., Bank of America, Bitcoin Wallet" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Type -->
                        <div class="mb-4">
                            <label for="type" class="form-label fw-600">Payment Type <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required onchange="updateFieldsForType()">
                                <option value="">Select Type...</option>
                                @foreach ($types as $value => $label)
                                    <option value="{{ $value }}" {{ old('type', $manualPaymentMethod->type) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-600">Description</label>
                            <textarea name="description" id="description" class="summernote @error('description') is-invalid @enderror">{{ old('description', $manualPaymentMethod->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Payment Instructions -->
                        <div class="mb-4">
                            <label for="instructions" class="form-label fw-600">Payment Instructions</label>
                            <textarea name="instructions" id="instructions" class="summernote @error('instructions') is-invalid @enderror">{{ old('instructions', $manualPaymentMethod->instructions) }}</textarea>
                            @error('instructions')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">
                        <h6 class="mb-3">Payment Details</h6>

                        <!-- Bank Fields -->
                        <div id="bank-fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="account_holder" class="form-label fw-600">Account Holder</label>
                                    <input type="text" name="account_holder" id="account_holder" class="form-control @error('account_holder') is-invalid @enderror"
                                        value="{{ old('account_holder', $manualPaymentMethod->account_holder) }}" placeholder="Name on the account">
                                    @error('account_holder')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="account_number" class="form-label fw-600">Account Number</label>
                                    <input type="text" name="account_number" id="account_number" class="form-control @error('account_number') is-invalid @enderror"
                                        value="{{ old('account_number', $manualPaymentMethod->account_number) }}" placeholder="Bank account number">
                                    @error('account_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="bank_name" class="form-label fw-600">Bank Name</label>
                                    <input type="text" name="bank_name" id="bank_name" class="form-control @error('bank_name') is-invalid @enderror"
                                        value="{{ old('bank_name', $manualPaymentMethod->bank_name) }}" placeholder="Name of the bank">
                                    @error('bank_name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="bank_code" class="form-label fw-600">Bank Code</label>
                                    <input type="text" name="bank_code" id="bank_code" class="form-control @error('bank_code') is-invalid @enderror"
                                        value="{{ old('bank_code', $manualPaymentMethod->bank_code) }}" placeholder="Bank code/routing number">
                                    @error('bank_code')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <label for="ifsc_code" class="form-label fw-600">IFSC Code</label>
                                    <input type="text" name="ifsc_code" id="ifsc_code" class="form-control @error('ifsc_code') is-invalid @enderror"
                                        value="{{ old('ifsc_code', $manualPaymentMethod->ifsc_code) }}" placeholder="IFSC code (India)">
                                    @error('ifsc_code')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="swift_code" class="form-label fw-600">SWIFT Code</label>
                                    <input type="text" name="swift_code" id="swift_code" class="form-control @error('swift_code') is-invalid @enderror"
                                        value="{{ old('swift_code', $manualPaymentMethod->swift_code) }}" placeholder="SWIFT code (International)">
                                    @error('swift_code')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4 mb-4">
                                    <label for="routing_number" class="form-label fw-600">Routing Number</label>
                                    <input type="text" name="routing_number" id="routing_number" class="form-control @error('routing_number') is-invalid @enderror"
                                        value="{{ old('routing_number', $manualPaymentMethod->routing_number) }}" placeholder="Routing number (US)">
                                    @error('routing_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Crypto Fields -->
                        <div id="crypto-fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="crypto_currency" class="form-label fw-600">Cryptocurrency</label>
                                    <input type="text" name="crypto_currency" id="crypto_currency" class="form-control @error('crypto_currency') is-invalid @enderror"
                                        value="{{ old('crypto_currency', $manualPaymentMethod->crypto_currency) }}" placeholder="e.g., BTC, ETH, USDT">
                                    @error('crypto_currency')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="crypto_address" class="form-label fw-600">Wallet Address</label>
                                <textarea name="crypto_address" id="crypto_address" class="form-control @error('crypto_address') is-invalid @enderror"
                                    rows="2" placeholder="Crypto wallet address">{{ old('crypto_address', $manualPaymentMethod->crypto_address) }}</textarea>
                                @error('crypto_address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Mobile Money Fields -->
                        <div id="momo-fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="momo_provider" class="form-label fw-600">Provider</label>
                                    <input type="text" name="momo_provider" id="momo_provider" class="form-control @error('momo_provider') is-invalid @enderror"
                                        value="{{ old('momo_provider', $manualPaymentMethod->momo_provider) }}" placeholder="e.g., M-Pesa, Airtel Money">
                                    @error('momo_provider')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="momo_number" class="form-label fw-600">Phone Number</label>
                                    <input type="text" name="momo_number" id="momo_number" class="form-control @error('momo_number') is-invalid @enderror"
                                        value="{{ old('momo_number', $manualPaymentMethod->momo_number) }}" placeholder="Phone number for mobile money">
                                    @error('momo_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="mb-3">Payment Method Photo</h6>

                        <!-- Photo Upload -->
                        <div class="mb-4">
                            <label for="photo" class="form-label fw-600">Photo/Logo</label>
                            @if($manualPaymentMethod->photo)
                                <div class="mb-3">
                                    <img src="{{ asset('public/storage/' . $manualPaymentMethod->photo) }}" alt="Current photo" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                                    <button type="button" class="btn btn-sm btn-danger mt-2" onclick="deleteCurrentPhoto()">Delete Current Photo</button>
                                </div>
                            @endif
                            <div class="card border-dashed" style="border: 2px dashed #dee2e6; padding: 40px; text-align: center; cursor: pointer;" onclick="document.getElementById('photo').click();">
                                <i class="bi bi-cloud-upload" style="font-size: 2rem; color: #6c757d; margin-bottom: 10px;"></i>
                                <p class="mb-1 text-muted">Click to upload or drag and drop</p>
                                <p class="small text-muted">PNG, JPG, GIF up to 5MB</p>
                                <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" style="display: none;" accept="image/*" onchange="previewPhoto(this)">
                            </div>
                            <div id="photo-preview" style="display: none; margin-top: 15px;">
                                <img id="preview-image" src="" alt="Photo preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearPhoto()">Remove</button>
                            </div>
                            @error('photo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <!-- Status & Order -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                        {{ old('is_active', $manualPaymentMethod->is_active) ? 'checked' : '' }}
                                        style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                    <label class="form-check-label ms-2" for="is_active" style="cursor: pointer;">
                                        <strong>Active</strong>
                                        <small class="text-muted d-block mt-1">Enable this payment method</small>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="display_order" class="form-label fw-600">Display Order</label>
                                <input type="number" name="display_order" id="display_order" class="form-control @error('display_order') is-invalid @enderror"
                                    value="{{ old('display_order', $manualPaymentMethod->display_order) }}" min="0" placeholder="Lower numbers show first">
                                @error('display_order')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Submit Button -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Payment Method
                            </button>
                            <a href="{{ route('admin.manual-payment-methods.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Information</h6>
                </div>
                <div class="card-body p-4">
                    <p class="small text-muted mb-3"><strong>Created:</strong> {{ $manualPaymentMethod->created_at->format('M d, Y H:i') }}</p>
                    <p class="small text-muted mb-3"><strong>Updated:</strong> {{ $manualPaymentMethod->updated_at->format('M d, Y H:i') }}</p>
                    <p class="small text-muted"><strong>Status:</strong> {{ $manualPaymentMethod->is_active ? '✓ Active' : '✗ Inactive' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFieldsForType() {
        const type = document.getElementById('type').value;
        document.getElementById('bank-fields').style.display = type === 'bank' ? 'block' : 'none';
        document.getElementById('crypto-fields').style.display = type === 'crypto' ? 'block' : 'none';
        document.getElementById('momo-fields').style.display = type === 'momo' ? 'block' : 'none';
    }

    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('photo-preview').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function clearPhoto() {
        document.getElementById('photo').value = '';
        document.getElementById('photo-preview').style.display = 'none';
    }

    function deleteCurrentPhoto() {
        // Hide current photo
        const currentPhoto = document.querySelector('img[alt="Current photo"]');
        if (currentPhoto) {
            currentPhoto.parentElement.style.display = 'none';
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', updateFieldsForType);
</script>

<style>
    .fw-600 {
        font-weight: 600;
    }
</style>
@endsection
