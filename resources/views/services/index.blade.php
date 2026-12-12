@extends('layouts.salon')
@section('title', 'Services')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Services</h3>
    <a href="{{ route('services.create') }}" class="btn btn-primary">+ Add service</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search service">
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary">Search</button>
        <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead><tr><th>Name</th><th>Price</th><th>Duration</th><th>Description</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>₱{{ number_format($service->price, 2) }}</td>
                    <td>{{ $service->duration_minutes }} min</td>
                    <td>{{ $service->description }}</td>
                    <td class="text-end">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form method="POST" action="{{ route('services.destroy', $service) }}" class="d-inline"
                              onsubmit="return confirm('Delete this service and its appointments?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No services found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $services->links() }}</div>
@endsection
