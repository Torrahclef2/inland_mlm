@extends('layouts.admin')

@section('title', 'Website Settings')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div>
    <h2 style="margin: 0 0 8px 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
        Website Settings
    </h2>
    <p style="margin: 0; color: #64748b; font-size: 14px;">Configure website name, contact information, and general settings</p>
</div>



<form action="{{ route('admin.settings.website.update') }}" method="POST" enctype="multipart/form-data" style="max-width: 1000px;">
    @csrf

    <!-- Basic Information -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-globe"></i>
            <h2 class="section-title">Basic Information</h2>
        </div>

        <div class="form-grid">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="sitename" class="form-label">Site Name *</label>
                <input type="text" id="sitename" name="sitename" class="form-input @error('sitename') is-invalid @enderror" 
                    value="{{ $settings->get('sitename')->value ?? 'Inland MLM' }}" 
                    placeholder="Enter website name" required>
                <small class="form-helper">The name of your website displayed in headers and branding</small>
                @error('sitename')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="site_description" class="form-label">Site Description</label>
                <textarea id="site_description" name="site_description" class="form-input @error('site_description') is-invalid @enderror" 
                    placeholder="Enter website description" 
                    rows="4" style="resize: vertical;">{{ $settings->get('site_description')->value ?? '' }}</textarea>
                <small class="form-helper">A brief description of your website for SEO and meta tags</small>
                @error('site_description')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="site_keywords" class="form-label">SEO Keywords</label>
                <textarea id="site_keywords" name="site_keywords" class="form-input @error('site_keywords') is-invalid @enderror" 
                    placeholder="Enter keywords separated by comma" 
                    rows="3" style="resize: vertical;">{{ $settings->get('site_keywords')->value ?? '' }}</textarea>
                <small class="form-helper">Comma-separated keywords for search engine optimization</small>
                @error('site_keywords')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-telephone"></i>
            <h2 class="section-title">Contact Information</h2>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="site_email" class="form-label">Email Address *</label>
                <input type="email" id="site_email" name="site_email" class="form-input @error('site_email') is-invalid @enderror" 
                    value="{{ $settings->get('site_email')->value ?? '' }}" 
                    placeholder="contact@example.com" required>
                <small class="form-helper">Primary contact email address</small>
                @error('site_email')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="site_phone" class="form-label">Phone Number</label>
                <input type="tel" id="site_phone" name="site_phone" class="form-input @error('site_phone') is-invalid @enderror" 
                    value="{{ $settings->get('site_phone')->value ?? '' }}" 
                    placeholder="+1-800-000-0000">
                <small class="form-helper">Primary contact phone number</small>
                @error('site_phone')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="site_whatsapp" class="form-label">WhatsApp Number</label>
                <input type="tel" id="site_whatsapp" name="site_whatsapp" class="form-input @error('site_whatsapp') is-invalid @enderror" 
                    value="{{ $settings->get('site_whatsapp')->value ?? '' }}" 
                    placeholder="+1-800-000-0000">
                <small class="form-helper">WhatsApp contact number with country code</small>
                @error('site_whatsapp')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="site_address" class="form-label">Address</label>
                <input type="text" id="site_address" name="site_address" class="form-input @error('site_address') is-invalid @enderror" 
                    value="{{ $settings->get('site_address')->value ?? '' }}" 
                    placeholder="123 Main Street, City, Country">
                <small class="form-helper">Physical address of your business</small>
                @error('site_address')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="site_address2" class="form-label">Address Line 2</label>
                <input type="text" id="site_address2" name="site_address2" class="form-input @error('site_address2') is-invalid @enderror" 
                    value="{{ $settings->get('site_address2')->value ?? '' }}" 
                    placeholder="Apartment, suite, etc.">
                @error('site_address2')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Social Media -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-share"></i>
            <h2 class="section-title">Social Media Links</h2>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="social_facebook" class="form-label">Facebook</label>
                <input type="url" id="social_facebook" name="social_facebook" class="form-input @error('social_facebook') is-invalid @enderror" 
                    value="{{ $settings->get('social_facebook')->value ?? '' }}" 
                    placeholder="https://facebook.com/yourpage">
                @error('social_facebook')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="social_twitter" class="form-label">Twitter</label>
                <input type="url" id="social_twitter" name="social_twitter" class="form-input @error('social_twitter') is-invalid @enderror" 
                    value="{{ $settings->get('social_twitter')->value ?? '' }}" 
                    placeholder="https://twitter.com/yourhandle">
                @error('social_twitter')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="social_instagram" class="form-label">Instagram</label>
                <input type="url" id="social_instagram" name="social_instagram" class="form-input @error('social_instagram') is-invalid @enderror" 
                    value="{{ $settings->get('social_instagram')->value ?? '' }}" 
                    placeholder="https://instagram.com/yourprofile">
                @error('social_instagram')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="social_linkedin" class="form-label">LinkedIn</label>
                <input type="url" id="social_linkedin" name="social_linkedin" class="form-input @error('social_linkedin') is-invalid @enderror" 
                    value="{{ $settings->get('social_linkedin')->value ?? '' }}" 
                    placeholder="https://linkedin.com/company/yourcompany">
                @error('social_linkedin')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="social_youtube" class="form-label">YouTube</label>
                <input type="url" id="social_youtube" name="social_youtube" class="form-input @error('social_youtube') is-invalid @enderror" 
                    value="{{ $settings->get('social_youtube')->value ?? '' }}" 
                    placeholder="https://youtube.com/@yourchannel">
                @error('social_youtube')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label for="social_telegram" class="form-label">Telegram</label>
                <input type="url" id="social_telegram" name="social_telegram" class="form-input @error('social_telegram') is-invalid @enderror" 
                    value="{{ $settings->get('social_telegram')->value ?? '' }}" 
                    placeholder="https://t.me/yourgroup">
                @error('social_telegram')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Footer Settings -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-file-earmark-text"></i>
            <h2 class="section-title">Footer Settings</h2>
        </div>

        <div class="form-grid">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="footer_text" class="form-label">Footer Text</label>
                <textarea id="footer_text" name="footer_text" class="form-input @error('footer_text') is-invalid @enderror" 
                    placeholder="Enter footer copyright text or message" 
                    rows="3" style="resize: vertical;">{{ $settings->get('footer_text')->value ?? '' }}</textarea>
                <small class="form-helper">Text displayed in the website footer (supports HTML)</small>
                @error('footer_text')<span class="form-error">{{ $message }}</span>@enderror
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="footer_links" class="form-label">Footer Links (JSON)</label>
                <textarea id="footer_links" name="footer_links" class="form-input @error('footer_links') is-invalid @enderror" 
                    placeholder='[{"title":"Home","url":"/"},{"title":"About","url":"/about"}]' 
                    rows="4" style="resize: vertical; font-family: 'Courier New', monospace; font-size: 12px;">{{ $settings->get('footer_links')->value ?? '[]' }}</textarea>
                <small class="form-helper">Footer navigation links in JSON format</small>
                @error('footer_links')<span class="form-error">{{ $message }}</span>@enderror
            </div>
        </div>
    </div>

    <!-- Logo & Favicon Settings -->
    <div class="form-section">
        <div class="section-header">
            <i class="bi bi-image"></i>
            <h2 class="section-title">Logo & Favicon</h2>
        </div>

        <div class="form-grid">
            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="site_logo" class="form-label">Site Logo</label>
                <div style="display: flex; gap: 20px; align-items: flex-start;">
                    <div style="flex: 1;">
                        <input type="file" id="site_logo" name="site_logo" class="form-input @error('site_logo') is-invalid @enderror" 
                            accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="form-helper">Upload a logo image (JPEG, PNG, GIF, or WebP). Max 5MB. Recommended size: 200x60px</small>
                        @error('site_logo')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    @if($settings->get('site_logo') && $settings->get('site_logo')->value)
                    <div style="text-align: center;">
                        <img src="{{ asset('public/'.$settings->get('site_logo')->value) }}" alt="Current Logo" 
                            style="max-height: 80px; max-width: 200px; border: 1px solid #e2e8f0; border-radius: 8px; padding: 8px;">
                        <p style="font-size: 12px; color: #64748b; margin-top: 8px;">Current Logo</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="form-group" style="grid-column: 1 / -1;">
                <label for="site_favicon" class="form-label">Site Favicon</label>
                <div style="display: flex; gap: 20px; align-items: flex-start;">
                    <div style="flex: 1;">
                        <input type="file" id="site_favicon" name="site_favicon" class="form-input @error('site_favicon') is-invalid @enderror" 
                            accept="image/png,image/x-icon,image/jpeg,image/webp">
                        <small class="form-helper">Upload a favicon (PNG, ICO, JPG, or WebP). Max 1MB. Recommended size: 32x32px or 16x16px</small>
                        @error('site_favicon')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    @if($settings->get('site_favicon') && $settings->get('site_favicon')->value)
                    <div style="text-align: center;">
                        <img src="{{ asset('public/'.$settings->get('site_favicon')->value) }}" alt="Current Favicon" 
                            style="height: 32px; width: 32px; border: 1px solid #e2e8f0; border-radius: 4px; padding: 4px;">
                        <p style="font-size: 12px; color: #64748b; margin-top: 8px;">Current Favicon</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn-primary">
            <i class="bi bi-check-circle"></i>
            <span>Save Website Settings</span>
        </button>
    </div>
</form>
@endsection
