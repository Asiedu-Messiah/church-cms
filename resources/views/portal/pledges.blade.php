@extends('layouts.app')
@section('title', 'My Pledges')
@section('content')
<div class="row g-3">
    @forelse($pledges as $pledge)
    <div class="col-md-6">
        <div class="card p-3">
            <div class="d-flex justify-content-between">
                <span class="fw-semibold">{{ $pledge->purpose }}</span>
                <span class="badge {{ $pledge->status === 'fulfilled' ? 'badge-soft-green' : 'badge-soft-purple' }} text-capitalize">{{ $pledge->status }}</span>
            </div>
            <div class="progress my-2"><div class="progress-bar" style="width: {{ $pledge->progress_percent }}%"></div></div>
            <div class="small text-muted">GH₵ {{ number_format($pledge->amount_paid, 2) }} of GH₵ {{ number_format($pledge->target_amount, 2) }}</div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">You have no pledges on record.</div>
    @endforelse
</div>
@endsection
