@extends('layouts.salon')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="3"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/><path d="M8 13.5h2M13 13.5h2M8 17h2M13 17h2"/></svg>
                </span>
                <span class="stat-label">Appointments today</span>
            </div>
            <div class="stat-value">{{ $todayCount }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/></svg>
                </span>
                <span class="stat-label">Pending (all dates)</span>
            </div>
            <div class="stat-value">{{ $pendingCount }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3"/><circle cx="5.5" cy="9.5" r="2.2"/><circle cx="18.5" cy="9.5" r="2.2"/><path d="M6.5 19c0-3 2.5-5 5.5-5s5.5 2 5.5 5z"/><path d="M1.5 18c0-2.2 1.6-3.8 4-3.8M22.5 18c0-2.2-1.6-3.8-4-3.8"/></svg>
                </span>
                <span class="stat-label">Clients</span>
            </div>
            <div class="stat-value">{{ $clientCount }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="18" r="3"/><circle cx="18" cy="18" r="3"/><path d="M8.2 15.8L19 3.5M15.8 15.8L5 3.5"/></svg>
                </span>
                <span class="stat-label">Services</span>
            </div>
            <div class="stat-value">{{ $serviceCount }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="schedule-title">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16" rx="3"/><path d="M3 9.5h18M8 2.5v4M16 2.5v4"/><path d="M8 13.5h2M13 13.5h2M8 17h2M13 17h2"/></svg>
            Today's schedule ({{ today()->format('M d, Y') }})
        </span>
        <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Book appointment</a>
    </div>

    @if ($todays->isEmpty())
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Time</th><th>Client</th><th>Service</th><th>Status</th></tr></thead>
            </table>
        </div>
        <div class="empty-state">
            <svg width="190" height="130" viewBox="0 0 190 130" fill="none">
                <path d="M30 78c-6-30 22-58 56-58 22 0 30 10 52 8 26-3 40 22 30 48-8 22-30 30-60 30-40 0-72 6-78-28z" fill="#FDE3E9"/>
                <rect x="55" y="35" width="76" height="68" rx="9" fill="#fff" stroke="#E2889C" stroke-width="3"/>
                <path d="M55 52h76" stroke="#E2889C" stroke-width="3"/>
                <rect x="55" y="35" width="76" height="17" rx="9" fill="#E2889C"/>
                <path d="M72 30v10M93 30v10M114 30v10" stroke="#C0446A" stroke-width="4" stroke-linecap="round"/>
                <g fill="#F9C3CF">
                    <rect x="64" y="60" width="11" height="9" rx="2"/><rect x="82" y="60" width="11" height="9" rx="2"/><rect x="100" y="60" width="11" height="9" rx="2"/>
                    <rect x="64" y="75" width="11" height="9" rx="2"/><rect x="82" y="75" width="11" height="9" rx="2"/><rect x="100" y="75" width="11" height="9" rx="2"/>
                    <rect x="64" y="90" width="11" height="8" rx="2"/><rect x="82" y="90" width="11" height="8" rx="2"/>
                </g>
                <circle cx="128" cy="96" r="20" fill="#fff" stroke="#D6567A" stroke-width="3.5"/>
                <path d="M128 84v13l8 5" stroke="#D6567A" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M158 22l2.5 6 6 2.5-6 2.5-2.5 6-2.5-6-6-2.5 6-2.5z" fill="#F4A6B7"/>
                <path d="M30 40l1.8 4.4 4.4 1.8-4.4 1.8L30 52.4l-1.8-4.4-4.4-1.8 4.4-1.8z" fill="#F9C3CF"/>
            </svg>
            <div class="empty-text">No appointments today.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>Time</th><th>Client</th><th>Service</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($todays as $a)
                    <tr>
                        <td>{{ $a->time_short }}</td>
                        <td>{{ $a->client->name }}</td>
                        <td>{{ $a->service->name }}</td>
                        <td>@include('appointments._badge', ['status' => $a->status])</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection