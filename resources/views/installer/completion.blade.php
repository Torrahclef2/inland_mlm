@extends('installer.base')

@section('title', 'Complete Setup')
@section('progress', '95')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Setup Complete!</h2>
    
    <p style="color: #666; margin-bottom: 20px; line-height: 1.6;">
        Almost there! We're finalizing the installation by generating the application key and clearing caches. This is the final step.
    </p>

    <div id="status-container" style="margin-bottom: 20px;">
        <div class="alert alert-info">
            Click the button below to finalize the installation.
        </div>
    </div>

    <div id="finalize-status" style="display: none;">
        <div class="loading" id="loading-finalize">
            <div class="spinner"></div>
            <p>Finalizing installation...</p>
        </div>
        <div id="finalize-result" style="display: none;">
            <div class="alert alert-success">
                <strong>✓ Installation completed successfully!</strong>
                <p style="margin-top: 10px;">Your application is ready to use.</p>
            </div>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <h4 style="color: #333; margin-bottom: 15px;">Final steps:</h4>
        <ul style="color: #666; padding-left: 20px;">
            <li style="margin-bottom: 8px;">🔑 Generate application key</li>
            <li style="margin-bottom: 8px;">🧹 Clear configuration cache</li>
            <li style="margin-bottom: 8px;">⚡ Clear application cache</li>
            <li style="margin-bottom: 8px;">✅ Mark application as installed</li>
        </ul>
    </div>

    <div class="button-group" id="button-group">
        <a href="{{ route('install.admin') }}" class="btn btn-secondary">← Back</a>
        <button id="finalize-btn" type="button" class="btn btn-primary" onclick="finalizeInstallation()">
            Finalize Installation
        </button>
    </div>

    <script>
        function finalizeInstallation() {
            const btn = document.getElementById('finalize-btn');
            const statusContainer = document.getElementById('status-container');
            const finalizeStatus = document.getElementById('finalize-status');
            const loadingFinalize = document.getElementById('loading-finalize');
            const finalizeResult = document.getElementById('finalize-result');
            const buttonGroup = document.getElementById('button-group');

            btn.disabled = true;
            statusContainer.style.display = 'none';
            finalizeStatus.style.display = 'block';
            loadingFinalize.style.display = 'block';
            finalizeResult.style.display = 'none';

            fetch('{{ route("install.api.finalize") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                loadingFinalize.style.display = 'none';
                
                if (data.success) {
                    finalizeResult.style.display = 'block';
                    
                    // Update button group
                    setTimeout(() => {
                        window.location.href = '/';
                    }, 3000);
                    
                    buttonGroup.innerHTML = `
                        <div class="alert alert-success" style="width: 100%; text-align: center;">
                            Redirecting to homepage in 3 seconds...
                        </div>
                    `;
                } else {
                    statusContainer.style.display = 'block';
                    statusContainer.innerHTML = `
                        <div class="alert alert-danger">
                            <strong>Error:</strong> ${data.error || 'An error occurred during finalization'}
                        </div>
                    `;
                    finalizeStatus.style.display = 'none';
                    btn.disabled = false;
                }
            })
            .catch(error => {
                loadingFinalize.style.display = 'none';
                finalizeStatus.style.display = 'none';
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
