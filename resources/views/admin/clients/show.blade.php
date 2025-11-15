@extends('layouts.admin.app')

@section('title', 'Client Details')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="table-title">Client Information</h2>
                <div>
                    <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary">Edit Client</a>
                    <a href="{{ route('admin.clients.index') }}" class="btn" style="background-color: #f8f9fa;">Back to
                        List</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="font-weight-bold">Name:</label>
                        <p>{{ $client->name }}</p>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Email:</label>
                        <p>{{ $client->email }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="font-weight-bold">Phone:</label>
                        <p>{{ $client->phone ?? 'Not provided' }}</p>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Address:</label>
                        <p>{{ $client->address ?? 'Not provided' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container mt-4">
        <div class="table-header">
            <h2 class="table-title">Appointments History</h2>
            <a href="{{ route('admin.appointments.create', ['client_id' => $client->id]) }}"
                class="btn btn-primary">Schedule New Appointment</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Notarial Fee</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($client->appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                        <td>{{ $appointment->appointment_time->format('g:i A') }}</td>
                        <td>{{ $appointment->service->name }}</td>
                        <td>
                            <span class="status {{ strtolower($appointment->status) }}">
                                {{ $appointment->status }}
                            </span>
                        </td>
                        <td>₱{{ number_format($appointment->notarial_fee, 2) }}</td>
                        <td>
                            <a href="{{ route('admin.appointments.show', $appointment) }}"
                                class="btn btn-primary btn-sm">View</a>
                            <a href="{{ route('admin.appointments.edit', $appointment) }}" class="btn btn-sm"
                                style="background-color: #f8f9fa;">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No appointments found for this client.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($client->notarialJournals->count() > 0)
        <div class="table-container mt-4">
            <div class="table-header">
                <h2 class="table-title">Notarial Journal Entries</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Document Type</th>
                        <th>ID Presented</th>
                        <th>Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($client->notarialJournals as $entry)
                        <tr>
                            <td>{{ $entry->created_at->format('M d, Y') }}</td>
                            <td>{{ $entry->document_type }}</td>
                            <td>{{ $entry->id_type }} - {{ $entry->id_number }}</td>
                            <td>₱{{ number_format($entry->notarial_fee, 2) }}</td>
                            <td>
                                <a href="{{ route('admin.journal.show', $entry) }}" class="btn btn-primary btn-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection