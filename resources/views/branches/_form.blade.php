@php $b = $branch ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Branch Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $b?->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $b?->location) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Pastor Name</label>
        <input type="text" name="pastor_name" class="form-control" value="{{ old('pastor_name', $b?->pastor_name) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact Phone</label>
        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $b?->contact_phone) }}" placeholder="+233...">
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $b ? 'Update Branch' : 'Save Branch' }}</button>
    <a href="{{ route('branches.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
