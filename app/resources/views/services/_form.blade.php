@csrf
<div class="mb-3">
    <label class="form-label">Service name *</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $service->name ?? '') }}" required>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Price (₱) *</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $service->price ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Duration (minutes) *</label>
        <input type="number" min="5" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $service->duration_minutes ?? 30) }}" required>
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $service->description ?? '') }}</textarea>
</div>
<button class="btn btn-primary">Save</button>
<a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Cancel</a>
