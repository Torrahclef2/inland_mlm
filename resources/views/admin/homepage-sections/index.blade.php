@extends('layouts.admin')

@section('title', 'Manage Homepage Sections')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">Homepage Sections Management</h1>
            <p class="text-muted">Manage content sections displayed on the homepage</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.homepage-sections.seed') }}" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-clockwise"></i> Reset to Defaults
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse ($sections as $section)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-0">
                                    {{ ucfirst(str_replace('-', ' ', $section->section_key)) }}
                                </h5>
                                <small class="text-muted">{{ $section->section_key }}</small>
                            </div>
                            <span class="badge {{ $section->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $section->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="mb-3 flex-grow-1">
                            @if($section->title)
                                <p class="mb-2">
                                    <strong>Title:</strong><br>
                                    <small class="text-muted">{{ Str::limit($section->title, 60) }}</small>
                                </p>
                            @endif
                            
                            @if($section->description)
                                <p class="mb-0">
                                    <strong>Description:</strong><br>
                                    <small class="text-muted">{{ Str::limit($section->description, 100) }}</small>
                                </p>
                            @endif
                        </div>

                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.homepage-sections.edit', $section) }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No homepage sections found. 
                    <a href="{{ route('admin.homepage-sections.seed') }}" class="alert-link">Create default sections</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
