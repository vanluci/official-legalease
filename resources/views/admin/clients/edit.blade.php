@extends('layouts.admin.app')

@section('title', 'Edit Client')

@section('content')
    <div class="form-container">
        <div class="table-header">
            <h2 class="table-title">Edit Client: {{ $client->name }}</h2>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.clients.update', $client) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" required
                        value="{{ old('name', $client->name) }}">
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required
                        value="{{ old('email', $client->email) }}">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">New Password (leave blank to keep current)</label>
                    <input type="password" id="password" name="password" class="form-control">
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control"
                        value="{{ old('phone', $client->phone) }}">
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control"
                        rows="2">{{ old('address', $client->address) }}</textarea>
                </div>
            </div>

            <div class="form-buttons">
                <button type="submit" class="btn btn-primary">Update Client</button>
                <a href="{{ route('admin.clients.index') }}" class="btn" style="background-color: #f8f9fa;">Cancel</a>
            </div>
        </form>
    </div>

    @if($client->appointments->count() > 0)
        <div class="table-container mt-4">
            <div class="table-header">
                <h3 class="table-title">Client's Appointments</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($client->appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ $appointment->appointment_time->format('g:i A') }}</td>
                            <td>{{ $appointment->service->name }}</td>
                            <td>
                                <span class="status {{ strtolower($appointment->status) }}">
                                    {{ $appointment->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.appointments.show', $appointment) }}"
                                    class="btn btn-primary btn-sm">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection