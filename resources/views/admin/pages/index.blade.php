@extends('layouts.admin')

@section('title', 'Pages')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h2 style="margin: 0; font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: #0f172a;">
            Pages Management
        </h2>
        <p style="margin: 8px 0 0 0; color: #64748b; font-size: 14px;">Create and manage website pages</p>
    </div>
    <a href="{{ route('admin.pages.create') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: linear-gradient(135deg, #6366f1 0%, #3b82f6 100%); color: white; border-radius: 8px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);">
        <i class="bi bi-plus-circle"></i>
        <span>Create Page</span>
    </a>
</div>

@if(session('success'))
<div style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; border-radius: 8px; padding: 12px 16px; margin-bottom: 24px; display: flex; gap: 12px; align-items: flex-start;">
    <i class="bi bi-check-circle-fill" style="color: #10b981; font-size: 18px; margin-top: 2px;"></i>
    <div style="color: #10b981; font-weight: 500;">{{ session('success') }}</div>
</div>
@endif

@if($pages->count())
<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>Page Title</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Last Updated</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pages as $page)
            <tr>
                <td>
                    <div style="font-weight: 600; color: #0f172a;">{{ $page->title }}</div>
                    <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Order: #{{ $page->order }}</div>
                </td>
                <td>
                    <code style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-size: 12px; color: #6366f1;">{{ $page->slug }}</code>
                </td>
                <td>
                    <span class="status-badge {{ $page->is_active ? 'active' : 'inactive' }}">
                        {{ $page->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <span style="font-size: 13px; color: #64748b;">{{ $page->updated_at->format('M d, Y') }}</span>
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="{{ route('page', $page->slug) }}" class="action-btn" target="_blank">
                            <i class="bi bi-eye"></i>
                            <span>View</span>
                        </a>
                        <a href="{{ route('admin.pages.edit', $page) }}" class="action-btn">
                            <i class="bi bi-pencil"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this page?');">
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
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 24px;">No pages found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@else
<div class="admin-table">
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-file-earmark-text"></i>
        </div>
        <div class="empty-state-title">No Pages Yet</div>
        <div class="empty-state-text">Create your first page to get started.</div>
        <div style="margin-top: 16px;">
            <a href="{{ route('admin.pages.create') }}" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 16px; background: #6366f1; color: white; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 13px;">
                <i class="bi bi-plus-circle"></i>
                <span>Create First Page</span>
            </a>
        </div>
    </div>
</div>
@endif
@endsection
