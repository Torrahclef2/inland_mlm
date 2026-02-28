@extends('layouts.admin')

@section('title', 'Edit Profile')

@push('styles')
<link rel="stylesheet" href="{{ asset('public/asset/css/admin_custom.css') }}">
@endpush

@section('content')
<a href="{{ route('admin.dashboard') }}" class="back-btn">
    <i class="bi bi-chevron-left"></i>
    <span>Back to Dashboard</span>
</a>

<div class="profile-container">
    <div class="profile-header">
        <div>
            <h1 class="profile-title">My Profile</h1>
            <p class="profile-subtitle">Manage your account information and security settings</p>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Profile Information -->
        <div class="profile-card">
            <div class="profile-card-header">
                <i class="bi bi-person-fill"></i>
                <h2>Profile Information</h2>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" class="profile-form">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Full Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name', $admin->name) }}"
                        required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email Address *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        value="{{ old('email', $admin->email) }}"
                        required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        class="form-control @error('phone') is-invalid @enderror" 
                        value="{{ old('phone', $admin->phone ?? '') }}">
                    @error('phone')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i>
                    Save Changes
                </button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="profile-card">
            <div class="profile-card-header">
                <i class="bi bi-shield-lock"></i>
                <h2>Change Password</h2>
            </div>

            <form action="{{ route('admin.profile.update-password') }}" method="POST" class="profile-form">
                @csrf

                <div class="form-group">
                    <label for="current_password" class="form-label">Current Password *</label>
                    <input 
                        type="password" 
                        id="current_password" 
                        name="current_password" 
                        class="form-control @error('current_password') is-invalid @enderror" 
                        required>
                    @error('current_password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">New Password *</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        required
                        minlength="8">
                    <small class="form-text text-muted">Minimum 8 characters</small>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password *</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-control @error('password_confirmation') is-invalid @enderror" 
                        required
                        minlength="8">
                    @error('password_confirmation')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-shield-check"></i>
                    Change Password
                </button>
            </form>
        </div>
    </div>

    <!-- Account Information -->
    <div class="profile-card mt-4">
        <div class="profile-card-header">
            <i class="bi bi-info-circle"></i>
            <h2>Account Information</h2>
        </div>

        <div class="account-info">
            <div class="info-row">
                <span class="info-label">Administrator ID:</span>
                <span class="info-value">{{ $admin->id }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Account Created:</span>
                <span class="info-value">{{ $admin->created_at->format('M d, Y H:i A') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Last Updated:</span>
                <span class="info-value">{{ $admin->updated_at->format('M d, Y H:i A') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Role:</span>
                <span class="info-value">
                    <span class="badge-admin">Administrator</span>
                </span>
            </div>
        </div>
    </div>
</div>

<style>
    .profile-container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .profile-header {
        margin-bottom: 32px;
    }

    .profile-title {
        font-size: 32px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 8px;
    }

    .profile-subtitle {
        font-size: 16px;
        color: #64748b;
        margin: 0;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 24px;
        margin-bottom: 24px;
    }

    .profile-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .profile-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid #f0f4f8;
    }

    .profile-card-header i {
        font-size: 20px;
        color: var(--primary-color);
    }

    .profile-card-header h2 {
        font-size: 18px;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }

    .profile-form {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 8px;
    }

    .form-control {
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.2s;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 99 102 241) / 0.1);
    }

    .form-control.is-invalid {
        border-color: #ef4444;
    }

    .form-control.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .invalid-feedback {
        font-size: 12px;
        color: #ef4444;
        margin-top: 4px;
    }

    .form-text {
        font-size: 12px;
        color: #64748b;
        margin-top: 4px;
    }

    .btn {
        padding: 10px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        text-decoration: none;
        width: fit-content;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(var(--primary-rgb, 99 102 241) / 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(var(--primary-rgb, 99 102 241) / 0.4);
    }

    .admin-alert {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(5, 150, 105, 0.05) 100%);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 24px;
        display: flex;
        gap: 12px;
    }

    .admin-alert.error {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.05) 0%, rgba(220, 38, 38, 0.05) 100%);
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .admin-alert i {
        color: var(--success-color);
        font-size: 18px;
        flex-shrink: 0;
    }

    .admin-alert.error i {
        color: #ef4444;
    }

    .admin-alert-text {
        flex: 1;
    }

    .admin-alert-text strong {
        color: #0f172a;
        display: block;
        margin-bottom: 8px;
    }

    .admin-alert-text p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .admin-alert-text ul {
        margin: 0;
        padding-left: 20px;
        color: #64748b;
        font-size: 13px;
    }

    .admin-alert-text li {
        margin-bottom: 4px;
    }

    .account-info {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f0f4f8;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #0f172a;
        font-size: 14px;
    }

    .info-value {
        color: #64748b;
        font-size: 14px;
    }

    .badge-admin {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .mt-4 {
        margin-top: 24px;
    }
</style>
@endsection
