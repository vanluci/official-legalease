@extends('layouts.admin.app')
@include('layouts.admin.styles')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Notarial Journal</h1>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-book me-1"></i>
                    Journal Entries
                </div>
                <a href="{{ route('admin.journal.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> New Entry
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client Name</th>
                                <th>Document Type</th>
                                <th>ID Type</th>
                                <th>ID Number</th>
                                <th>Notarial Fee</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($entries as $entry)
                                <tr>
                                    <td>{{ $entry->created_at->format('M d, Y') }}</td>
                                    <td>{{ $entry->client->full_name }}</td>
                                    <td>{{ $entry->document_type }}</td>
                                    <td>{{ $entry->id_type }}</td>
                                    <td>{{ $entry->id_number }}</td>
                                    <td>${{ number_format($entry->notarial_fee, 2) }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.journal.show', $entry) }}" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.journal.edit', $entry) }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.journal.destroy', $entry) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this entry?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No journal entries found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection