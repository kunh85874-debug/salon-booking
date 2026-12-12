@extends('layouts.salon')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    @foreach ([
        ['Appointments today', $todayCount, 'primary'],
        ['Pending (all dates)', $pendingCount, 'warning'],
        ['Clients', $clientCount, 'success'],
        ['Services', $serviceCount, 'secondary'],
    ] as [$label, $value, $color])
        <div class="col-6 col-md-3">
            <div class="card border-{{ $color }} h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Today's schedule ({{ today()->format('M d, Y') }})</strong>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary btn-sm">+ Book appointment</a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead><tr><th>Time</th><th>Client</th><th>Service</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($todays as $a)
                <tr>
                    <td>{{ $a->time_short }}</td>
                    <td>{{ $a->client->name }}</td>
                    <td>{{ $a->service->name }}</td>
                    <td>@include('appointments._badge', ['status' => $a->status])</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No appointments today.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
