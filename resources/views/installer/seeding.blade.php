@extends('installer.base')

@section('title', 'Initial Data Setup')
@section('progress', '65')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Initial Data Setup</h2>
    
    <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
        We'll now load initial data including packages, default settings, and sample data. This data is essential for the application to function properly.
    </p>

    <div id="status-container" style="margin-bottom: 20px;">
        <div class="alert alert-info">
            Click the button below to seed the database with initial data.
        </div>
    </div>

    <div id="seeding-status" style="display: none;">
        <div class="loading" id="loading-seeding">
            <div class="spinner"></div>
            <p>Loading initial data...</p>
        </div>
        <div id="seeding-result" style="display: none;">
            <div class="alert alert-success">
                <strong>✓ Database seeding completed successfully!</strong>
                <p style="margin-top: 10px;">Initial data has been loaded.</p>
            </div>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <h4 style="color: #333; margin-bottom: 15px;">Data being loaded:</h4>
        <ul style="color: #666; padding-left: 20px;">
            <li style="margin-bottom: 8px;">🎁 <strong>Packages:</strong> Bronze, Silver, Gold, Platinum</li>
            <li style="margin-bottom: 8px;">👤 <strong>Root User:</strong> System administrator</li>
            <li style="margin-bottom: 8px;">⚙️ <strong>Settings:</strong> Default application configuration</li>
            <li style="margin-bottom: 8px;">🏠 <strong>Pages:</strong> Homepage sections and content</li>
        </ul>
    </div>

    <div class="button-group" id="button-group">
        <a href="{{ route('install.database') }}" class="btn btn-secondary">← Back</a>
        <button id="run-seeding-btn" type="button" class="btn btn-primary" onclick="runSeeding()">
            Load Initial Data
        </button>
    </div>

    <script>
        function runSeeding() {
            const btn = document.getElementById('run-seeding-btn');
            const statusContainer = document.getElementById('status-container');
            const seedingStatus = document.getElementById('seeding-status');
            const loadingSeeding = document.getElementById('loading-seeding');
            const seedingResult = document.getElementById('seeding-result');
            const buttonGroup = document.getElementById('button-group');

            btn.disabled = true;
            statusContainer.style.display = 'none';
            seedingStatus.style.display = 'block';
            loadingSeeding.style.display = 'block';
            seedingResult.style.display = 'none';

            fetch('{{ route("install.api.seeding") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                loadingSeeding.style.display = 'none';
                
                if (data.success) {
                    seedingResult.style.display = 'block';
                    
                    // Update button group
                    buttonGroup.innerHTML = `
                        <button type="button" class="btn btn-secondary" disabled>← Back (Data Loaded)</button>
                        <a href="{{ route('install.admin') }}" class="btn btn-primary">Continue to Admin Setup →</a>
                    `;
                } else {
                    statusContainer.style.display = 'block';
                    statusContainer.innerHTML = `
                        <div class="alert alert-danger">
                            <strong>Error:</strong> ${data.error || 'An error occurred during seeding'}
                        </div>
                    `;
                    seedingStatus.style.display = 'none';
                    btn.disabled = false;
                }
            })
            .catch(error => {
                loadingSeeding.style.display = 'none';
                seedingStatus.style.display = 'none';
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
