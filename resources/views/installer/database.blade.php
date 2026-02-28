@extends('installer.base')

@section('title', 'Database Setup')
@section('progress', '50')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Database Setup</h2>
    
    <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
        Now we'll create the database tables and run migrations. This will create all necessary tables for the application.
    </p>

    <div id="status-container" style="margin-bottom: 20px;">
        <div class="alert alert-info">
            Click the button below to run database migrations.
        </div>
    </div>

    <div id="migrations-status" style="display: none;">
        <div class="loading" id="loading-migrations">
            <div class="spinner"></div>
            <p>Running migrations...</p>
        </div>
        <div id="migrations-result" style="display: none;">
            <div class="alert alert-success">
                <strong>✓ Migrations completed successfully!</strong>
                <p style="margin-top: 10px;">Database tables have been created.</p>
            </div>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <h4 style="color: #333; margin-bottom: 15px;">What happens during migration:</h4>
        <ul style="color: #666; padding-left: 20px;">
            <li style="margin-bottom: 8px;">Creates all necessary database tables</li>
            <li style="margin-bottom: 8px;">Sets up relationships and constraints</li>
            <li style="margin-bottom: 8px;">Initializes database structure</li>
        </ul>
    </div>

    <div class="button-group" id="button-group">
        <a href="{{ route('install.configuration') }}" class="btn btn-secondary">← Back</a>
        <button id="run-migrations-btn" type="button" class="btn btn-primary" onclick="runMigrations()">
            Run Database Migrations
        </button>
    </div>

    <script>
        function runMigrations() {
            const btn = document.getElementById('run-migrations-btn');
            const statusContainer = document.getElementById('status-container');
            const migrationsStatus = document.getElementById('migrations-status');
            const loadingMigrations = document.getElementById('loading-migrations');
            const migrationsResult = document.getElementById('migrations-result');
            const buttonGroup = document.getElementById('button-group');

            btn.disabled = true;
            statusContainer.style.display = 'none';
            migrationsStatus.style.display = 'block';
            loadingMigrations.style.display = 'block';
            migrationsResult.style.display = 'none';

            fetch('{{ route("install.api.migrations") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                loadingMigrations.style.display = 'none';
                
                if (data.success) {
                    migrationsResult.style.display = 'block';
                    
                    // Update button group
                    buttonGroup.innerHTML = `
                        <button type="button" class="btn btn-secondary" disabled>← Back (Migrations Complete)</button>
                        <a href="{{ route('install.seeding') }}" class="btn btn-primary">Continue to Data Seeding →</a>
                    `;
                } else {
                    statusContainer.style.display = 'block';
                    statusContainer.innerHTML = `
                        <div class="alert alert-danger">
                            <strong>Error:</strong> ${data.error || 'An error occurred during migration'}
                        </div>
                    `;
                    migrationsStatus.style.display = 'none';
                    btn.disabled = false;
                }
            })
            .catch(error => {
                loadingMigrations.style.display = 'none';
                migrationsStatus.style.display = 'none';
                statusContainer.style.display = 'block';
                statusContainer.innerHTML = `
                    <div class="alert alert-danger">
                        <strong>Error:</strong> ${error.message || 'An error occurred'}
                    </div>
                `;
                btn.disabled = false;
            });
        }
    </script>
@endsection
