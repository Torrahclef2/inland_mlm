@extends('layouts.admin')

@section('title', 'Settings')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    .settings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        max-width: 1200px;
    }
    
    .settings-card {
        background: white;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }
    
    .settings-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        transform: translateY(-4px);
    }
    
    .settings-card-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        font-size: 28px;
        color: white;
    }
    
    .settings-card-icon.website {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    }
    
    .settings-card-icon.currency {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }
    
    .settings-card-icon.pages {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }
    
    .settings-card-icon.system {
        background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
    }
    
    .settings-card-title {
        margin: 0 0 8px 0;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }
    
    .settings-card-description {
        margin: 0;
        font-size: 13px;
        color: #64748b;
        line-height: 1.5;
    }
    
    .settings-card-arrow {
        margin-top: 16px;
        color: #6366f1;
        font-size: 18px;
        transition: all 0.2s ease;
    }
    
    .settings-card:hover .settings-card-arrow {
        transform: translateX(4px);
    }
</style>
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Settings
    </h2>
    <p style="margin: 0 0 24px 0; color: #64748b; font-size: 14px;">Manage all system configurations and settings</p>
</div>

<div class="settings-grid">
    <!-- System Settings -->
    <a href="{{ route('admin.settings.system') }}" class="settings-card">
        <div>
            <div class="settings-card-icon system">
                <i class="bi bi-gear"></i>
            </div>
            <h3 class="settings-card-title">System Settings</h3>
            <p class="settings-card-description">KYC verification, withdrawal settings, and color customization</p>
        </div>
        <div class="settings-card-arrow">
            <i class="bi bi-arrow-right"></i>
        </div>
    </a>

    <!-- Website Settings -->
    <a href="{{ route('admin.settings.website') }}" class="settings-card">
        <div>
            <div class="settings-card-icon website">
                <i class="bi bi-globe"></i>
            </div>
            <h3 class="settings-card-title">Website Settings</h3>
            <p class="settings-card-description">Site name, contact info, social media links, and footer settings</p>
        </div>
        <div class="settings-card-arrow">
            <i class="bi bi-arrow-right"></i>
        </div>
    </a>

    <!-- Currency Settings -->
    <a href="{{ route('admin.settings.currencies') }}" class="settings-card">
        <div>
            <div class="settings-card-icon currency">
                <i class="bi bi-cash"></i>
            </div>
            <h3 class="settings-card-title">Currency Settings</h3>
            <p class="settings-card-description">Manage currencies and set the default currency for your platform</p>
        </div>
        <div class="settings-card-arrow">
            <i class="bi bi-arrow-right"></i>
        </div>
    </a>

    <!-- Landing Page Settings -->
    <a href="{{ route('admin.settings.landing-page') }}" class="settings-card">
        <div>
            <div class="settings-card-icon pages">
                <i class="bi bi-easel"></i>
            </div>
            <h3 class="settings-card-title">Landing Page</h3>
            <p class="settings-card-description">Hero section, features, how it works, CTA, and testimonials</p>
        </div>
        <div class="settings-card-arrow">
            <i class="bi bi-arrow-right"></i>
        </div>
    </a>
</div>

<!-- Quick Stats -->
<div style="margin-top: 40px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
    <h3 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #0f172a;">
        <i class="bi bi-info-circle"></i> Quick Info
    </h3>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div style="background: #f8f9ff; border: 1px solid #e0e4ff; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Site Name</p>
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">
                {{ $settings->get('sitename')->value ?? 'Inland MLM' }}
            </h3>
        </div>

        <div style="background: #fff8f0; border: 1px solid #fee4d6; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Default Currency</p>
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">
                {{ $defaultCurrency->code ?? 'USD' }} {{ $defaultCurrency->symbol ?? '$' }}
            </h3>
        </div>

        <div style="background: #f0fdf4; border: 1px solid #dcfce7; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Currencies</p>
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">
                {{ count($currencies ?? []) }}
            </h3>
        </div>

        <div style="background: #fef3f2; border: 1px solid #feddd3; border-radius: 8px; padding: 16px;">
            <p style="margin: 0 0 8px 0; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Site Email</p>
            <h3 style="margin: 0; font-size: 13px; font-weight: 600; color: #0f172a; word-break: break-all;">
                {{ $settings->get('site_email')->value ?? 'Not set' }}
            </h3>
        </div>
    </div>
</div>

@endsection
