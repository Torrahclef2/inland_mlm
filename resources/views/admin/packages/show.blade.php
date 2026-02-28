@extends('layouts.admin')

@section('title', 'Package Details - ' . $package->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.packages.index') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Packages</span>
</a>

<div style="max-width: 900px;">
    <!-- Package Header -->
    <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 32px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
        <div style="display: flex; justify-content: space-between; align-items: start; gap: 24px;">
            <div>
                <h1 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 32px; font-weight: 700; color: #0f172a;">
                    {{ $package->name }}
                </h1>
                <p style="margin: 0; color: #64748b; font-size: 14px;">
                    {{ $package->description ?? 'No description provided' }}
                </p>
                <div style="margin-top: 16px;">
                    <span class="status-badge {{ $package->is_active ? 'active' : 'inactive' }}">
                        {{ $package->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">Package Price</div>
                <div style="font-family: 'Sora', sans-serif; font-size: 36px; font-weight: 700; color: #6366f1; margin-bottom: 16px;">
                    {{ currency($package->price) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Package Details Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 24px;">
        <!-- Commission Details -->
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #6366f1; font-size: 18px;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <h3 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: #0f172a;">Commission Structure</h3>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Direct Referral Bonus</span>
                <span style="font-weight: 700; font-size: 16px; color: #0f172a;">{{ currency($package->direct_referral_bonus) }}</span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Pair Commission</span>
                <span style="font-weight: 700; font-size: 16px; color: #0f172a;">{{ currency($package->pair_commission) }}</span>
            </div>
        </div>

        <!-- Additional Details -->
        <div style="background: white; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(5, 150, 105, 0.1) 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 18px;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h3 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: #0f172a;">Package Details</h3>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Capping Limit</span>
                <span style="font-weight: 700; font-size: 16px; color: #0f172a;">
                    {{ $package->capping_limit ? currency($package->capping_limit) : 'Unlimited' }}
                </span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 0;">
                <span style="color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Created</span>
                <span style="font-weight: 600; font-size: 14px; color: #64748b;">{{ $package->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div style="display: flex; gap: 12px; justify-content: flex-end; padding-top: 24px; border-top: 1px solid #e2e8f0;">
        <a href="{{ route('admin.packages.index') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #6366f1; border: 1.5px solid #e2e8f0; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s ease;">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
        <a href="{{ route('admin.packages.edit', $package->id) }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%); color: white; border: none; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);">
            <i class="bi bi-pencil"></i>
            <span>Edit Package</span>
        </a>
        <form action="{{ route('admin.packages.destroy', $package->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this package? This action cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: white; color: #ef4444; border: 1.5px solid #ef4444; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                <i class="bi bi-trash"></i>
                <span>Delete</span>
            </button>
        </form>
    </div>
</div>
@endsection
