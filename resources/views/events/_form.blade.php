@php $e = $event ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Event Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $e?->title) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Branch</label>
        <select name="branch_id" class="form-select">
            <option value="">All branches</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" @selected(old('branch_id', $e?->branch_id) == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $e?->description) }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label">Event Date</label>
        <input type="date" name="event_date" class="form-control" value="{{ old('event_date', $e?->event_date?->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Start Time</label>
        <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $e?->start_time) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">End Time</label>
        <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $e?->end_time) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $e?->location) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Event Type</label>
        <select name="event_type" class="form-select" required>
            @foreach(['service','wedding','funeral','conference','outreach','other'] as $type)
                <option value="{{ $type }}" @selected(old('event_type', $e?->event_type) === $type)>{{ ucfirst($type) }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $e ? 'Update Event' : 'Create Event' }}</button>
    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
