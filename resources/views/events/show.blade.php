@extends('layouts.app')
@section('title', $event->title)
@section('subtitle', $event->event_date->format('l, d F Y'))

@section('content')

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4">
            <span class="badge badge-soft-gold text-capitalize mb-2 align-self-start">{{ $event->event_type }}</span>
            <p>{{ $event->description }}</p>
            <ul class="list-unstyled small text-muted mb-3">
                <li class="mb-1"><i class="bi bi-calendar3 me-2"></i>{{ $event->event_date->format('l, d F Y') }}</li>
                @if($event->start_time)<li class="mb-1"><i class="bi bi-clock me-2"></i>{{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }} @if($event->end_time) — {{ \Carbon\Carbon::parse($event->end_time)->format('g:i A') }} @endif</li>@endif
                <li class="mb-1"><i class="bi bi-geo-alt me-2"></i>{{ $event->location ?? $event->branch?->location }}</li>
                <li><i class="bi bi-people me-2"></i>{{ $event->attending_count }} attending</li>
            </ul>

            @role('member')
            <div class="border-top pt-3">
                <div class="fw-semibold mb-2">Will you attend?</div>
                <div class="d-flex gap-2">
                    @foreach(['attending' => 'Attending', 'maybe' => 'Maybe', 'not_attending' => 'Not Attending'] as $val => $label)
                    <form method="POST" action="{{ route('events.rsvp', $event) }}">
                        @csrf
                        <input type="hidden" name="status" value="{{ $val }}">
                        <button class="btn btn-sm btn-outline-primary">{{ $label }}</button>
                    </form>
                    @endforeach
                </div>
            </div>
            @endrole

            @can('manage events')
            <div class="border-top pt-3 mt-3 d-flex gap-2 flex-wrap">
                <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-outline-secondary">Edit Event</a>
                <a href="{{ route('events.qr-code', $event) }}" class="btn btn-sm btn-gold"><i class="bi bi-qr-code me-1"></i>Check-In QR Code</a>
                <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Delete Event</button>
                </form>
            </div>
            @endcan
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white"><strong>RSVP List</strong></div>
            <div class="table-responsive" style="max-height:420px;overflow-y:auto">
                <table class="table mb-0 align-middle">
                    <thead><tr><th>Member</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($event->rsvps as $rsvp)
                        <tr>
                            <td>{{ $rsvp->member->name }}</td>
                            <td>
                                <span class="badge {{ $rsvp->status === 'attending' ? 'badge-soft-green' : ($rsvp->status === 'maybe' ? 'badge-soft-gold' : 'badge-soft-gray') }} text-capitalize">{{ str_replace('_',' ',$rsvp->status) }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted py-4">No RSVPs yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
