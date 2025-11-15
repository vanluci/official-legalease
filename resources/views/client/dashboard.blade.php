@extends('layouts.client.app')

@section('title', 'Client Dashboard')

@section('content')
    <div class="dashboard-header">
        <h1>Welcome Back, {{ auth()->user()->name }}</h1>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h2 class="card-title">Quick Actions</h2>
        <div class="quick-actions">
            <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">
                <i class="fas fa-calendar-plus"></i> Schedule New Appointment
            </a>
            <a href="{{ route('client.appointments.index') }}" class="btn btn-outline">
                <i class="fas fa-list"></i> View All Appointments
            </a>
        </div>
    </div>

    <!-- Upcoming Appointments -->
    <div class="table-container">
        <div class="table-header">
            <h2 class="card-title">Upcoming Appointments</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingAppointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>
                            <span class="status {{ strtolower($appointment->status) }}">
                                {{ $appointment->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('client.appointments.show', $appointment) }}" class="btn btn-primary btn-sm">View
                                Details</a>
                            @if($appointment->status === 'pending')
                                <a href="{{ route('client.appointments.edit', $appointment) }}"
                                    class="btn btn-outline btn-sm">Edit</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No upcoming appointments.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Available Services -->
    <div class="table-container">
        <div class="table-header">
            <h2 class="card-title">Our Services</h2>
        </div>
        <div class="services-grid">
            @foreach($notarialServices as $service)
                <div class="service-card">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description }}</p>
                    <div class="service-footer">
                        <span class="fee">Starting at ₱{{ number_format($service->base_fee, 2) }}</span>
                        <a href="{{ route('client.appointments.create', ['service' => $service->id]) }}"
                            class="btn btn-primary btn-sm">Book Now</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Appointments History -->
    <div class="table-container">
        <div class="table-header">
            <h2 class="card-title">Recent Appointments</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Fee</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pastAppointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>
                            <span class="status {{ strtolower($appointment->status) }}">
                                {{ $appointment->status }}
                            </span>
                        </td>
                        <td>₱{{ number_format($appointment->notarial_fee, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No past appointments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('styles')
    <style>
        .dashboard-header {
            margin-bottom: 2rem;
        }

        .dashboard-header h1 {
            color: var(--primary-color);
            font-size: 2rem;
        }

        .quick-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
            padding: 1rem;
        }

        .service-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card h3 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .service-card p {
            color: var(--gray-color);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .service-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .fee {
            color: var(--primary-color);
            font-weight: 600;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush