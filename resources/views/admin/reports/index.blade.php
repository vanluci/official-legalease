@extends('layouts.admin.app')

@section('title', 'Reports')

@section('content')
    <div class="dashboard-cards">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Appointments Report</div>
                <div class="card-icon" style="background-color: var(--primary-color)">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="card-content">
                <p>View detailed appointment statistics and trends</p>
                <a href="{{ route('admin.reports.appointments') }}" class="btn btn-primary mt-3">View Report</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Revenue Report</div>
                <div class="card-icon" style="background-color: var(--success-color)">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
            <div class="card-content">
                <p>Track revenue and financial performance</p>
                <a href="{{ route('admin.reports.revenue') }}" class="btn btn-primary mt-3">View Report</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Services Report</div>
                <div class="card-icon" style="background-color: var(--accent-color)">
                    <i class="fas fa-file-contract"></i>
                </div>
            </div>
            <div class="card-content">
                <p>Analyze popular services and usage patterns</p>
                <a href="{{ route('admin.reports.services') }}" class="btn btn-primary mt-3">View Report</a>
            </div>
        </div>
    </div>
@endsection