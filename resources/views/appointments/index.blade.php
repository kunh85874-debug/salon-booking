@extends('layouts.salon')
@section('title', 'Appointments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Appointments</h3>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary">+ Book appointment</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Client name">
    </div>
    <div class="col-md-3">
        <input type="date" name="date" value="{{ request('date') }}" class="form-control">
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">All status</option>
            @foreach (\App\Models\Appointment::STATUSES as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Filter</button>
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr><th>Date</th><th>Time</th><th>Client</th><th>Service</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse ($appointments as $a)
                <tr>
                    <td>{{ $a->appointment_date->format('M d, Y') }}</td>
                    <td>{{ $a->time_short }}</td>
                    <td>{{ $a->client->name }}</td>
                    <td>{{ $a->service->name }}</td>
                    <td>@include('appointments._badge', ['status' => $a->status])</td>
                    <td class="text-end text-nowrap">
                        @if ($a->status === 'pending')
                            <form method="POST" action="{{ route('appointments.status', $a) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="done">
                                <button class="btn btn-sm btn-success">Done</button>
                            </form>
                            <form method="POST" action="{{ route('appointments.status', $a) }}" class="d-inline"
                                  onsubmit="return confirm('Cancel this appointment?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <button class="btn btn-sm btn-outline-secondary">Cancel</button>
                            </form>
                        @endif
                        <a href="{{ route('appointments.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('appointments.destroy', $a) }}" class="d-inline"
                              onsubmit="return confirm('Delete this appointment?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No appointments found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $appointments->links() }}</div>
@endsection
