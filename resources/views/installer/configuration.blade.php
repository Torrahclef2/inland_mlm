@extends('installer.base')

@section('title', 'Configuration')
@section('progress', '25')

@section('content')
    <h2 style="color: #333; margin-bottom: 20px;">Application Configuration</h2>
    
    <form method="POST" action="{{ route('install.save-configuration') }}">
        @csrf

        <!-- Application Settings -->
        <h3 style="color: #667eea; font-size: 16px; margin-bottom: 15px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">Application Settings</h3>

        <div class="form-group">
            <label for="app_name">Application Name</label>
            <input type="text" id="app_name" name="app_name" value="{{ old('app_name', 'Inland MLM') }}" required>
            <small>The name of your application</small>
        </div>

        <div class="form-group">
            <label for="app_url">Application URL</label>
            <input type="url" id="app_url" name="app_url" value="{{ old('app_url', 'http://localhost/inland_MLM') }}" required>
            <small>The main URL where your application will be accessible</small>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" id="app_debug" name="app_debug" value="1" {{ old('app_debug') ? 'checked' : '' }}>
                <span class="checkbox-label" style="margin-left: 0;">Enable Debug Mode</span>
            </label>
            <small>Only enable for development. Disable in production!</small>
        </div>

        <!-- Database Settings -->
        <h3 style="color: #667eea; font-size: 16px; margin: 30px 0 15px; border-bottom: 2px solid #667eea; padding-bottom: 10px;">Database Settings</h3>

        <div class="form-group">
            <label for="db_connection">Database Type</label>
            <select id="db_connection" name="db_connection" required onchange="updateDatabaseFields()">
                <option value="sqlite" {{ old('db_connection') === 'sqlite' ? 'selected' : '' }}>SQLite</option>
                <option value="mysql" {{ old('db_connection') === 'mysql' ? 'selected' : '' }}>MySQL</option>
            </select>
            <small>Select your database type</small>
        </div>

        <!-- MySQL Fields -->
        <div id="mysql-fields" style="display: {{ old('db_connection') === 'mysql' ? 'block' : 'none' }};">
            <div class="form-group">
                <label for="db_host">Database Host</label>
                <input type="text" id="db_host" name="db_host" value="{{ old('db_host', '127.0.0.1') }}">
                <small>Usually localhost or 127.0.0.1</small>
            </div>

            <div class="form-group">
                <label for="db_port">Database Port</label>
                <input type="text" id="db_port" name="db_port" value="{{ old('db_port', '3306') }}">
                <small>Default port for MySQL is 3306</small>
            </div>

            <div class="form-group">
                <label for="db_username">Database Username</label>
                <input type="text" id="db_username" name="db_username" value="{{ old('db_username', 'root') }}">
                <small>Your database user</small>
            </div>

            <div class="form-group">
                <label for="db_password">Database Password</label>
                <input type="password" id="db_password" name="db_password" value="{{ old('db_password') }}">
                <small>Leave blank if no password is set</small>
            </div>
        </div>

        <div class="form-group">
            <label for="db_database">Database Name</label>
            <input type="text" id="db_database" name="db_database" value="{{ old('db_database', 'inlandmlm') }}" required>
            <small>The database name to use for this application</small>
        </div>

        <div class="button-group">
            <a href="{{ route('install.welcome') }}" class="btn btn-secondary">← Back</a>
            <button type="submit" class="btn btn-primary">Continue to Database →</button>
        </div>
    </form>

    <script>
        function updateDatabaseFields() {
            const dbConnection = document.getElementById('db_connection').value;
            const mysqlFields = document.getElementById('mysql-fields');
            
            if (dbConnection === 'mysql') {
                mysqlFields.style.display = 'block';
                document.getElementById('db_host').required = true;
                document.getElementById('db_port').required = true;
                document.getElementById('db_username').required = true;
            } else {
                mysqlFields.style.display = 'none';
                document.getElementById('db_host').required = false;
                document.getElementById('db_port').required = false;
                document.getElementById('db_username').required = false;
            }
        }
    </script>
@endsection
