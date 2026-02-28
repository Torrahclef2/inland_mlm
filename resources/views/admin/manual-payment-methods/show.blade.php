@extends('layouts.admin')

@section('title', 'View Payment Method')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; gap: 12px;">
        <a href="{{ route('admin.manual-payment-methods.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <div>
            <h1 class="topbar-title mb-0">{{ $manualPaymentMethod->name }}</h1>
            <p class="topbar-subtitle mb-0">Payment Method Details</p>
        </div>
    </div>
</div>

<div class="admin-main">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <h5 class="mb-0">
                            <span class="badge" style="background-color: {{ $manualPaymentMethod->type === 'bank' ? '#3b82f6' : ($manualPaymentMethod->type === 'crypto' ? '#f59e0b' : ($manualPaymentMethod->type === 'momo' ? '#10b981' : '#8b5cf6')) }};">
                                {{ ucfirst($manualPaymentMethod->type) }}
                            </span>
                        </h5>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('admin.manual-payment-methods.edit', $manualPaymentMethod->id) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.manual-payment-methods.destroy', $manualPaymentMethod->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <!-- Photo/Logo -->
                    @if ($manualPaymentMethod->photo)
                        <div class="mb-4 text-center">
                            <img src="{{ asset('storage/' . $manualPaymentMethod->photo) }}" alt="{{ $manualPaymentMethod->name }}" style="max-width: 300px; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                        </div>
                    @endif

                    <!-- Basic Info -->
                    <div class="mb-4">
                        <h6 class="text-muted text-uppercase fw-600 mb-3">Basic Information</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Method Name</p>
                                <p class="mb-0"><strong>{{ $manualPaymentMethod->name }}</strong></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="text-muted small mb-1">Type</p>
                                <p class="mb-0">
                                    <span class="badge" style="background-color: {{ $manualPaymentMethod->type === 'bank' ? '#3b82f6' : ($manualPaymentMethod->type === 'crypto' ? '#f59e0b' : ($manualPaymentMethod->type === 'momo' ? '#10b981' : '#8b5cf6')) }};">
                                        {{ ucfirst($manualPaymentMethod->type) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    @if ($manualPaymentMethod->description)
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase fw-600 mb-2">Description</h6>
                            <p class="mb-0">{{ $manualPaymentMethod->description }}</p>
                        </div>
                    @endif

                    @if ($manualPaymentMethod->instructions)
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase fw-600 mb-2">Payment Instructions</h6>
                            <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
                                <p class="mb-0">{{ nl2br(e($manualPaymentMethod->instructions)) }}</p>
                            </div>
                        </div>
                    @endif

                    <hr class="my-4">

                    <!-- Payment Details -->
                    @if ($manualPaymentMethod->type === 'bank')
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase fw-600 mb-3">Bank Details</h6>
                            <div class="row">
                                @if ($manualPaymentMethod->account_holder)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Account Holder</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->account_holder }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->bank_name)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Bank Name</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->bank_name }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->account_number)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Account Number</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->account_number }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->bank_code)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Bank Code</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->bank_code }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->ifsc_code)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">IFSC Code</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->ifsc_code }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->swift_code)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">SWIFT Code</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->swift_code }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->routing_number)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Routing Number</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->routing_number }}</strong></p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @elseif ($manualPaymentMethod->type === 'crypto')
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase fw-600 mb-3">Cryptocurrency Details</h6>
                            <div class="row">
                                @if ($manualPaymentMethod->crypto_currency)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Cryptocurrency</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->crypto_currency }}</strong></p>
                                    </div>
                                @endif
                            </div>
                            @if ($manualPaymentMethod->crypto_address)
                                <div class="mb-3">
                                    <p class="text-muted small mb-1">Wallet Address</p>
                                    <div class="alert alert-light border mb-0">
                                        <code class="small">{{ $manualPaymentMethod->crypto_address }}</code>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @elseif ($manualPaymentMethod->type === 'momo')
                        <div class="mb-4">
                            <h6 class="text-muted text-uppercase fw-600 mb-3">Mobile Money Details</h6>
                            <div class="row">
                                @if ($manualPaymentMethod->momo_provider)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Provider</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->momo_provider }}</strong></p>
                                    </div>
                                @endif
                                @if ($manualPaymentMethod->momo_number)
                                    <div class="col-md-6 mb-3">
                                        <p class="text-muted small mb-1">Phone Number</p>
                                        <p class="mb-0"><strong>{{ $manualPaymentMethod->momo_number }}</strong></p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Status</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <p class="text-muted small mb-1">Active Status</p>
                        @if ($manualPaymentMethod->is_active)
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle"></i> Active
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                <i class="bi bi-x-circle"></i> Inactive
                            </span>
                        @endif
                    </div>
                    <div class="mb-3">
                        <p class="text-muted small mb-1">Display Order</p>
                        <p class="mb-0"><strong>{{ $manualPaymentMethod->display_order }}</strong></p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mt-3">
                <div class="card-header bg-white border-bottom px-4 py-3">
                    <h6 class="mb-0"><i class="bi bi-clock"></i> Dates</h6>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-1">Created</p>
                    <p class="mb-3"><strong>{{ $manualPaymentMethod->created_at->format('M d, Y H:i') }}</strong></p>
                    <p class="text-muted small mb-1">Last Updated</p>
                    <p class="mb-0"><strong>{{ $manualPaymentMethod->updated_at->format('M d, Y H:i') }}</strong></p>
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
