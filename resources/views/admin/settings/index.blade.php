@extends('layouts.admin.app')

@section('title', 'System Settings')

@section('content')
    <div class="form-container">
        <div class="table-header">
            <h2 class="table-title">System Settings</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="site_name" class="form-control"
                        value="{{ old('site_name', $settings['site_name'] ?? 'Legal Ease') }}" required>
                    <small class="text-muted">The name of your website as it appears to users</small>
                </div>

                <div class="form-group">
                    <label for="site_email">Site Email</label>
                    <input type="email" id="site_email" name="site_email" class="form-control"
                        value="{{ old('site_email', $settings['site_email'] ?? '') }}" required>
                    <small class="text-muted">Main contact email for notifications and client communication</small>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="business_hours_start">Business Hours Start</label>
                    <input type="time" id="business_hours_start" name="business_hours_start" class="form-control"
                        value="{{ old('business_hours_start', $settings['business_hours_start'] ?? '09:00') }}" required>
                </div>

                <div class="form-group">
                    <label for="business_hours_end">Business Hours End</label>
                    <input type="time" id="business_hours_end" name="business_hours_end" class="form-control"
                        value="{{ old('business_hours_end', $settings['business_hours_end'] ?? '17:00') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="appointment_interval">Appointment Interval (minutes)</label>
                    <input type="number" id="appointment_interval" name="appointment_interval" class="form-control" min="15"
                        step="15" value="{{ old('appointment_interval', $settings['appointment_interval'] ?? '30') }}"
                        required>
                    <small class="text-muted">Time between appointments in minutes</small>
                </div>

                <div class="form-group">
                    <label for="notarial_fee_minimum">Minimum Notarial Fee</label>
                    <input type="number" id="notarial_fee_minimum" name="notarial_fee_minimum" class="form-control" min="0"
                        step="50" value="{{ old('notarial_fee_minimum', $settings['notarial_fee_minimum'] ?? '500') }}"
                        required>
                    <small class="text-muted">Minimum fee for notarial services (in PHP)</small>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="maintenance_mode">Maintenance Mode</label>
                    <select id="maintenance_mode" name="maintenance_mode" class="form-control">
                        <option value="0" {{ (old('maintenance_mode', $settings['maintenance_mode'] ?? '0') == '0') ? 'selected' : '' }}>Disabled</option>
                        <option value="1" {{ (old('maintenance_mode', $settings['maintenance_mode'] ?? '0') == '1') ? 'selected' : '' }}>Enabled</option>
                    </select>
                    <small class="text-muted">Enable to temporarily disable client access to the system</small>
                </div>

                <div class="form-group">
                    <label for="backup_frequency">Automatic Backup Frequency</label>
                    <select id="backup_frequency" name="backup_frequency" class="form-control">
                        <option value="daily" {{ (old('backup_frequency', $settings['backup_frequency'] ?? 'daily') == 'daily') ? 'selected' : '' }}>Daily</option>
                        <option value="weekly" {{ (old('backup_frequency', $settings['backup_frequency'] ?? 'daily') == 'weekly') ? 'selected' : '' }}>Weekly</option>
                        <option value="monthly" {{ (old('backup_frequency', $settings['backup_frequency'] ?? 'daily') == 'monthly') ? 'selected' : '' }}>Monthly</option>
                    </select>
                    <small class="text-muted">How often to create automatic backups of the system</small>
                </div>
            </div>

            <div class="form-group">
                <label for="announcement">System Announcement</label>
                <textarea id="announcement" name="announcement" class="form-control"
                    rows="3">{{ old('announcement', $settings['announcement'] ?? '') }}</textarea>
                <small class="text-muted">Message to display to all users (leave blank for no announcement)</small>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Save Settings</button>
                <button type="reset" class="btn" style="background-color: #f8f9fa;">Reset</button>
            </div>
        </form>
    </div>

    <div class="form-container mt-4">
        <div class="table-header">
            <h2 class="table-title">System Information</h2>
        </div>

        <table>
            <tbody>
                <tr>
                    <td><strong>PHP Version</strong></td>
                    <td>{{ phpversion() }}</td>
                </tr>
                <tr>
                    <td><strong>Laravel Version</strong></td>
                    <td>{{ app()->version() }}</td>
                </tr>
                <tr>
                    <td><strong>Database</strong></td>
                    <td>{{ config('database.connections.' . config('database.default') . '.driver') }}</td>
                </tr>
                <tr>
                    <td><strong>Server Time</strong></td>
                    <td>{{ now() }}</td>
                </tr>
                <tr>
                    <td><strong>Last Backup</strong></td>
                    <td>{{ $settings['last_backup'] ?? 'No backup yet' }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection