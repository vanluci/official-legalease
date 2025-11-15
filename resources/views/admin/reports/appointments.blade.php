@extends('layouts.admin.app')

@section('title', 'Appointments Report')

@section('content')
    <div class="form-container">
        <form action="{{ route('admin.reports.appointments') }}" method="GET" class="mb-4">
            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" class="form-control"
                        value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" class="form-control"
                        value="{{ request('end_date', now()->endOfMonth()->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.reports.export', ['type' => 'appointments']) }}" class="btn"
                        style="background-color: #f8f9fa;">Export</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Appointments Report</h2>
            <p>Period: {{ \Carbon\Carbon::parse(request('start_date', now()->startOfMonth()))->format('M d, Y') }} -
                {{ \Carbon\Carbon::parse(request('end_date', now()->endOfMonth()))->format('M d, Y') }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Client</th>
                    <th>Service</th>
                    <th>Status</th>
                    <th>Fee</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                        <td>{{ $appointment->appointment_time->format('g:i A') }}</td>
                        <td>{{ $appointment->client->name }}</td>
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
                        <td colspan="6" class="text-center">No appointments found for this period.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-right"><strong>Total Revenue:</strong></td>
                    <td><strong>₱{{ number_format($appointments->sum('notarial_fee'), 2) }}</strong></td>
                </tr>
            </tfoot>
        </table>

        {{ $appointments->links() }}
    </div>
@endsection