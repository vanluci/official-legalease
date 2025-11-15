@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Journal Entry</h1>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-edit me-1"></i>
                Edit Journal Entry
            </div>
            <div class="card-body">
                <form action="{{ route('admin.journal.update', $journal) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="appointment_id" class="form-label">Select Appointment</label>
                        <select class="form-control @error('appointment_id') is-invalid @enderror" id="appointment_id"
                            name="appointment_id" required>
                            <option value="">Choose an appointment...</option>
                            @foreach($appointments as $appointment)
                                <option value="{{ $appointment->id }}" {{ old('appointment_id', $journal->appointment_id) == $appointment->id ? 'selected' : '' }}>
                                    {{ $appointment->client->full_name }} - {{ $appointment->service->name }}
                                    ({{ $appointment->appointment_date->format('M d, Y h:i A') }})
                                </option>
                            @endforeach
                        </select>
                        @error('appointment_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="document_type" class="form-label">Document Type</label>
                        <input type="text" class="form-control @error('document_type') is-invalid @enderror"
                            id="document_type" name="document_type"
                            value="{{ old('document_type', $journal->document_type) }}" required>
                        @error('document_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_type" class="form-label">ID Type</label>
                                <input type="text" class="form-control @error('id_type') is-invalid @enderror" id="id_type"
                                    name="id_type" value="{{ old('id_type', $journal->id_type) }}" required>
                                @error('id_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_number" class="form-label">ID Number</label>
                                <input type="text" class="form-control @error('id_number') is-invalid @enderror"
                                    id="id_number" name="id_number" value="{{ old('id_number', $journal->id_number) }}"
                                    required>
                                @error('id_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notarial_fee" class="form-label">Notarial Fee</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control @error('notarial_fee') is-invalid @enderror"
                                id="notarial_fee" name="notarial_fee"
                                value="{{ old('notarial_fee', $journal->notarial_fee) }}" step="0.01" min="0" required>
                        </div>
                        @error('notarial_fee')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="additional_notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control @error('additional_notes') is-invalid @enderror" id="additional_notes"
                            name="additional_notes"
                            rows="3">{{ old('additional_notes', $journal->additional_notes) }}</textarea>
                        @error('additional_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">Update Entry</button>
                        <a href="{{ route('admin.journal.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection