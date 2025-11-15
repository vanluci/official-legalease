@extends('layouts.client.app')

@section('title', 'Edit Appointment')

@section('content')
    <div class="page-header">
        <h1>Edit Appointment</h1>
        <p>You can modify your appointment details below.</p>
    </div>

    <div class="card">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('client.appointments.update', $appointment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="service_id">Service Type</label>
                <select name="service_id" id="service_id" class="form-control" required>
                    <option value="">Select a service</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" 
                                data-fee="{{ $service->base_fee }}"
                                {{ old('service_id', $appointment->service_id) == $service->id ? 'selected' : '' }}>
                            {{ $service->name }} - ₱{{ number_format($service->base_fee, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="appointment_date">Appointment Date</label>
                    <input type="date" id="appointment_date" name="appointment_date" class="form-control" 
                           min="{{ date('Y-m-d') }}" 
                           max="{{ date('Y-m-d', strtotime('+30 days')) }}"
                           value="{{ old('appointment_date', $appointment->appointment_date->format('Y-m-d')) }}" 
                           required>
                </div>
                <div class="form-group">
                    <label for="appointment_time">Appointment Time</label>
                    <select name="appointment_time" id="appointment_time" class="form-control" required>
                        <option value="">Select a time slot</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="document_description">Document Description</label>
                <textarea name="document_description" id="document_description" class="form-control" 
                          rows="4" required>{{ old('document_description', $appointment->document_description) }}</textarea>
                <small class="form-text text-muted">Please provide details about the document(s) that need to be notarized.</small>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Update Appointment</button>
                <a href="{{ route('client.appointments.show', $appointment) }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const appointmentDate = document.getElementById('appointment_date');
    const appointmentTime = document.getElementById('appointment_time');
    const existingAppointments = @json($existingAppointments);
    const settings = @json($settings);
    const currentAppointment = {
        date: @json($appointment->appointment_date->format('Y-m-d')),
        time: @json($appointment->appointment_time->format('H:i'))
    };

    function generateTimeSlots() {
        const selectedDate = appointmentDate.value;
        const slots = [];
        
        if (!selectedDate) {
            return slots;
        }

        const [startHour, startMinute] = settings.business_hours_start.split(':');
        const [endHour, endMinute] = settings.business_hours_end.split(':');
        let current = new Date(selectedDate);
        current.setHours(parseInt(startHour), parseInt(startMinute), 0);
        
        const end = new Date(selectedDate);
        end.setHours(parseInt(endHour), parseInt(endMinute), 0);

        while (current < end) {
            const timeString = current.toTimeString().slice(0, 5);
            const isCurrentAppointment = selectedDate === currentAppointment.date && 
                                       timeString === currentAppointment.time;
            const booked = existingAppointments[selectedDate]?.includes(timeString) && !isCurrentAppointment;
            
            if (!booked) {
                slots.push(timeString);
            }

            current = new Date(current.getTime() + settings.appointment_interval * 60000);
        }

        return slots;
    }

    function updateTimeSlots() {
        const slots = generateTimeSlots();
        const currentTime = appointmentTime.value;
        appointmentTime.innerHTML = '<option value="">Select a time slot</option>';
        
        slots.forEach(slot => {
            const option = document.createElement('option');
            option.value = slot;
            option.textContent = new Date(`2000-01-01T${slot}`).toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit'
            });
            if (slot === currentTime || (appointmentDate.value === currentAppointment.date && slot === currentAppointment.time)) {
                option.selected = true;
            }
            appointmentTime.appendChild(option);
        });
    }

    appointmentDate.addEventListener('change', updateTimeSlots);
    updateTimeSlots();
});
</script>
@endpush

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

    .form-row {
        display: flex;
        gap: 1rem;
    }

    .form-row .form-group {
        flex: 1;
    }

    .form-text {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .form-buttons {
        margin-top: 2rem;
        display: flex;
        gap: 1rem;
    }

    @media (max-width: 768px) {
        .form-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>
@endpush