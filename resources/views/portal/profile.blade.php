@extends('layouts.app')
@section('title', 'My Profile')
@section('content')
<div class="card p-4" style="max-width:560px">
    <div class="mx-auto mb-3" style="width:80px;height:80px;border-radius:50%;background:var(--gc-purple-700);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:700;">
        {{ strtoupper(substr($member->name, 0, 1)) }}
    </div>
    <h5 class="text-center mb-3">{{ $member->name }}</h5>
    <table class="table table-borderless">
        <tr><td class="text-muted">Phone</td><td class="text-end">{{ $member->phone }}</td></tr>
        <tr><td class="text-muted">Email</td><td class="text-end">{{ $member->email ?? '—' }}</td></tr>
        <tr><td class="text-muted">Branch</td><td class="text-end">{{ $member->branch?->name }}</td></tr>
        <tr><td class="text-muted">Group</td><td class="text-end">{{ $member->group?->name ?? '—' }}</td></tr>
        <tr><td class="text-muted">Member Since</td><td class="text-end">{{ $member->membership_date?->format('d M Y') ?? '—' }}</td></tr>
        <tr><td class="text-muted">Status</td><td class="text-end text-capitalize">{{ $member->status }}</td></tr>
    </table>
    <p class="text-muted small text-center mb-0">To update your details, please contact your branch administrator.</p>
</div>
@endsection
