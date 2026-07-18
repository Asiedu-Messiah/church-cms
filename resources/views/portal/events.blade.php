@extends('layouts.app')
@section('title', 'Upcoming Events')
@section('content')
<div class="row g-3">
    @forelse($events as $event)
    <div class="col-md-6">
        <div class="card p-3">
            <span class="badge badge-soft-gold text-capitalize mb-2 align-self-start">{{ $event->event_type }}</span>
            <div class="fw-semibold">{{ $event->title }}</div>
            <div class="small text-muted">{{ $event->event_date->format('D, d M Y') }}</div>
            @php $myRsvp = $event->rsvps->first(); @endphp
            <div class="mt-2 d-flex gap-2">
                @foreach(['attending' => 'Attending', 'maybe' => 'Maybe', 'not_attending' => 'Not Attending'] as $val => $label)
                <form method="POST" action="{{ route('events.rsvp', $event) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $val }}">
                    <button class="btn btn-sm {{ $myRsvp?->status === $val ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $label }}</button>
                </form>
                @endforeach
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">No upcoming events for your branch.</div>
    @endforelse
</div>
@endsection
