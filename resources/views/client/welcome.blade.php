@extends('layouts.client.app')

@section('title', 'Welcome to Legal Ease')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h1>Welcome, {{ Auth::user()->name }}!</h1>
                    </div>
                    <div class="card-body">
                        <p>Welcome to Legal Ease, your trusted partner for notary services.</p>
                        <p>You can now book and manage your appointments with ease.</p>
                        <a href="{{ route('client.appointments.create') }}" class="btn btn-primary">Book an Appointment</a>
                        <a href="{{ route('client.appointments.index') }}" class="btn btn-secondary">View My Appointments</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
