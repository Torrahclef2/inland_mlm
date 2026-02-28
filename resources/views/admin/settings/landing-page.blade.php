@extends('layouts.admin')

@section('title', 'Landing Page Content Management')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
<style>
    :root {
        --primary-color: {{ $colors['primary_color'] ?? '#6366f1' }};
    }
    
    .nav-tabs {
        border-bottom: 2px solid #e2e8f0;
        gap: 8px;
        background: white;
        padding: 0 16px;
        border-radius: 8px 8px 0 0;
    }
    
    .nav-link {
        border: none;
        color: #64748b;
        font-weight: 500;
        padding: 12px 16px;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .nav-link:hover {
        color: #0f172a;
        border-bottom-color: #cbd5e1;
    }
    
    .nav-link.active {
        color: var(--primary-color);
        border-bottom-color: var(--primary-color);
        background: transparent;
    }
    
    .tab-content {
        padding-top: 24px;
    }
    
    .section-form {
        background: white;
        border-radius: 0 12px 12px 12px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        border-top: none;
    }
    
    .form-group-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }
    
    .form-group-row.full {
        grid-column: 1 / -1;
    }
    
    .form-group {
        margin-bottom: 0;
    }
    
    .form-label {
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 8px;
        display: block;
        font-size: 14px;
    }
    
    .form-input, .form-select, textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s ease;
    }
    
    .form-input:focus, .form-select:focus, textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    .form-helper {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: #64748b;
    }
    
    .form-error {
        color: #ef4444;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }
    
    .btn-primary {
        background: var(--primary-color);
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .btn-small {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        background: white;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .btn-small:hover {
        background: #f8fafc;
        border-color: #94a3b8;
    }
    
    .btn-add {
        background: #10b981;
        color: white;
        border: none;
    }
    
    .btn-add:hover {
        background: #059669;
        border-color: #059669;
    }
    
    .btn-remove {
        background: #ef4444;
        color: white;
        border: none;
    }
    
    .btn-remove:hover {
        background: #dc2626;
        border-color: #dc2626;
    }
    
    .item-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
    }
    
    .item-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    
    .item-card-title {
        font-weight: 600;
        color: #0f172a;
    }
    
    .alert-info {
        background: #ecf0ff;
        border: 1px solid #d6d9ff;
        border-radius: 6px;
        padding: 12px 16px;
        margin-bottom: 16px;
        color: #4f46e5;
        font-size: 13px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    
    .alert-info i {
        margin-top: 2px;
    }
    
    .page-header {
        margin-bottom: 24px;
    }
    
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }
    
    .page-subtitle {
        font-size: 14px;
        color: #64748b;
    }
    
    @media (max-width: 768px) {
        .form-group-row {
            grid-template-columns: 1fr;
        }
        
        .nav-tabs {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    }
</style>
@endpush

@section('content')

<!-- Page Header -->
<div class="page-header">
    <h1 class="page-title">Landing Page Content Management</h1>
    <p class="page-subtitle">Manage all sections and content displayed on your landing page</p>
</div>

<!-- Navigation Tabs -->
<div class="nav nav-tabs" role="tablist">
    <button class="nav-link active" id="colors-tab" data-bs-toggle="tab" data-bs-target="#colors" type="button" role="tab" aria-controls="colors" aria-selected="true">
        <i class="bi bi-palette"></i> Theme Colors
    </button>
    <button class="nav-link" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero" type="button" role="tab" aria-controls="hero" aria-selected="false">
        <i class="bi bi-image"></i> Hero Section
    </button>
    <button class="nav-link" id="features-tab" data-bs-toggle="tab" data-bs-target="#features" type="button" role="tab" aria-controls="features" aria-selected="false">
        <i class="bi bi-lightning-fill"></i> Features
    </button>
    <button class="nav-link" id="howitworks-tab" data-bs-toggle="tab" data-bs-target="#howitworks" type="button" role="tab" aria-controls="howitworks" aria-selected="false">
        <i class="bi bi-gear"></i> How It Works
    </button>
    <button class="nav-link" id="cta-tab" data-bs-toggle="tab" data-bs-target="#cta" type="button" role="tab" aria-controls="cta" aria-selected="false">
        <i class="bi bi-megaphone"></i> CTA
    </button>
    <button class="nav-link" id="testimonials-tab" data-bs-toggle="tab" data-bs-target="#testimonials" type="button" role="tab" aria-controls="testimonials" aria-selected="false">
        <i class="bi bi-chat-dots"></i> Testimonials
    </button>
</div>

<!-- Tab Content -->
<div class="tab-content">

    <!-- THEME COLORS SECTION -->
    <div class="tab-pane fade show active" id="colors" role="tabpanel" aria-labelledby="colors-tab">
        <div class="section-form">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf

                <div style="margin-bottom: 24px;">
                    <h4 style="color: #111827; margin-bottom: 8px;">Customize Theme Colors</h4>
                    <p style="color: #6B7280; margin-bottom: 0; font-size: 14px;">Update the primary colors used throughout your landing page. Changes apply instantly.</p>
                </div>

                <div class="form-group-row">
                    <div class="form-group">
                        <label for="primary_color" class="form-label">Primary Color</label>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <input type="color" id="primary_color" name="primary_color" class="form-control form-control-color color-input" 
                                value="{{ $settings->get('primary_color')->value ?? '#6366f1' }}" 
                                style="width: 70px; height: 44px; cursor: pointer; border: 1.5px solid #e2e8f0; border-radius: 8px;">
                            <input type="text" class="form-input color-text" placeholder="#6366f1" 
                                value="{{ $settings->get('primary_color')->value ?? '#6366f1' }}" 
                                style="font-family: 'Courier New', monospace; font-size: 13px; background: #f8fafc;">
                        </div>
                        <small class="form-helper">Main theme color for buttons and highlights</small>
                    </div>

                    <div class="form-group">
                        <label for="secondary_color" class="form-label">Secondary Color</label>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <input type="color" id="secondary_color" name="secondary_color" class="form-control form-control-color color-input" 
                                value="{{ $settings->get('secondary_color')->value ?? '#ec4899' }}" 
                                style="width: 70px; height: 44px; cursor: pointer; border: 1.5px solid #e2e8f0; border-radius: 8px;">
                            <input type="text" class="form-input color-text" placeholder="#ec4899" 
                                value="{{ $settings->get('secondary_color')->value ?? '#ec4899' }}" 
                                style="font-family: 'Courier New', monospace; font-size: 13px; background: #f8fafc;">
                        </div>
                        <small class="form-helper">Accent color for gradients and emphasis</small>
                    </div>
                </div>

                <div class="form-group-row">
                    <div class="form-group">
                        <label for="accent_color" class="form-label">Accent Color</label>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <input type="color" id="accent_color" name="accent_color" class="form-control form-control-color color-input" 
                                value="{{ $settings->get('accent_color')->value ?? '#f59e0b' }}" 
                                style="width: 70px; height: 44px; cursor: pointer; border: 1.5px solid #e2e8f0; border-radius: 8px;">
                            <input type="text" class="form-input color-text" placeholder="#f59e0b" 
                                value="{{ $settings->get('accent_color')->value ?? '#f59e0b' }}" 
                                style="font-family: 'Courier New', monospace; font-size: 13px; background: #f8fafc;">
                        </div>
                        <small class="form-helper">Warning and call-to-action color</small>
                    </div>

                    <div class="form-group">
                        <label for="success_color" class="form-label">Success Color</label>
                        <div style="display: flex; gap: 12px; align-items: center;">
                            <input type="color" id="success_color" name="success_color" class="form-control form-control-color color-input" 
                                value="{{ $settings->get('success_color')->value ?? '#10b981' }}" 
                                style="width: 70px; height: 44px; cursor: pointer; border: 1.5px solid #e2e8f0; border-radius: 8px;">
                            <input type="text" class="form-input color-text" placeholder="#10b981" 
                                value="{{ $settings->get('success_color')->value ?? '#10b981' }}" 
                                style="font-family: 'Courier New', monospace; font-size: 13px; background: #f8fafc;">
                        </div>
                        <small class="form-helper">Success messages and positive indicators</small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="bi bi-palette"></i>
                        <span>Update Theme Colors</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- HERO SECTION -->
    <div class="tab-pane fade" id="hero" role="tabpanel" aria-labelledby="hero-tab">
        <div class="section-form">
            <form action="{{ route('admin.settings.landing-page.update-hero') }}" method="POST">
                @csrf

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="hero_title" class="form-label">Hero Title *</label>
                        <textarea id="hero_title" name="hero_title" class="form-input @error('hero_title') is-invalid @enderror" placeholder="Build Your\nFinancial Freedom" rows="3">{{ old('hero_title', $decodedSettings['hero_title'] ?? 'Build Your Financial Freedom') }}</textarea>
                        <small class="form-helper">Main headline. Use line breaks for multiple lines</small>
                        @error('hero_title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="hero_subtitle" class="form-label">Hero Subtitle/Description</label>
                        <textarea id="hero_subtitle" name="hero_subtitle" class="form-input @error('hero_subtitle') is-invalid @enderror" placeholder="Join thousands of entrepreneurs..." rows="4">{{ old('hero_subtitle', $decodedSettings['hero_subtitle'] ?? '') }}</textarea>
                        <small class="form-helper">Descriptive text below the main headline</small>
                        @error('hero_subtitle')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row">
                    <div class="form-group">
                        <label for="hero_button_text" class="form-label">Primary Button Text</label>
                        <input type="text" id="hero_button_text" name="hero_button_text" class="form-input @error('hero_button_text') is-invalid @enderror" value="{{ old('hero_button_text', $decodedSettings['hero_button_text'] ?? 'Start Free Trial') }}" placeholder="Start Free Trial">
                        @error('hero_button_text')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="hero_button_url" class="form-label">Primary Button URL</label>
                        <input type="url" id="hero_button_url" name="hero_button_url" class="form-input @error('hero_button_url') is-invalid @enderror" value="{{ old('hero_button_url', $decodedSettings['hero_button_url'] ?? '/register') }}" placeholder="/register">
                        @error('hero_button_url')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> Save Hero Section
                </button>
            </form>
        </div>
    </div>

    <!-- FEATURES SECTION -->
    <div class="tab-pane fade" id="features" role="tabpanel" aria-labelledby="features-tab">
        <div class="section-form">
            <form action="{{ route('admin.settings.landing-page.update-features') }}" method="POST">
                @csrf

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="features_title" class="form-label">Section Title</label>
                        <input type="text" id="features_title" name="features_title" class="form-input @error('features_title') is-invalid @enderror" value="{{ old('features_title', $decodedSettings['features_title'] ?? 'Why Choose Us') }}" placeholder="Why Choose Us">
                        @error('features_title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="features_description" class="form-label">Section Description</label>
                        <textarea id="features_description" name="features_description" class="form-input @error('features_description') is-invalid @enderror" placeholder="Discover the benefits..." rows="3">{{ old('features_description', $decodedSettings['features_description'] ?? '') }}</textarea>
                        @error('features_description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full" style="margin-bottom: 24px;">
                    <div class="form-group">
                        <label class="form-label">Features List</label>
                        <div id="features-container">
                            @forelse($decodedSettings['features_items'] ?? [] as $index => $feature)
                                <div class="item-card" data-index="{{ $index }}">
                                    <div class="item-card-header">
                                        <span class="item-card-title">Feature {{ $index + 1 }}</span>
                                        <button type="button" class="btn-small btn-remove remove-feature">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Icon (Bootstrap Icon)</label>
                                            <input type="text" class="form-input feature-icon" value="{{ $feature['icon'] ?? '' }}" placeholder="e.g., bi-rocket">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Title</label>
                                            <input type="text" class="form-input feature-title" value="{{ $feature['title'] ?? '' }}" placeholder="Feature title">
                                        </div>
                                        <div class="form-group" style="grid-column: 1 / -1;">
                                            <label class="form-label" style="margin-bottom: 6px;">Description</label>
                                            <textarea class="form-input feature-description" placeholder="Feature description" rows="2">{{ $feature['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert-info">
                                    <i class="bi bi-info-circle"></i>
                                    <span>No features added yet. Click "Add Feature" to create one.</span>
                                </div>
                            @endforelse
                        </div>
                        <button type="button" class="btn-small btn-add" id="add-feature" style="margin-top: 12px;">
                            <i class="bi bi-plus-circle"></i> Add Feature
                        </button>
                    </div>
                </div>

                <input type="hidden" id="features_items" name="features_items" value="{{ json_encode($decodedSettings['features_items'] ?? []) }}">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> Save Features Section
                </button>
            </form>
        </div>
    </div>

    <!-- HOW IT WORKS SECTION -->
    <div class="tab-pane fade" id="howitworks" role="tabpanel" aria-labelledby="howitworks-tab">
        <div class="section-form">
            <form action="{{ route('admin.settings.landing-page.update-howitworks') }}" method="POST">
                @csrf

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="howitworks_title" class="form-label">Section Title</label>
                        <input type="text" id="howitworks_title" name="howitworks_title" class="form-input @error('howitworks_title') is-invalid @enderror" value="{{ old('howitworks_title', $decodedSettings['howitworks_title'] ?? 'How It Works') }}" placeholder="How It Works">
                        @error('howitworks_title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="howitworks_description" class="form-label">Section Description</label>
                        <textarea id="howitworks_description" name="howitworks_description" class="form-input @error('howitworks_description') is-invalid @enderror" placeholder="Simple steps to get started..." rows="3">{{ old('howitworks_description', $decodedSettings['howitworks_description'] ?? '') }}</textarea>
                        @error('howitworks_description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full" style="margin-bottom: 24px;">
                    <div class="form-group">
                        <label class="form-label">Process Steps</label>
                        <div id="howitworks-container">
                            @forelse($decodedSettings['howitworks_steps'] ?? [] as $index => $step)
                                <div class="item-card" data-index="{{ $index }}">
                                    <div class="item-card-header">
                                        <span class="item-card-title">Step {{ $index + 1 }}</span>
                                        <button type="button" class="btn-small btn-remove remove-step">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Icon (Bootstrap Icon)</label>
                                            <input type="text" class="form-input step-icon" value="{{ $step['icon'] ?? '' }}" placeholder="e.g., bi-pencil-square">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Title</label>
                                            <input type="text" class="form-input step-title" value="{{ $step['title'] ?? '' }}" placeholder="Step title">
                                        </div>
                                        <div class="form-group" style="grid-column: 1 / -1;">
                                            <label class="form-label" style="margin-bottom: 6px;">Description</label>
                                            <textarea class="form-input step-description" placeholder="Step description" rows="2">{{ $step['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert-info">
                                    <i class="bi bi-info-circle"></i>
                                    <span>No steps added yet. Click "Add Step" to create one.</span>
                                </div>
                            @endforelse
                        </div>
                        <button type="button" class="btn-small btn-add" id="add-step" style="margin-top: 12px;">
                            <i class="bi bi-plus-circle"></i> Add Step
                        </button>
                    </div>
                </div>

                <input type="hidden" id="howitworks_steps" name="howitworks_steps" value="{{ json_encode($decodedSettings['howitworks_steps'] ?? []) }}">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> Save How It Works Section
                </button>
            </form>
        </div>
    </div>

    <!-- CTA SECTION -->
    <div class="tab-pane fade" id="cta" role="tabpanel" aria-labelledby="cta-tab">
        <div class="section-form">
            <form action="{{ route('admin.settings.landing-page.update-cta') }}" method="POST">
                @csrf

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="cta_title" class="form-label">CTA Title</label>
                        <input type="text" id="cta_title" name="cta_title" class="form-input @error('cta_title') is-invalid @enderror" value="{{ old('cta_title', $decodedSettings['cta_title'] ?? 'Ready to Start Earning?') }}" placeholder="Ready to Start Earning?">
                        @error('cta_title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="cta_description" class="form-label">CTA Description</label>
                        <textarea id="cta_description" name="cta_description" class="form-input @error('cta_description') is-invalid @enderror" placeholder="Join thousands of users..." rows="3">{{ old('cta_description', $decodedSettings['cta_description'] ?? '') }}</textarea>
                        @error('cta_description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row">
                    <div class="form-group">
                        <label for="cta_button_text" class="form-label">Button Text</label>
                        <input type="text" id="cta_button_text" name="cta_button_text" class="form-input @error('cta_button_text') is-invalid @enderror" value="{{ old('cta_button_text', $decodedSettings['cta_button_text'] ?? 'Join Now') }}" placeholder="Join Now">
                        @error('cta_button_text')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="cta_button_url" class="form-label">Button URL</label>
                        <input type="url" id="cta_button_url" name="cta_button_url" class="form-input @error('cta_button_url') is-invalid @enderror" value="{{ old('cta_button_url', $decodedSettings['cta_button_url'] ?? '/register') }}" placeholder="/register">
                        @error('cta_button_url')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> Save CTA Section
                </button>
            </form>
        </div>
    </div>

    <!-- TESTIMONIALS SECTION -->
    <div class="tab-pane fade" id="testimonials" role="tabpanel" aria-labelledby="testimonials-tab">
        <div class="section-form">
            <form action="{{ route('admin.settings.landing-page.update-testimonials') }}" method="POST">
                @csrf

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="testimonials_title" class="form-label">Section Title</label>
                        <input type="text" id="testimonials_title" name="testimonials_title" class="form-input @error('testimonials_title') is-invalid @enderror" value="{{ old('testimonials_title', $decodedSettings['testimonials_title'] ?? 'What Our Members Say') }}" placeholder="What Our Members Say">
                        @error('testimonials_title')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full">
                    <div class="form-group">
                        <label for="testimonials_description" class="form-label">Section Description</label>
                        <textarea id="testimonials_description" name="testimonials_description" class="form-input @error('testimonials_description') is-invalid @enderror" placeholder="Read success stories..." rows="3">{{ old('testimonials_description', $decodedSettings['testimonials_description'] ?? '') }}</textarea>
                        @error('testimonials_description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group-row full" style="margin-bottom: 24px;">
                    <div class="form-group">
                        <label class="form-label">Testimonials List</label>
                        <div id="testimonials-container">
                            @forelse($decodedSettings['testimonials_items'] ?? [] as $index => $testimonial)
                                <div class="item-card" data-index="{{ $index }}">
                                    <div class="item-card-header">
                                        <span class="item-card-title">{{ $testimonial['name'] ?? 'Testimonial ' . ($index + 1) }}</span>
                                        <button type="button" class="btn-small btn-remove remove-testimonial">
                                            <i class="bi bi-trash"></i> Remove
                                        </button>
                                    </div>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Name</label>
                                            <input type="text" class="form-input testimonial-name" value="{{ $testimonial['name'] ?? '' }}" placeholder="John Doe">
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Title/Role</label>
                                            <input type="text" class="form-input testimonial-title" value="{{ $testimonial['title'] ?? '' }}" placeholder="Product Manager">
                                        </div>
                                        <div class="form-group" style="grid-column: 1 / -1;">
                                            <label class="form-label" style="margin-bottom: 6px;">Testimonial Text</label>
                                            <textarea class="form-input testimonial-text" placeholder="Share the feedback..." rows="3">{{ $testimonial['text'] ?? '' }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Rating (1-5)</label>
                                            <select class="form-input testimonial-rating">
                                                <option value="5" {{ ($testimonial['rating'] ?? 5) == 5 ? 'selected' : '' }}>★★★★★ (5 Stars)</option>
                                                <option value="4" {{ ($testimonial['rating'] ?? 5) == 4 ? 'selected' : '' }}>★★★★ (4 Stars)</option>
                                                <option value="3" {{ ($testimonial['rating'] ?? 5) == 3 ? 'selected' : '' }}>★★★ (3 Stars)</option>
                                                <option value="2" {{ ($testimonial['rating'] ?? 5) == 2 ? 'selected' : '' }}>★★ (2 Stars)</option>
                                                <option value="1" {{ ($testimonial['rating'] ?? 5) == 1 ? 'selected' : '' }}>★ (1 Star)</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label" style="margin-bottom: 6px;">Avatar URL (Optional)</label>
                                            <input type="url" class="form-input testimonial-avatar" value="{{ $testimonial['avatar'] ?? '' }}" placeholder="https://...">
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert-info">
                                    <i class="bi bi-info-circle"></i>
                                    <span>No testimonials added yet. Click "Add Testimonial" to create one.</span>
                                </div>
                            @endforelse
                        </div>
                        <button type="button" class="btn-small btn-add" id="add-testimonial" style="margin-top: 12px;">
                            <i class="bi bi-plus-circle"></i> Add Testimonial
                        </button>
                    </div>
                </div>

                <input type="hidden" id="testimonials_items" name="testimonials_items" value="{{ json_encode($decodedSettings['testimonials_items'] ?? []) }}">
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i> Save Testimonials Section
                </button>
            </form>
        </div>
    </div>

</div>

<script>
function syncFeatures() {
    let features = [];
    document.querySelectorAll('#features-container .item-card').forEach((card) => {
        features.push({
            icon: card.querySelector('.feature-icon').value,
            title: card.querySelector('.feature-title').value,
            description: card.querySelector('.feature-description').value
        });
    });
    document.getElementById('features_items').value = JSON.stringify(features);
}

function syncSteps() {
    let steps = [];
    document.querySelectorAll('#howitworks-container .item-card').forEach((card) => {
        steps.push({
            icon: card.querySelector('.step-icon').value,
            title: card.querySelector('.step-title').value,
            description: card.querySelector('.step-description').value
        });
    });
    document.getElementById('howitworks_steps').value = JSON.stringify(steps);
}

function syncTestimonials() {
    let testimonials = [];
    document.querySelectorAll('#testimonials-container .item-card').forEach((card) => {
        testimonials.push({
            name: card.querySelector('.testimonial-name').value,
            title: card.querySelector('.testimonial-title').value,
            text: card.querySelector('.testimonial-text').value,
            rating: parseInt(card.querySelector('.testimonial-rating').value),
            avatar: card.querySelector('.testimonial-avatar').value || null
        });
    });
    document.getElementById('testimonials_items').value = JSON.stringify(testimonials);
}

document.getElementById('add-feature')?.addEventListener('click', function(e) {
    e.preventDefault();
    const container = document.getElementById('features-container');
    const index = container.querySelectorAll('.item-card').length;
    const html = `
        <div class="item-card">
            <div class="item-card-header">
                <span class="item-card-title">Feature ${index + 1}</span>
                <button type="button" class="btn-small btn-remove remove-feature">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Icon</label>
                    <input type="text" class="form-input feature-icon" placeholder="e.g., bi-rocket">
                </div>
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Title</label>
                    <input type="text" class="form-input feature-title" placeholder="Feature title">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" style="margin-bottom: 6px;">Description</label>
                    <textarea class="form-input feature-description" placeholder="Feature description" rows="2"></textarea>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    attachRemoveListeners();
    syncFeatures();
});

document.getElementById('add-step')?.addEventListener('click', function(e) {
    e.preventDefault();
    const container = document.getElementById('howitworks-container');
    const index = container.querySelectorAll('.item-card').length;
    const html = `
        <div class="item-card">
            <div class="item-card-header">
                <span class="item-card-title">Step ${index + 1}</span>
                <button type="button" class="btn-small btn-remove remove-step">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Icon</label>
                    <input type="text" class="form-input step-icon" placeholder="e.g., bi-pencil-square">
                </div>
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Title</label>
                    <input type="text" class="form-input step-title" placeholder="Step title">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" style="margin-bottom: 6px;">Description</label>
                    <textarea class="form-input step-description" placeholder="Step description" rows="2"></textarea>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    attachRemoveListeners();
    syncSteps();
});

document.getElementById('add-testimonial')?.addEventListener('click', function(e) {
    e.preventDefault();
    const container = document.getElementById('testimonials-container');
    const index = container.querySelectorAll('.item-card').length;
    const html = `
        <div class="item-card">
            <div class="item-card-header">
                <span class="item-card-title">Testimonial ${index + 1}</span>
                <button type="button" class="btn-small btn-remove remove-testimonial">
                    <i class="bi bi-trash"></i> Remove
                </button>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Name</label>
                    <input type="text" class="form-input testimonial-name" placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Title/Role</label>
                    <input type="text" class="form-input testimonial-title" placeholder="Product Manager">
                </div>
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label class="form-label" style="margin-bottom: 6px;">Testimonial Text</label>
                    <textarea class="form-input testimonial-text" placeholder="Share the feedback..." rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Rating (1-5)</label>
                    <select class="form-input testimonial-rating">
                        <option value="5">★★★★★ (5 Stars)</option>
                        <option value="4">★★★★ (4 Stars)</option>
                        <option value="3">★★★ (3 Stars)</option>
                        <option value="2">★★ (2 Stars)</option>
                        <option value="1">★ (1 Star)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" style="margin-bottom: 6px;">Avatar URL (Optional)</label>
                    <input type="url" class="form-input testimonial-avatar" placeholder="https://...">
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    attachRemoveListeners();
    syncTestimonials();
});

function attachRemoveListeners() {
    document.querySelectorAll('.remove-feature').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            btn.closest('.item-card').remove();
            syncFeatures();
        };
    });
    
    document.querySelectorAll('.remove-step').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            btn.closest('.item-card').remove();
            syncSteps();
        };
    });
    
    document.querySelectorAll('.remove-testimonial').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            btn.closest('.item-card').remove();
            syncTestimonials();
        };
    });
}

document.addEventListener('DOMContentLoaded', function() {
    attachRemoveListeners();
    
    document.querySelectorAll('#features-container input, #features-container textarea').forEach(el => {
        el.addEventListener('change', syncFeatures);
    });
    
    document.querySelectorAll('#howitworks-container input, #howitworks-container textarea').forEach(el => {
        el.addEventListener('change', syncSteps);
    });
    
    document.querySelectorAll('#testimonials-container input, #testimonials-container textarea, #testimonials-container select').forEach(el => {
        el.addEventListener('change', syncTestimonials);
    });
});

document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        syncFeatures();
        syncSteps();
        syncTestimonials();
        
        // Color picker sync - bidirectional
        document.querySelectorAll('.color-input').forEach(colorInput => {
            const textInput = colorInput.nextElementSibling;
            
            // Color picker change -> update text
            colorInput.addEventListener('input', function() {
                textInput.value = this.value;
            });
            
            // Text input change -> update color picker
            textInput.addEventListener('input', function() {
                const value = this.value.trim();
                // Validate hex color
                if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
                    colorInput.value = value;
                }
            });
        });
    });
});
</script>
@endsection
