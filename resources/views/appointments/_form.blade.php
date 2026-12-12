@csrf
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Client *</label>
        <select name="client_id" class="form-select" required>
            <option value="">Select client</option>
            @foreach ($clients as $c)
                <option value="{{ $c->id }}" @selected(old('client_id', $appointment->client_id ?? '') == $c->id)>
                    {{ $c->name }} ({{ $c->phone }})
                </option>
            @endforeach
        </select>
        <div class="form-text"><a href="{{ route('clients.create') }}">New client? Add one first.</a></div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Service *</label>
        <select name="service_id" class="form-select" required>
            <option value="">Select service</option>
            @foreach ($services as $s)
                <option value="{{ $s->id }}" @selected(old('service_id', $appointment->service_id ?? '') == $s->id)>
                    {{ $s->name }} - ₱{{ number_format($s->price, 2) }} ({{ $s->duration_minutes }} min)
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Date *</label>
        <input type="date" name="appointment_date" class="form-control" required
               @if (!isset($appointment)) min="{{ today()->toDateString() }}" @endif
               value="{{ old('appointment_date', isset($appointment) ? $appointment->appointment_date->toDateString() : '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Time *</label>
        <input type="time" name="appointment_time" class="form-control" required
               value="{{ old('appointment_time', $appointment->time_short ?? '') }}">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Status *</label>
        <select name="status" class="form-select" required>
            @foreach (\App\Models\Appointment::STATUSES as $st)
                <option value="{{ $st }}" @selected(old('status', $appointment->status ?? 'pending') === $st)>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Notes</label>
    <textarea name="notes" rows="3" class="form-control">{{ old('notes', $appointment->notes ?? '') }}</textarea>
</div>

<button class="btn btn-primary">Save</button>
<a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">Cancel</a>
