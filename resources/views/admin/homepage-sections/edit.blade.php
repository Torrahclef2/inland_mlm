@extends('layouts.admin')

@section('title', 'Edit ' . ucfirst(str_replace('-', ' ', $section->section_key)) . ' Section')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Edit {{ ucfirst(str_replace('-', ' ', $section->section_key)) }} Section</h1>
            <p class="text-muted">Customize content and settings for this section</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('admin.homepage-sections.update', $section) }}" method="POST" class="card border-0 shadow-sm p-4">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="mb-4">
                    <h5 class="mb-3">Basic Information</h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" 
                            value="{{ old('title', $section->title) }}" placeholder="Section title">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subtitle/Eyebrow</label>
                        <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" 
                            value="{{ old('subtitle', $section->subtitle) }}" placeholder="e.g., WHY CHOOSE US">
                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="summernote @error('description') is-invalid @enderror\">{{ old('description', $section->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Badge Text</label>
                        <input type="text" name="badge_text" class="form-control @error('badge_text') is-invalid @enderror" 
                            value="{{ old('badge_text', $section->badge_text) }}" placeholder="e.g., Trusted by 10,000+ entrepreneurs">
                        @error('badge_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                <!-- Buttons -->
                <div class="mb-4">
                    <h5 class="mb-3">Call-to-Action Buttons</h5>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Primary Button Text</label>
                            <input type="text" name="button_primary_text" class="form-control @error('button_primary_text') is-invalid @enderror" 
                                value="{{ old('button_primary_text', $section->button_primary_text) }}" placeholder="e.g., Start Free Trial">
                            @error('button_primary_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Primary Button Link</label>
                            <input type="text" name="button_primary_link" class="form-control @error('button_primary_link') is-invalid @enderror" 
                                value="{{ old('button_primary_link', $section->button_primary_link) }}" placeholder="/register">
                            @error('button_primary_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Secondary Button Text</label>
                            <input type="text" name="button_secondary_text" class="form-control @error('button_secondary_text') is-invalid @enderror" 
                                value="{{ old('button_secondary_text', $section->button_secondary_text) }}" placeholder="e.g., Watch Demo">
                            @error('button_secondary_text')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Secondary Button Link</label>
                            <input type="text" name="button_secondary_link" class="form-control @error('button_secondary_link') is-invalid @enderror" 
                                value="{{ old('button_secondary_link', $section->button_secondary_link) }}" placeholder="/how-it-works">
                            @error('button_secondary_link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Section-Specific Items -->
                @if ($section->section_key === 'hero')
                    <div class="mb-4">
                        <h5 class="mb-3">Trust Items (Stats in Hero Section)</h5>
                        <div id="trust-items-container">
                            @forelse ($section->getTrustItems() as $index => $item)
                                <div class="card mb-3 trust-item-card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">Icon</label>
                                                <input type="text" name="trust_items[{{ $index }}][icon]" class="form-control" 
                                                    value="{{ $item['icon'] }}" placeholder="e.g., bi bi-cash-coin">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Value</label>
                                                <input type="text" name="trust_items[{{ $index }}][value]" class="form-control" 
                                                    value="{{ $item['value'] }}" placeholder="e.g., $2.5M+">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Label</label>
                                                <input type="text" name="trust_items[{{ $index }}][label]" class="form-control" 
                                                    value="{{ $item['label'] }}" placeholder="e.g., Paid Out">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger w-100 remove-trust-item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="card mb-3 trust-item-card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <label class="form-label">Icon</label>
                                                <input type="text" name="trust_items[0][icon]" class="form-control" placeholder="e.g., bi bi-cash-coin">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Value</label>
                                                <input type="text" name="trust_items[0][value]" class="form-control" placeholder="e.g., $2.5M+">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Label</label>
                                                <input type="text" name="trust_items[0][label]" class="form-control" placeholder="e.g., Paid Out">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger w-100 remove-trust-item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="addTrustItem()">
                            <i class="bi bi-plus-circle"></i> Add Trust Item
                        </button>
                    </div>
                @endif

                @if ($section->section_key === 'stats')
                    <div class="mb-4">
                        <h5 class="mb-3">Stat Items</h5>
                        <div id="stat-items-container">
                            @forelse ($section->getStatItems() as $index => $item)
                                <div class="card mb-3 stat-item-card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-2">
                                                <label class="form-label">Icon</label>
                                                <input type="text" name="stat_items[{{ $index }}][icon]" class="form-control" 
                                                    value="{{ $item['icon'] }}" placeholder="bi bi-star">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Icon Class</label>
                                                <select name="stat_items[{{ $index }}][icon_class]" class="form-select">
                                                    <option value="icon-primary" {{ $item['icon_class'] === 'icon-primary' ? 'selected' : '' }}>Primary</option>
                                                    <option value="icon-success" {{ $item['icon_class'] === 'icon-success' ? 'selected' : '' }}>Success</option>
                                                    <option value="icon-warning" {{ $item['icon_class'] === 'icon-warning' ? 'selected' : '' }}>Warning</option>
                                                    <option value="icon-info" {{ $item['icon_class'] === 'icon-info' ? 'selected' : '' }}>Info</option>
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Number</label>
                                                <input type="text" name="stat_items[{{ $index }}][number]" class="form-control" 
                                                    value="{{ $item['number'] }}" placeholder="10K+">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Label</label>
                                                <input type="text" name="stat_items[{{ $index }}][label]" class="form-control" 
                                                    value="{{ $item['label'] }}" placeholder="Active Members">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Trend Text</label>
                                                <input type="text" name="stat_items[{{ $index }}][trend_text]" class="form-control" 
                                                    value="{{ $item['trend_text'] }}" placeholder="+12% this month">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger w-100 remove-stat-item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info">No stat items configured</div>
                            @endforelse
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="addStatItem()">
                            <i class="bi bi-plus-circle"></i> Add Stat Item
                        </button>
                    </div>
                @endif

                @if ($section->section_key === 'features')
                    <div class="mb-4">
                        <h5 class="mb-3">Feature Items</h5>
                        <div id="feature-items-container">
                            @forelse ($section->getFeatureItems() as $index => $item)
                                <div class="card mb-3 feature-item-card">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-2">
                                                <label class="form-label">Icon</label>
                                                <input type="text" name="feature_items[{{ $index }}][icon]" class="form-control" 
                                                    value="{{ $item['icon'] }}" placeholder="bi bi-star">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="feature_items[{{ $index }}][title]" class="form-control" 
                                                    value="{{ $item['title'] }}" placeholder="Feature title">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Description</label>
                                                <input type="text" name="feature_items[{{ $index }}][description]" class="form-control" 
                                                    value="{{ $item['description'] }}" placeholder="Short description">
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">Size</label>
                                                <select name="feature_items[{{ $index }}][size]" class="form-select">
                                                    <option value="small" {{ $item['size'] === 'small' ? 'selected' : '' }}>Small</option>
                                                    <option value="medium" {{ $item['size'] === 'medium' ? 'selected' : '' }}>Medium</option>
                                                    <option value="large" {{ $item['size'] === 'large' ? 'selected' : '' }}>Large</option>
                                                </select>
                                            </div>
                                            <div class="col-md-1">
                                                <label class="form-label">Link</label>
                                                <input type="text" name="feature_items[{{ $index }}][link]" class="form-control" 
                                                    value="{{ $item['link'] }}" placeholder="#" maxlength="100">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger w-100 remove-feature-item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="alert alert-info">No feature items configured</div>
                            @endforelse
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="addFeatureItem()">
                            <i class="bi bi-plus-circle"></i> Add Feature Item
                        </button>
                    </div>
                @endif

                <hr>

                <!-- Display Settings -->
                <div class="mb-4">
                    <h5 class="mb-3">Display Settings</h5>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Order</label>
                            <input type="number" name="order" class="form-control @error('order') is-invalid @enderror" 
                                value="{{ old('order', $section->order) }}" min="0">
                            @error('order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                    value="1" {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active (Displayed on homepage)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="d-grid gap-2 d-md-flex justify-content-end">
                    <a href="{{ route('admin.homepage-sections.index') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px;">
                <h5 class="mb-3">Section Info</h5>
                <dl class="row mb-0">
                    <dt class="col-sm-5">Section Key:</dt>
                    <dd class="col-sm-7"><code>{{ $section->section_key }}</code></dd>
                    <dt class="col-sm-5">Created:</dt>
                    <dd class="col-sm-7">{{ $section->created_at->format('M d, Y') }}</dd>
                    <dt class="col-sm-5">Updated:</dt>
                    <dd class="col-sm-7">{{ $section->updated_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<script>
function addTrustItem() {
    const container = document.getElementById('trust-items-container');
    const count = container.children.length;
    const html = `
        <div class="card mb-3 trust-item-card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Icon</label>
                        <input type="text" name="trust_items[${count}][icon]" class="form-control" placeholder="e.g., bi bi-cash-coin">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Value</label>
                        <input type="text" name="trust_items[${count}][value]" class="form-control" placeholder="e.g., $2.5M+">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Label</label>
                        <input type="text" name="trust_items[${count}][label]" class="form-control" placeholder="e.g., Paid Out">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger w-100 remove-trust-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    attachRemoveListeners();
}

function addStatItem() {
    const container = document.getElementById('stat-items-container');
    const count = container.children.length;
    const html = `
        <div class="card mb-3 stat-item-card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">Icon</label>
                        <input type="text" name="stat_items[${count}][icon]" class="form-control" placeholder="bi bi-star">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Icon Class</label>
                        <select name="stat_items[${count}][icon_class]" class="form-select">
                            <option value="icon-primary">Primary</option>
                            <option value="icon-success">Success</option>
                            <option value="icon-warning">Warning</option>
                            <option value="icon-info">Info</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Number</label>
                        <input type="text" name="stat_items[${count}][number]" class="form-control" placeholder="10K+">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Label</label>
                        <input type="text" name="stat_items[${count}][label]" class="form-control" placeholder="Active Members">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Trend Text</label>
                        <input type="text" name="stat_items[${count}][trend_text]" class="form-control" placeholder="+12% this month">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger w-100 remove-stat-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    attachRemoveListeners();
}

function addFeatureItem() {
    const container = document.getElementById('feature-items-container');
    const count = container.children.length;
    const html = `
        <div class="card mb-3 feature-item-card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">Icon</label>
                        <input type="text" name="feature_items[${count}][icon]" class="form-control" placeholder="bi bi-star">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="feature_items[${count}][title]" class="form-control" placeholder="Feature title">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description</label>
                        <input type="text" name="feature_items[${count}][description]" class="form-control" placeholder="Short description">
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Size</label>
                        <select name="feature_items[${count}][size]" class="form-select">
                            <option value="small">Small</option>
                            <option value="medium">Medium</option>
                            <option value="large">Large</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <label class="form-label">Link</label>
                        <input type="text" name="feature_items[${count}][link]" class="form-control" placeholder="#" maxlength="100">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger w-100 remove-feature-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    attachRemoveListeners();
}

function attachRemoveListeners() {
    document.querySelectorAll('.remove-trust-item').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            btn.closest('.trust-item-card').remove();
        };
    });
    document.querySelectorAll('.remove-stat-item').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            btn.closest('.stat-item-card').remove();
        };
    });
    document.querySelectorAll('.remove-feature-item').forEach(btn => {
        btn.onclick = (e) => {
            e.preventDefault();
            btn.closest('.feature-item-card').remove();
        };
    });
}

document.addEventListener('DOMContentLoaded', attachRemoveListeners);
</script>
@endsection
