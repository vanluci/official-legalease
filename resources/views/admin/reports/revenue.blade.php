@extends('layouts.admin.app')

@section('title', 'Revenue Report')

@section('content')
    <div class="form-container">
        <form action="{{ route('admin.reports.revenue') }}" method="GET" class="mb-4">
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
                    <a href="{{ route('admin.reports.export', ['type' => 'revenue']) }}" class="btn"
                        style="background-color: #f8f9fa;">Export</a>
                </div>
            </div>
        </form>
    </div>

    <div class="dashboard-cards">
        <div class="card">
            <div class="card-header">
                <div class="card-title">Total Revenue</div>
                <div class="card-icon" style="background-color: var(--success-color)">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>₱{{ number_format($revenue->sum('total_revenue'), 2) }}</h3>
                <p>For selected period</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Total Transactions</div>
                <div class="card-icon" style="background-color: var(--primary-color)">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>
            <div class="card-content">
                <h3>{{ $revenue->sum('total_transactions') }}</h3>
                <p>Number of services rendered</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Average Transaction</div>
                <div class="card-icon" style="background-color: var(--accent-color)">
                    <i class="fas fa-calculator"></i>
                </div>
            </div>
            <div class="card-content">
                @php
                    $totalTransactions = $revenue->sum('total_transactions');
                    $averageRevenue = $totalTransactions > 0
                        ? $revenue->sum('total_revenue') / $totalTransactions
                        : 0;
                @endphp
                <h3>₱{{ number_format($averageRevenue, 2) }}</h3>
                <p>Average fee per transaction</p>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="table-header">
            <h2 class="table-title">Daily Revenue Breakdown</h2>
            <p>Period: {{ \Carbon\Carbon::parse(request('start_date', now()->startOfMonth()))->format('M d, Y') }} -
                {{ \Carbon\Carbon::parse(request('end_date', now()->endOfMonth()))->format('M d, Y') }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Transactions</th>
                    <th>Revenue</th>
                    <th>Average</th>
                </tr>
            </thead>
            <tbody>
                @forelse($revenue as $day)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($day->date)->format('M d, Y') }}</td>
                        <td>{{ $day->total_transactions }}</td>
                        <td>₱{{ number_format($day->total_revenue, 2) }}</td>
                        <td>₱{{ number_format($day->total_revenue / $day->total_transactions, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No revenue data found for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection