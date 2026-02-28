@extends('layouts.admin')

@section('title', 'Edit Page - ' . $page->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.pages.index') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Pages</span>
</a>

<div class="edit-container">
    <div class="edit-header">
        <div>
            <h1 class="edit-title">Edit Page</h1>
            <p class="edit-subtitle">Update page content and settings</p>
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

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="edit-form">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-file-earmark-text"></i>
                <h2 class="section-title">Basic Information</h2>
            </div>

            <div class="form-grid">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="title" class="form-label">Page Title *</label>
                    <input type="text" id="title" name="title" class="form-input @error('title') is-invalid @enderror" 
                           value="{{ old('title', $page->title) }}" required>
                    @error('title')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="slug" class="form-label">Slug *</label>
                    <input type="text" id="slug" name="slug" class="form-input @error('slug') is-invalid @enderror" 
                           value="{{ old('slug', $page->slug) }}" required>
                    <small class="form-helper">URL: /{{ old('slug', $page->slug) }}</small>
                    @error('slug')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="order" class="form-label">Display Order</label>
                    <input type="number" id="order" name="order" class="form-input @error('order') is-invalid @enderror" 
                           value="{{ old('order', $page->order) }}" min="0">
                    @error('order')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-pencil-square"></i>
                <h2 class="section-title">Content</h2>
            </div>

            <div class="form-group">
                <label for="content" class="form-label">Page Content</label>
                <textarea id="content" name="content" class="summernote @error('content') is-invalid @enderror\">{{ old('content', $page->content) }}</textarea>
                @error('content')
                <span class="form-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- SEO -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-search"></i>
                <h2 class="section-title">SEO Settings</h2>
            </div>

            <div class="form-grid">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <textarea id="meta_description" name="meta_description" class="form-input @error('meta_description') is-invalid @enderror" 
                              rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
                    <small class="form-helper">150-160 characters recommended for SEO</small>
                    @error('meta_description')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="meta_keywords" class="form-label">Meta Keywords</label>
                    <input type="text" id="meta_keywords" name="meta_keywords" class="form-input @error('meta_keywords') is-invalid @enderror" 
                           value="{{ old('meta_keywords', $page->meta_keywords) }}">
                    <small class="form-helper">Comma-separated keywords</small>
                    @error('meta_keywords')
                    <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Status -->
        <div class="form-section">
            <div class="section-header">
                <i class="bi bi-toggle-on"></i>
                <h2 class="section-title">Status</h2>
            </div>

            <div class="form-group">
                <label class="form-checkbox">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                    <span class="checkbox-label">Active</span>
                    <small class="form-helper" style="display: block; margin-top: 6px;">Make this page visible on the website</small>
                </label>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <div>
                <a href="{{ route('page', $page->slug) }}" class="btn-secondary" target="_blank">
                    <i class="bi bi-eye"></i>
                    <span>Preview</span>
                </a>
            </div>
            <div style="display: flex; gap: 12px;">
                <a href="{{ route('admin.pages.index') }}" class="btn-secondary">
                    <i class="bi bi-x-circle"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="bi bi-check-circle"></i>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
