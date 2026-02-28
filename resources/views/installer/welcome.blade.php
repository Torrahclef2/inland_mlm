@extends('installer.base')

@section('title', 'Welcome')
@section('progress', '10')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Welcome to Inland MLM Installation</h2>
    
    <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
        Welcome! This installation wizard will guide you through the setup process. We'll check system requirements, 
        configure your database, and set up initial data.
    </p>

    <div class="step-indicator">
        <h3>Installation Steps</h3>
        <div class="step-item">
            <div class="step-number current">1</div>
            <div class="step-content">
                <h4>System Requirements</h4>
                <p>Verify your server meets all requirements</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-number">2</div>
            <div class="step-content">
                <h4>Configuration</h4>
                <p>Set up database and application settings</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-number">3</div>
            <div class="step-content">
                <h4>Database</h4>
                <p>Create tables and run migrations</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-number">4</div>
            <div class="step-content">
                <h4>Initial Data</h4>
                <p>Load packages and sample data</p>
            </div>
        </div>
        <div class="step-item">
            <div class="step-number">5</div>
            <div class="step-content">
                <h4>Admin Setup</h4>
                <p>Create your administrator account</p>
            </div>
        </div>
    </div>

    <h3 style="color: #333; margin-top: 30px; margin-bottom: 15px;">System Requirements Check</h3>

    @php
        $allRequirementsMet = true;
    @endphp

    <!-- PHP Version -->
    <div class="requirement-item {{ $requirements['php_version']['satisfied'] ? 'satisfied' : 'not-satisfied' }}">
        <div class="requirement-name">
            <strong>PHP Version</strong>
            <small>Required: {{ $requirements['php_version']['required'] }} or higher (Current: {{ $requirements['php_version']['current'] }})</small>
        </div>
        <div class="requirement-status {{ $requirements['php_version']['satisfied'] ? 'ok' : 'not-ok' }}">
            {{ $requirements['php_version']['satisfied'] ? '✓ OK' : '✗ FAIL' }}
        </div>
        @if (!$requirements['php_version']['satisfied'])
            @php $allRequirementsMet = false @endphp
        @endif
    </div>

    <!-- Extensions -->
    <h4 style="color: #333; margin-top: 20px; margin-bottom: 10px;">Required Extensions</h4>

    @foreach ($requirements['extensions'] as $extension => $data)
        <div class="requirement-item {{ $data['installed'] ? 'satisfied' : 'not-satisfied' }}">
            <div class="requirement-name">
                <strong>{{ ucfirst($extension) }} Extension</strong>
            </div>
            <div class="requirement-status {{ $data['installed'] ? 'ok' : 'not-ok' }}">
                {{ $data['installed'] ? '✓ Installed' : '✗ Not Installed' }}
            </div>
            @if (!$data['installed'])
                @php $allRequirementsMet = false @endphp
            @endif
        </div>
    @endforeach

    <!-- Directories -->
    <h4 style="color: #333; margin-top: 20px; margin-bottom: 10px;">Writable Directories</h4>

    @foreach ($requirements['directories'] as $directory => $data)
        <div class="requirement-item {{ $data['writable'] ? 'satisfied' : 'not-satisfied' }}">
            <div class="requirement-name">
                <strong>{{ $directory }}</strong>
                <small>{{ $data['path'] }}</small>
            </div>
            <div class="requirement-status {{ $data['writable'] ? 'ok' : 'not-ok' }}">
                {{ $data['writable'] ? '✓ Writable' : '✗ Not Writable' }}
            </div>
            @if (!$data['writable'])
                @php $allRequirementsMet = false @endphp
            @endif
        </div>
    @endforeach

    @if (!$allRequirementsMet)
        <div class="alert alert-warning" style="margin-top: 20px;">
            <strong>Warning:</strong> Some system requirements are not met. Please resolve these issues before continuing.
        </div>
    @endif

    <div class="button-group">
        @if ($allRequirementsMet)
            <a href="{{ route('install.configuration') }}" class="btn btn-primary btn-block">
                Continue to Configuration →
            </a>
        @else
            <button class="btn btn-primary btn-block" disabled>
                ✓ Requirements Met to Continue
            </button>
        @endif
    </div>
@endsection
