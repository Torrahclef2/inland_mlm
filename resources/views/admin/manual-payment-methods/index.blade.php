@extends('layouts.admin')

@section('title', 'Manual Payment Methods')

@section('content')
<div class="admin-topbar">
    <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div>
                <h1 class="topbar-title mb-0">Manual Payment Methods</h1>
                <p class="topbar-subtitle mb-0">Add and manage manual payment methods (Bank, Crypto, etc.)</p>
            </div>
        </div>
        <a href="{{ route('admin.manual-payment-methods.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Method
        </a>
    </div>
</div>

<div class="admin-main">
    @if (session('success'))
        <div class="admin-alert success">
            <i class="bi bi-check-circle"></i>
            <span class="admin-alert-text">{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="admin-alert error">
            <i class="bi bi-exclamation-circle"></i>
            <span class="admin-alert-text">{{ session('error') }}</span>
        </div>
    @endif

    @if ($methods->count() > 0)
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom px-4 py-3">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> Payment Methods ({{ $methods->count() }})</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">ID</th>
                            <th style="width: 10%;">Photo</th>
                            <th style="width: 15%;">Method Name</th>
                            <th style="width: 12%;">Type</th>
                            <th style="width: 25%;">Details</th>
                            <th style="width: 8%;">Status</th>
                            <th style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($methods as $method)
                            <tr>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $method->id }}</span>
                                </td>
                                <td>
                                    @if ($method->photo)
                                        <img src="{{ asset('storage/' . $method->photo) }}" alt="{{ $method->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <div style="width: 50px; height: 50px; background-color: #f0f0f0; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-image" style="color: #ccc; font-size: 1.5rem;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $method->name }}</strong>
                                    @if ($method->description)
                                        <br><small class="text-muted">{{ Str::limit($method->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge" style="background-color: {{ $method->type === 'bank' ? '#3b82f6' : ($method->type === 'crypto' ? '#f59e0b' : ($method->type === 'momo' ? '#10b981' : '#8b5cf6')) }};">
                                        {{ ucfirst($method->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if ($method->type === 'bank')
                                        @if ($method->bank_name)
                                            <small class="text-muted">
                                                <i class="bi bi-bank"></i> {{ $method->bank_name }}<br>
                                                A/C: {{ $method->account_number ? '****' . substr($method->account_number, -4) : 'N/A' }}
                                            </small>
                                        @endif
                                    @elseif ($method->type === 'crypto')
                                        @if ($method->crypto_currency)
                                            <small class="text-muted">
                                                <i class="bi bi-coin"></i> {{ $method->crypto_currency }}<br>
                                                Address: {{ $method->crypto_address ? substr($method->crypto_address, 0, 20) . '...' : 'N/A' }}
                                            </small>
                                        @endif
                                    @elseif ($method->type === 'momo')
                                        @if ($method->momo_provider)
                                            <small class="text-muted">
                                                <i class="bi bi-phone"></i> {{ $method->momo_provider }}<br>
                                                Number: {{ $method->momo_number ? '****' . substr($method->momo_number, -4) : 'N/A' }}
                                            </small>
                                        @endif
                                    @else
                                        <small class="text-muted">Custom payment method</small>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.manual-payment-methods.toggle', $method->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $method->is_active ? 'btn-success' : 'btn-secondary' }}" title="Click to toggle">
                                            <i class="bi {{ $method->is_active ? 'bi-check-circle' : 'bi-x-circle' }}"></i>
                                            {{ $method->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.manual-payment-methods.show', $method->id) }}" class="btn btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.manual-payment-methods.edit', $method->id) }}" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.manual-payment-methods.destroy', $method->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="alert alert-info border-0" style="background: rgba(99, 102, 241, 0.1); border-left: 4px solid var(--primary-color);">
            <i class="bi bi-info-circle"></i> <strong>No Payment Methods</strong>
            <p class="mb-0 mt-2">Start by adding your first manual payment method. Click "Add New Method" above to get started.</p>
        </div>
    @endif
</div>
@endsection
