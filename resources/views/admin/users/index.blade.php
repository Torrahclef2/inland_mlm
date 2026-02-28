@extends('layouts.admin')

@section('title', 'Users')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<div class="users-header">
    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search users by name or email...">
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-create-user">
        <i class="bi bi-plus-lg"></i>
        <span>Add User</span>
    </a>
</div>

@if($users->count())
<div class="admin-table">
    <table>
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Package</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div class="user-details">
                            <h4>{{ $user->name }}</h4>
                            <p>@ {{ $user->username }}</p>
                        </div>
                    </div>
                </td>
                <td>{{ $user->email }}</td>
                <td>
                    <span style="font-size: 13px; font-weight: 500;">
                        {{ $user->package ? $user->package->name : 'No Package' }}
                    </span>
                </td>
                <td>
                    <span class="status-badge {{ $user->is_active ? 'active' : 'inactive' }}">
                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td>
                    <span style="font-size: 13px; color: #64748b;">
                        {{ $user->created_at->format('M d, Y') }}
                    </span>
                </td>
                <td>
                    <div class="actions-cell">
                        <a href="{{ route('admin.users.show', $user->id) }}" class="action-btn">
                            <i class="bi bi-eye"></i>
                            <span>View</span>
                        </a>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="action-btn">
                            <i class="bi bi-pencil"></i>
                            <span>Edit</span>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($users instanceof \Illuminate\Pagination\Paginator || $users instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="pagination">
    {{ $users->links() }}
</div>
@endif

@else
<div class="admin-table">
    <div class="empty-state">
        <div class="empty-state-icon">
            <i class="bi bi-inbox"></i>
        </div>
        <div class="empty-state-title">No Users Yet</div>
        <div class="empty-state-text">There are no registered users in the system.</div>
    </div>
</div>
@endif
@endsection
