@extends('layouts.admin.app')

@section('title', 'Manage Clients')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Client Management</h2>
            <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">Add New Client</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Appointments</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                    <tr>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone ?? 'N/A' }}</td>
                        <td>{{ $client->appointments_count ?? 0 }}</td>
                        <td>
                            <span class="status {{ $client->is_active ? 'confirmed' : 'cancelled' }}">
                                {{ $client->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-primary btn-sm">View</a>
                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm"
                                style="background-color: #f8f9fa;">Edit</a>
                            <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this client?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No clients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $clients->links() }}
    </div>
@endsection