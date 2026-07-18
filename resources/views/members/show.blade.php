@extends('layouts.app')

@section('title', $member->name)
@section('subtitle', $member->branch?->name . ' · ' . ucfirst($member->status))

@section('content')

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            <div class="mx-auto mb-3" style="width:88px;height:88px;border-radius:50%;background:var(--gc-purple-700);color:#fff;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;">
                {{ strtoupper(substr($member->name, 0, 1)) }}
            </div>
            <h5 class="mb-0">{{ $member->name }}</h5>
            <div class="text-muted small mb-3">{{ $member->phone }}</div>
            <div class="d-flex justify-content-center gap-2 mb-3">
                <span class="badge {{ $member->status === 'active' ? 'badge-soft-green' : 'badge-soft-gray' }} text-capitalize">{{ $member->status }}</span>
                @if($member->group)<span class="badge badge-soft-purple">{{ $member->group->name }}</span>@endif
            </div>
            <div class="text-start small">
                <p class="mb-1"><i class="bi bi-envelope me-2 text-muted"></i>{{ $member->email ?? '—' }}</p>
                <p class="mb-1"><i class="bi bi-geo-alt me-2 text-muted"></i>{{ $member->address ?? '—' }}</p>
                <p class="mb-1"><i class="bi bi-cake2 me-2 text-muted"></i>{{ $member->date_of_birth?->format('d M Y') ?? '—' }} @if($member->age) ({{ $member->age }} yrs) @endif</p>
                <p class="mb-1"><i class="bi bi-heart me-2 text-muted"></i>{{ $member->marital_status ? ucfirst($member->marital_status) : '—' }}</p>
                <p class="mb-1"><i class="bi bi-calendar-check me-2 text-muted"></i>Member since {{ $member->membership_date?->format('d M Y') ?? '—' }}</p>
                <p class="mb-0"><i class="bi bi-house-heart me-2 text-muted"></i>{{ $member->family?->family_name ?? 'No household on file' }}</p>
            </div>
            <div class="mt-3 d-flex gap-2 justify-content-center">
                <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <a href="{{ route('contributions.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-primary">Record Giving</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Total Giving</strong>
                <span class="fw-bold">{{ $member->total_giving }}</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Method</th></tr></thead>
                    <tbody>
                        @forelse($member->contributions as $c)
                        <tr>
                            <td>{{ $c->contribution_date->format('d M Y') }}</td>
                            <td class="text-capitalize">{{ str_replace('_', ' ', $c->type) }}</td>
                            <td>{{ $c->formatted_amount }}</td>
                            <td>{{ $c->payment_method_label }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No giving recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white"><strong>Pledges</strong></div>
            <div class="list-group list-group-flush">
                @forelse($member->pledges as $pledge)
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <span class="fw-semibold">{{ $pledge->purpose }}</span>
                        <span class="badge {{ $pledge->status === 'fulfilled' ? 'badge-soft-green' : 'badge-soft-purple' }} text-capitalize">{{ $pledge->status }}</span>
                    </div>
                    <div class="progress my-2"><div class="progress-bar" style="width: {{ $pledge->progress_percent }}%"></div></div>
                    <div class="small text-muted">GH₵ {{ number_format($pledge->amount_paid, 2) }} of GH₵ {{ number_format($pledge->target_amount, 2) }} paid</div>
                </div>
                @empty
                <div class="list-group-item text-center text-muted py-4">No pledges on file.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
