@php $p = $pledge ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Member</label>
    <select name="member_id" class="form-select" required>
        <option value="">Select member</option>
        @foreach($members as $member)
            <option value="{{ $member->id }}" @selected(old('member_id', $p?->member_id) == $member->id)>{{ $member->name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Purpose</label>
    <input type="text" name="purpose" class="form-control" value="{{ old('purpose', $p?->purpose) }}" required>
</div>
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Target Amount (GH₵)</label>
        <input type="number" step="0.01" name="target_amount" class="form-control" value="{{ old('target_amount', $p?->target_amount) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Amount Paid So Far (GH₵)</label>
        <input type="number" step="0.01" name="amount_paid" class="form-control" value="{{ old('amount_paid', $p?->amount_paid ?? 0) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Due Date</label>
        <input type="date" name="due_date" class="form-control" value="{{ old('due_date', $p?->due_date?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="active" @selected(old('status', $p?->status ?? 'active')==='active')>Active</option>
            <option value="fulfilled" @selected(old('status', $p?->status)==='fulfilled')>Fulfilled</option>
            <option value="cancelled" @selected(old('status', $p?->status)==='cancelled')>Cancelled</option>
        </select>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">{{ $p ? 'Update Pledge' : 'Save Pledge' }}</button>
    <a href="{{ route('pledges.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
