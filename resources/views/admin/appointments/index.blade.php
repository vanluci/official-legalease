@extends('layouts.admin.app')
@include('layouts.admin.styles')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Appointments</h1>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-calendar-alt me-1"></i>
                    Appointments List
                </div>
                <a href="{{ route('admin.appointments.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> New Appointment
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($appointments as $appointment)
                                                <tr>
                                                    <td>{{ $appointment->appointment_date->format('M d, Y h:i A') }}</td>
                                                    <td>{{ $appointment->client->full_name }}</td>
                                                    <td>{{ $appointment->service->name }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ 
                                                                                        $appointment->status === 'completed' ? 'success' :
                                ($appointment->status === 'confirmed' ? 'primary' :
                                    ($appointment->status === 'cancelled' ? 'danger' : 'warning'))
                                                                                    }}">
                                                            {{ ucfirst($appointment->status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="{{ route('admin.appointments.show', $appointment) }}"
                                                                class="btn btn-info btn-sm">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('admin.appointments.edit', $appointment) }}"
                                                                class="btn btn-primary btn-sm">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <form action="{{ route('admin.appointments.destroy', $appointment) }}" method="POST"
                                                                class="d-inline"
                                                                onsubmit="return confirm('Are you sure you want to delete this appointment?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No appointments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    {{ $appointments->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection