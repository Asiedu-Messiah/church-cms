@php $g = $group ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Group Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $g?->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Type</label>
        <select name="type" class="form-select" required>
            @foreach(['ministry','small_group','choir','ushering','youth','other'] as $type)
                <option value="{{ $type }}" @selected(old('type', $g?->type) === $type)>{{ ucfirst(str_replace('_',' ',$type)) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Branch</label>
        <select name="branch_id" class="form-select" required>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" @selected(old('branch_id', $g?->branch_id) == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Leader</label>
        <select name="leader_id" class="form-select">
            <option value="">None</option>
            @foreach($members as $member)
                <option value="{{ $member->id }}" @selected(old('leader_id', $g?->leader_id) == $member->id)>{{ $member->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $g ? 'Update Group' : 'Save Group' }}</button>
    <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
