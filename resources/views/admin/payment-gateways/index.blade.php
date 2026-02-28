@extends('layouts.admin')

@section('title', 'Payment Gateways')

@section('content')
<div class="admin-topbar">
    <h1 class="topbar-title">Payment Gateways</h1>
    <p class="topbar-subtitle">Configure payment processing methods for your MLM platform</p>
</div>

<div class="admin-main">
    @if (session('error'))
        <div class="admin-alert error">
            <i class="bi bi-exclamation-circle"></i>
            <span class="admin-alert-text">{{ session('error') }}</span>
        </div>
    @endif

    <div class="row g-4">
        @foreach ($gateways as $key => $gateway)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0 payment-gateway-card" style="transition: all 0.3s ease;">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-3">
                            <div style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 12px;">
                                <i class="bi {{ $gateway['icon'] }}"></i>
                            </div>
                            <h5 class="card-title mb-1">{{ $gateway['name'] }}</h5>
                            <p class="card-text text-muted small mb-3">{{ $gateway['description'] }}</p>
                        </div>

                        <div class="mb-3">
                            @if ($gateway['enabled'])
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle"></i> Enabled
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="bi bi-dash-circle"></i> Disabled
                                </span>
                            @endif
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('admin.payment-gateways.' . $key) }}" class="btn btn-sm btn-outline-primary w-100">
                                <i class="bi bi-gear"></i> Configure
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
    .payment-gateway-card {
        cursor: pointer;
    }

    .payment-gateway-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .card-title {
        color: #1e293b;
        font-weight: 600;
    }
</style>
@endsection
