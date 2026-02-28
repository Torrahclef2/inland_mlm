@extends('layouts.admin')

@section('title', 'Packages')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
            Packages Management
        </h2>
        <p style="margin: 8px 0 0 0; color: #64748b; font-size: 14px;">Manage MLM packages and commission plans</p>
    </div>
    <a href="{{ route('admin.packages.create') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%); color: white; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);">
        <i class="bi bi-plus-circle"></i>
        <span>Create Package</span>
    </a>
</div>

@if($packages->count())
<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>Package Name</th>
                <th>Price</th>
                <th>Referral Bonus</th>
                <th>Pair Commission</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($packages as $package)
            <tr>
                <td>
                    <div style="font-weight: 600; color: #0f172a;">{{ $package->name }}</div>
                    <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">
                        {{ Str::limit($package->description, 50) }}
                    </div>
                </td>
                <td>
                    <span style="font-weight: 600; color: #0f172a;">{{ currency($package->price) }}</span>
                </td>
                <td>
                    <span style="font-weight: 500; color: #6366f1;">{{ currency($package->direct_referral_bonus) }}</span>
                </td>
                <td>
                    <span style="font-weight: 500; color: #ec4899;">{{ currency($package->pair_commission) }}</span>
                </td>
                <td>
                    <span class="status-badge {{ $package->is_active ? 'active' : 'inactive' }}">
                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="{{ route('admin.packages.show', $package->id) }}" class="action-btn">
                            <i class="bi bi-eye"></i>
                            <span>View</span>
                        </a>
                        <a href="{{ route('admin.packages.edit', $package->id) }}" class="action-btn">
                            <i class="bi bi-pencil"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this package?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn" style="color: #ef4444;">
                                <i class="bi bi-trash"></i>
                                <span>Delete</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($packages instanceof \Illuminate\Pagination\Paginator || $packages instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="pagination">
    {{ $packages->links() }}
</div>
@endif

@else
<div class="admin-table">
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-box-seam"></i>
        </div>
        <div class="empty-state-title">No Packages Yet</div>
        <div class="empty-state-text">Create your first MLM package to get started.</div>
        <div style="margin-top: 16px;">
            <a href="{{ route('admin.packages.create') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: #6366f1; color: white; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 13px;">
                <i class="bi bi-plus-circle"></i>
                <span>Create First Package</span>
            </a>
        </div>
    </div>
</div>
@endif
@endsection
