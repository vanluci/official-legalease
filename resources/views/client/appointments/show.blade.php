@extends('layouts.client.app')

@section('title', 'Appointment Details')

@section('content')
    <div class="page-header">
        <div class="header-content">
            <h1>Appointment Details</h1>
            <div class="header-actions">
                <a href="{{ route('client.appointments.index') }}" class="btn btn-outline">
                    <i class="fas fa-arrow-left"></i> Back to Appointments
                </a>
                @if($appointment->status === 'pending')
                    <a href="{{ route('client.appointments.edit', $appointment) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Appointment
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="appointment-details">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Appointment Information</h2>
                <span class="status {{ strtolower($appointment->status) }}">
                    {{ $appointment->status }}
                </span>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <label>Service Type</label>
                    <span>{{ $appointment->service->name }}</span>
                </div>

                <div class="detail-item">
                    <label>Date</label>
                    <span>{{ $appointment->appointment_date->format('F d, Y') }}</span>
                </div>

                <div class="detail-item">
                    <label>Time</label>
                    <span>{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}</span>
                </div>

                <div class="detail-item">
                    <label>Notarial Fee</label>
                    <span>₱{{ number_format($appointment->notarial_fee, 2) }}</span>
                </div>
            </div>

            <div class="detail-full">
                <label>Document Description</label>
                <p>{{ $appointment->document_description }}</p>
            </div>

            @if($appointment->notes)
                <div class="detail-full">
                    <label>Additional Notes</label>
                    <p>{{ $appointment->notes }}</p>
                </div>
            @endif
        </div>

        @if($appointment->status === 'confirmed')
            <div class="card mt-4">
                <h2 class="card-title">Important Information</h2>
                <div class="info-list">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h3>Location</h3>
                            <p>123 Legal Office Building, Example Street, City</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-id-card"></i>
                        <div>
                            <h3>Required Documents</h3>
                            <p>Please bring:</p>
                            <ul>
                                <li>Valid government-issued ID</li>
                                <li>Original documents to be notarized</li>
                                <li>Any supporting documentation mentioned in your document description</li>
                            </ul>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h3>Reminders</h3>
                            <ul>
                                <li>Please arrive 10 minutes before your scheduled time</li>
                                <li>Payment can be made through cash or card</li>
                                <li>Rescheduling must be done at least 24 hours before</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($appointment->status === 'pending')
            <div class="card mt-4">
                <form action="{{ route('client.appointments.destroy', $appointment) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                    @csrf
                    @method('DELETE')
                    <h2 class="card-title">Cancel Appointment</h2>
                    <p>If you need to cancel this appointment, please click the button below. Note that cancellation is only
                        available for pending appointments.</p>
                    <button type="submit" class="btn btn-danger mt-3">Cancel Appointment</button>
                </form>
            </div>
        @endif
    </div>
@endsection

@push('styles')
    <style>
        .page-header {
            margin-bottom: 2rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-content h1 {
            color: var(--primary-color);
            font-size: 2rem;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .appointment-details {
            max-width: 800px;
            margin: 0 auto;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .detail-item label,
        .detail-full label {
            display: block;
            color: var(--gray-color);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .detail-item span {
            display: block;
            color: var(--dark-color);
            font-size: 1.1rem;
            font-weight: 500;
        }

        .detail-full {
            margin-bottom: 1.5rem;
        }

        .detail-full p {
            line-height: 1.6;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .info-item {
            display: flex;
            gap: 1rem;
        }

        .info-item i {
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        .info-item h3 {
            color: var(--primary-color);
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .info-item ul {
            list-style-type: none;
            padding: 0;
        }

        .info-item li {
            margin-bottom: 0.5rem;
            position: relative;
            padding-left: 1.5rem;
        }

        .info-item li:before {
            content: "•";
            position: absolute;
            left: 0;
            color: var(--primary-color);
        }

        .mt-3 {
            margin-top: 1rem;
        }

        .mt-4 {
            margin-top: 1.5rem;
        }
    </style>
@endpush