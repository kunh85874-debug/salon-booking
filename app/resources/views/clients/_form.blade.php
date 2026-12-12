@csrf
<div class="mb-3">
    <label class="form-label">Name *</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $client->name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Phone *</label>
    <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="{{ old('email', $client->email ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" value="{{ old('address', $client->address ?? '') }}">
</div>
<button class="btn btn-primary">Save</button>
<a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
