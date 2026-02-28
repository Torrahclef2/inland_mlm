@extends('installer.base')

@section('title', 'Admin Setup')
@section('progress', '80')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Administrator Account Setup</h2>
    
    <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
        Create your main administrator account. You'll use these credentials to log in and manage the application.
    </p>

    <form method="POST" action="{{ route('install.create-admin') }}">
        @csrf

        <div class="form-group">
            <label for="admin_name">Administrator Name</label>
            <input type="text" id="admin_name" name="admin_name" value="{{ old('admin_name') }}" required autofocus>
            <small>The display name for the administrator</small>
        </div>

        <div class="form-group">
            <label for="admin_email">Administrator Email</label>
            <input type="email" id="admin_email" name="admin_email" value="{{ old('admin_email') }}" required>
            <small>Email address for login and notifications</small>
        </div>

        <div class="form-group">
            <label for="admin_password">Password</label>
            <input type="password" id="admin_password" name="admin_password" required minlength="8">
            <small>Minimum 8 characters. Use a strong password!</small>
        </div>

        <div class="form-group">
            <label for="admin_password_confirmation">Confirm Password</label>
            <input type="password" id="admin_password_confirmation" name="admin_password_confirmation" required minlength="8">
            <small>Re-enter your password for confirmation</small>
        </div>

        <div class="alert alert-info">
            <strong>💡 Tip:</strong> Make sure to remember your administrator credentials. You'll need them to access the admin panel.
        </div>

        <div class="button-group">
            <a href="{{ route('install.seeding') }}" class="btn btn-secondary">← Back</a>
            <button type="submit" class="btn btn-primary">Create Admin Account →</button>
        </div>
    </form>
@endsection
