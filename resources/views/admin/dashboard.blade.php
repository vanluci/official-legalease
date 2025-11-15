@extends('layouts.admin.app')

@section('title', 'Admin Dashboard')

@section('content')
    <!-- Dashboard Cards -->
    <div class="dashboard-cards">
        <div class="card appointments">
            <div class="card-header">
                <div class="card-title">Today's Appointments</div>
                <div class="card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>{{ $todayAppointments }}</h3>
                <p>Scheduled for today</p>
            </div>
        </div>
        <div class="card clients">
            <div class="card-header">
                <div class="card-title">Total Clients</div>
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>{{ $totalClients }}</h3>
                <p>Registered clients</p>
            </div>
        </div>
        <div class="card revenue">
            <div class="card-header">
                <div class="card-title">Monthly Revenue</div>
                <div class="card-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>₱{{ number_format($monthlyRevenue, 2) }}</h3>
                <p>This month's earnings</p>
            </div>
        </div>
        <div class="card pending">
            <div class="card-header">
                <div class="card-title">Pending Actions</div>
                <div class="card-icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>{{ $pendingActions }}</h3>
                <p>Requires attention</p>
            </div>
        </div>
    </div>

    <!-- Today's Appointments Table -->
    <div class="table-container">
        <div class="table-header">
            <div class="table-title">Today's Appointments</div>
            <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary">Add New Appointment</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Time</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($todaysAppointments as $appointment)
                    <tr>
                        <td>{{ $appointment->client->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>
                            <span class="status {{ strtolower($appointment->status) }}">
                                {{ $appointment->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.appointments.show', $appointment) }}"
                                class="btn btn-primary btn-sm">View</a>
                            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-sm"
                                style="background-color: #f8f9fa;">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No appointments scheduled for today.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection