@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">View Journal Entry</h1>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-book me-1"></i>
                Journal Entry Details
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Client Information</h5>
                        <p><strong>Name:</strong> {{ $journal->client->full_name }}</p>
                        <p><strong>Email:</strong> {{ $journal->client->email }}</p>
                        <p><strong>Phone:</strong> {{ $journal->client->phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Appointment Details</h5>
                        <p><strong>Date:</strong> {{ $journal->appointment->appointment_date->format('M d, Y h:i A') }}</p>
                        <p><strong>Service:</strong> {{ $journal->appointment->service->name }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($journal->appointment->status) }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <h5>Document Information</h5>
                        <p><strong>Document Type:</strong> {{ $journal->document_type }}</p>
                        <p><strong>ID Type:</strong> {{ $journal->id_type }}</p>
                        <p><strong>ID Number:</strong> {{ $journal->id_number }}</p>
                        <p><strong>Notarial Fee:</strong> ${{ number_format($journal->notarial_fee, 2) }}</p>
                    </div>
                </div>

                @if($journal->additional_notes)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5>Additional Notes</h5>
                            <p>{{ $journal->additional_notes }}</p>
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <a href="{{ route('admin.journal.edit', $journal) }}" class="btn btn-primary">
                            <i class="fas fa-edit me-1"></i> Edit Entry
                        </a>
                        <a href="{{ route('admin.journal.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection