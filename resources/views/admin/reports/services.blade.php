@extends('layouts.admin.app')

@section('title', 'Services Report')

@section('content')
    <div class="dashboard-cards">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Most Popular Service</div>
                <div class="card-icon" style="background-color: var(--primary-color)">
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <div class="card-content">
                @php
                    $mostPopular = $services->sortByDesc('appointments_count')->first();
                @endphp
                <h3>{{ $mostPopular->name }}</h3>
                <p>{{ $mostPopular->appointments_count }} appointments this month</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Total Services</div>
                <div class="card-icon" style="background-color: var(--success-color)">
                    <i class="fas fa-list"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>{{ $services->count() }}</h3>
                <p>Available services</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Total Appointments</div>
                <div class="card-icon" style="background-color: var(--accent-color)">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>{{ $services->sum('appointments_count') }}</h3>
                <p>This month</p>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Services Usage Report</h2>
            <a href="{{ route('admin.reports.export', ['type' => 'services']) }}" class="btn"
                style="background-color: #f8f9fa;">Export</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Description</th>
                    <th>Base Fee</th>
                    <th>Appointments</th>
                    <th>Revenue</th>
                    <th>Usage %</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalAppointments = $services->sum('appointments_count');
                @endphp
                @foreach($services as $service)
                    <tr>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->description }}</td>
                        <td>₱{{ number_format($service->base_fee, 2) }}</td>
                        <td>{{ $service->appointments_count }}</td>
                        <td>₱{{ number_format($service->appointments_count * $service->base_fee, 2) }}</td>
                        <td>
                            @if($totalAppointments > 0)
                                {{ number_format(($service->appointments_count / $totalAppointments) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Totals</strong></td>
                    <td><strong>{{ $totalAppointments }}</strong></td>
                    <td><strong>₱{{ number_format($services->sum(function ($service) {
        return $service->appointments_count * $service->base_fee;
    }), 2) }}</strong></td>
                    <td><strong>100%</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Service Performance Chart -->
    <div class="card mt-4">
        <div class="card-header">
            <h2 class="table-title">Service Performance Chart</h2>
        </div>
        <div class="card-body">
            <canvas id="servicesChart"></canvas>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('servicesChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($services->pluck('name')) !!},
                    datasets: [{
                        label: 'Number of Appointments',
                        data: {!! json_encode($services->pluck('appointments_count')) !!},
                        backgroundColor: 'rgba(26, 58, 95, 0.8)',
                        borderColor: 'rgba(26, 58, 95, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush