@extends('installer.base')

@section('title', 'Initial Data Setup')
@section('progress', '65')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Initial Data Setup</h2>
    
    <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
        We'll load initial data including packages, default settings, and optionally sample/demo data. This data is essential for the application to function properly.
    </p>

    <div id="status-container" style="margin-bottom: 20px;">
        <div class="alert alert-info">
            You can choose to include demo data with sample users and transactions to explore the platform features.
        </div>
    </div>

    <!-- Demo Data Option -->
    <div style="background: #f9f9f9; padding: 20px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #667eea;">
        <label style="display: flex; align-items: center; margin-bottom: 10px; cursor: pointer;">
            <input type="checkbox" id="include_demo" name="include_demo" value="1" style="width: auto; margin-right: 12px;" checked>
            <span style="color: #333; font-weight: 500;">Include Demo Data</span>
        </label>
        <p style="color: #666; margin: 0; font-size: 13px; margin-left: 32px; line-height: 1.5;">
            Load sample users, transactions, and commissions to explore the MLM features. 
            This includes a demo user network with various package levels and transaction history. 
            <strong>Can be deleted later from the admin panel.</strong>
        </p>
    </div>

    <div id="seeding-status" style="display: none;">
        <div class="loading" id="loading-seeding">
            <div class="spinner"></div>
            <p id="loading-text">Loading initial data...</p>
        </div>
        <div id="seeding-result" style="display: none;">
            <div class="alert alert-success">
                <strong>✓ Database seeding completed successfully!</strong>
                <p style="margin-top: 10px;" id="seeding-message">Initial data has been loaded.</p>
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
            <li id="demo-item" style="margin-bottom: 8px; display: none;">📊 <strong>Demo Data:</strong> Sample users, transactions, and commissions</li>
        </ul>
    </div>

    <div class="button-group" id="button-group">
        <a href="{{ route('install.database') }}" class="btn btn-secondary">← Back</a>
        <button id="run-seeding-btn" type="button" class="btn btn-primary" onclick="runSeeding()">
            Load Initial Data
        </button>
    </div>

    <script>
        // Show/hide demo item based on checkbox
        const demoCheckbox = document.getElementById('include_demo');
        const demoItem = document.getElementById('demo-item');
        
        function updateDemoDisplay() {
            if (demoCheckbox.checked) {
                demoItem.style.display = 'list-item';
            } else {
                demoItem.style.display = 'none';
            }
        }
        
        demoCheckbox.addEventListener('change', updateDemoDisplay);
        updateDemoDisplay(); // Initial display

        function runSeeding() {
            const btn = document.getElementById('run-seeding-btn');
            const statusContainer = document.getElementById('status-container');
            const seedingStatus = document.getElementById('seeding-status');
            const loadingSeeding = document.getElementById('loading-seeding');
            const loadingText = document.getElementById('loading-text');
            const seedingResult = document.getElementById('seeding-result');
            const seedingMessage = document.getElementById('seeding-message');
            const buttonGroup = document.getElementById('button-group');
            const includeDemo = document.getElementById('include_demo').checked;

            btn.disabled = true;
            statusContainer.style.display = 'none';
            seedingStatus.style.display = 'block';
            loadingSeeding.style.display = 'block';
            seedingResult.style.display = 'none';

            loadingText.textContent = includeDemo 
                ? 'Loading initial data and demo data...' 
                : 'Loading initial data...';

            fetch('{{ route("install.api.seeding") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    include_demo: includeDemo
                })
            })
            .then(response => response.json())
            .then(data => {
                loadingSeeding.style.display = 'none';
                
                if (data.success) {
                    seedingResult.style.display = 'block';
                    
                    // Update message based on demo data inclusion
                    let message = 'Initial data has been loaded.';
                    if (data.demo_loaded) {
                        message += ' Demo data with sample users and transactions is ready for exploration.';
                    }
                    seedingMessage.textContent = message;
                    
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
