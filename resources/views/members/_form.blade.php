@php $m = $member ?? null; @endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $m?->name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control" placeholder="+233241234567" value="{{ old('phone', $m?->phone) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Email (optional)</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $m?->email) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Address</label>
        <input type="text" name="address" class="form-control" value="{{ old('address', $m?->address) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $m?->date_of_birth?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Gender</label>
        <select name="gender" class="form-select">
            <option value="">Select</option>
            <option value="male" @selected(old('gender', $m?->gender) === 'male')>Male</option>
            <option value="female" @selected(old('gender', $m?->gender) === 'female')>Female</option>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Marital Status</label>
        <select name="marital_status" class="form-select">
            <option value="">Select</option>
            @foreach(['single', 'married', 'divorced', 'widowed'] as $status)
                <option value="{{ $status }}" @selected(old('marital_status', $m?->marital_status) === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Membership Date</label>
        <input type="date" name="membership_date" class="form-control" value="{{ old('membership_date', $m?->membership_date?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Branch</label>
        <select name="branch_id" class="form-select" required>
            <option value="">Select Branch</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" @selected(old('branch_id', $m?->branch_id) == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Group / Ministry</label>
        <select name="group_id" class="form-select">
            <option value="">None</option>
            @foreach($groups as $group)
                <option value="{{ $group->id }}" @selected(old('group_id', $m?->group_id) == $group->id)>{{ $group->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Family / Household</label>
        <select name="family_id" class="form-select">
            <option value="">None</option>
            @foreach($families as $family)
                <option value="{{ $family->id }}" @selected(old('family_id', $m?->family_id) == $family->id)>{{ $family->family_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="active" @selected(old('status', $m?->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $m?->status) === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Photo</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
        @if($m?->photo_path)
            <div class="form-text">Current photo on file. Uploading a new one will replace it.</div>
        @endif
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>{{ $m ? 'Update Member' : 'Save Member' }}</button>
    <a href="{{ $m ? route('members.show', $m) : route('members.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
