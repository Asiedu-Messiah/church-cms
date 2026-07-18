@php $a = $announcement ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Title</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $a?->title) }}" required>
</div>
<div class="mb-3">
    <label class="form-label">Message</label>
    <textarea name="body" class="form-control" rows="4" required>{{ old('body', $a?->body) }}</textarea>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Branch</label>
        <select name="branch_id" class="form-select">
            <option value="">All Branches</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" @selected(old('branch_id', $a?->branch_id) == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Publish At</label>
        <input type="datetime-local" name="published_at" class="form-control" value="{{ old('published_at', $a?->published_at?->format('Y-m-d\TH:i')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Expires At</label>
        <input type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at', $a?->expires_at?->format('Y-m-d\TH:i')) }}">
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $a ? 'Update' : 'Publish' }}</button>
    <a href="{{ route('announcements.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
