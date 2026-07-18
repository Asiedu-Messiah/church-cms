@extends('layouts.app')

@section('title', 'Pledges')
@section('subtitle', 'Track building funds, special projects, and campaign commitments')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2" method="GET">
        <select name="status" class="form-select" style="width:180px">
            <option value="">All Status</option>
            <option value="active" @selected(request('status')==='active')>Active</option>
            <option value="fulfilled" @selected(request('status')==='fulfilled')>Fulfilled</option>
            <option value="cancelled" @selected(request('status')==='cancelled')>Cancelled</option>
        </select>
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i></button>
    </form>
    <a href="{{ route('pledges.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Pledge</a>
</div>

<div class="row g-3">
    @forelse($pledges as $pledge)
    <div class="col-md-6 col-lg-4">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <span class="fw-semibold">{{ $pledge->purpose }}</span>
                <span class="badge {{ $pledge->status === 'fulfilled' ? 'badge-soft-green' : ($pledge->status === 'cancelled' ? 'badge-soft-red' : 'badge-soft-purple') }} text-capitalize">{{ $pledge->status }}</span>
            </div>
            <div class="text-muted small mb-2">{{ $pledge->member->name }}</div>
            <div class="progress mb-2"><div class="progress-bar" style="width: {{ $pledge->progress_percent }}%"></div></div>
            <div class="d-flex justify-content-between small">
                <span>GH₵ {{ number_format($pledge->amount_paid, 2) }} paid</span>
                <span class="text-muted">of GH₵ {{ number_format($pledge->target_amount, 2) }}</span>
            </div>
            @if($pledge->due_date)<div class="small text-muted mt-1">Due {{ $pledge->due_date->format('d M Y') }}</div>@endif
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('pledges.edit', $pledge) }}" class="btn btn-sm btn-outline-secondary flex-fill">Update</a>
                <form action="{{ route('pledges.destroy', $pledge) }}" method="POST" onsubmit="return confirm('Delete this pledge?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">No pledges found.</div>
    @endforelse
</div>

<div class="mt-3">{{ $pledges->links() }}</div>

@endsection
