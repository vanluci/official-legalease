@extends('layouts.admin.app')
@include('layouts.admin.styles')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">View Appointment</h1>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-calendar-day me-1"></i>
                Appointment Details
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Client Information</h5>
                        <p><strong>Name:</strong> {{ $appointment->client->full_name }}</p>
                        <p><strong>Email:</strong> {{ $appointment->client->email }}</p>
                        <p><strong>Phone:</strong> {{ $appointment->client->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Service Details</h5>
                        <p><strong>Service:</strong> {{ $appointment->service->name }}</p>
                        <p><strong>Price:</strong> ${{ number_format($appointment->service->price, 2) }}</p>
                        <p><strong>Duration:</strong> {{ $appointment->service->duration }} minutes</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Appointment Information</h5>
                        <p><strong>Date & Time:</strong> {{ $appointment->appointment_date->format('M d, Y h:i A') }}</p>
                        <p><strong>Status:</strong>
                            <span class="badge bg-{{ 
                                    $appointment->status === 'completed' ? 'success' :
        ($appointment->status === 'confirmed' ? 'primary' :
            ($appointment->status === 'cancelled' ? 'danger' : 'warning'))
                                }}">
                                {{ ucfirst($appointment->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Additional Information</h5>
                        <p><strong>Created:</strong> {{ $appointment->created_at->format('M d, Y h:i A') }}</p>
                        <p><strong>Last Updated:</strong> {{ $appointment->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                @if($appointment->notes)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Notes</h5>
                            <p>{{ $appointment->notes }}</p>
                        </div>
                    </div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5>Actions</h5>
                        <div class="btn-group">
                            @if($appointment->status === 'pending')
                                <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="confirmed">
                                    <button type="submit" class="btn btn-success me-2">
                                        <i class="fas fa-check me-1"></i> Confirm Appointment
                                    </button>
                                </form>
                            @endif

                            @if($appointment->status === 'confirmed')
                                <button type="button" class="btn btn-success me-2" data-bs-toggle="modal"
                                    data-bs-target="#completeModal">
                                    <i class="fas fa-check-double me-1"></i> Mark as Completed
                                </button>
                            @endif

                            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-primary me-2">
                                <i class="fas fa-edit me-1"></i> Edit Appointment
                            </a>

                            @if($appointment->status === 'pending' || $appointment->status === 'confirmed')
                                <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="btn btn-danger me-2"
                                        onclick="return confirm('Are you sure you want to cancel this appointment?')">
                                        <i class="fas fa-times me-1"></i> Cancel Appointment
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.appointments.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Complete Appointment Modal -->
                <div class="modal fade" id="completeModal" tabindex="-1" aria-labelledby="completeModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('admin.appointments.update', $appointment) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="completed">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="completeModalLabel">Complete Appointment</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="service_fee" class="form-label">Service Fee</label>
                                        <div class="input-group">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" id="service_fee" name="service_fee"
                                                value="{{ $appointment->service->base_fee }}" required step="0.01">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="completion_notes" class="form-label">Completion Notes</label>
                                        <textarea class="form-control" id="completion_notes" name="completion_notes"
                                            rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success">Complete & Record Payment</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection