@extends('layouts.client.app')

@section('title', 'My Appointments')

@section('content')
    <div class="page-header">
            <h1>My Appointments</h1>
            <p>View and manage your notarial appointments.</p>
    </div>

        <div class="mb-4">
            <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">
                <i class="fas fa-calendar-plus"></i> Schedule New Appointment
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            @if($appointments->isEmpty())
                <div class="p-4 text-center">
                    <p class="text-gray-500">You haven't scheduled any appointments yet.</p>
                    <a href="{{ route('client.appointments.create') }}" class="text-primary hover:underline">
                        Schedule your first appointment
                    </a>
                </div>
            @else
            <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                        <th>Date & Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td>
                                <div class="font-medium">{{ $appointment->service->name }}</div>
                                <div class="text-sm text-gray-500">₱{{ number_format($appointment->service->base_fee, 2) }}</div>
                            </td>
                            <td>{{ $appointment->getFormattedDateTime() }}</td>
                            <td>
                                <span class="badge {{ $appointment->getStatusBadgeClass() }}">
                                    {{ ucfirst($appointment->status) }}
                            </span>
                        </td>
                        <td>
                                <div class="btn-group">
                                    <a href="{{ route('client.appointments.show', $appointment) }}" 
                                       class="btn btn-sm btn-outline-secondary">
                                        View Details
                                    </a>

                                    @if($appointment->canBeModified())
                                        <a href="{{ route('client.appointments.edit', $appointment) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                    @endif

                                    @if($appointment->canBeCancelled())
                                        <form action="{{ route('client.appointments.destroy', $appointment) }}" 
                                              method="POST" 
                                              class="inline-block"
                                              onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                    @csrf
                                    @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Cancel
                                    </button>
                                </form>
                                    @endif
                                </div>
                        </td>
                    </tr>
                    @endforeach
            </tbody>
        </table>
            </div>

            <div class="card-footer">
        {{ $appointments->links() }}
            </div>
            @endif
    </div>
@endsection

@push('styles')
    <style>
        .page-header {
            margin-bottom: 2rem;
        }

            .page-header h1 {
                color: var(--primary-color);
                font-size: 2rem;
                margin-bottom: 0.5rem;
        }

            .badge {
                display: inline-block;
                padding: 0.25rem 0.75rem;
                font-size: 0.875rem;
                font-weight: 500;
                line-height: 1.25rem;
                border-radius: 9999px;
        }

            .btn-group {
                display: flex;
                gap: 0.5rem;
        }

            .card-footer {
                padding: 1rem;
                background-color: #f9fafb;
                border-top: 1px solid #e5e7eb;
        }

            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table {
                width: 100%;
                margin-bottom: 0;
                background-color: transparent;
                border-collapse: collapse;
            }

            .table th,
            .table td {
                padding: 1rem;
                vertical-align: top;
                border-top: 1px solid #e5e7eb;
            }

            .table thead th {
                vertical-align: bottom;
                border-bottom: 2px solid #e5e7eb;
                font-weight: 600;
                text-align: left;
            }

            @media (max-width: 768px) {
                .btn-group {
                    flex-direction: column;
                }

                .table td {
                    white-space: normal;
                }
        }
    </style>
@endpush