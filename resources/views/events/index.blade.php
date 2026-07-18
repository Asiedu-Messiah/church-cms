@extends('layouts.app')
@section('title', 'Events')
@section('subtitle', 'Services, conferences, weddings, and outreach programs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="btn-group">
        <a href="{{ route('events.index', ['scope' => 'upcoming']) }}" class="btn btn-outline-secondary {{ request('scope','upcoming')==='upcoming' ? 'active' : '' }}">Upcoming</a>
        <a href="{{ route('events.index', ['scope' => 'past']) }}" class="btn btn-outline-secondary {{ request('scope')==='past' ? 'active' : '' }}">Past</a>
    </div>
    @can('manage events')
    <a href="{{ route('events.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Event</a>
    @endcan
</div>

<div class="row g-3">
    @forelse($events as $event)
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('events.show', $event) }}" class="text-decoration-none text-reset">
            <div class="card p-3 h-100">
                <span class="badge badge-soft-gold text-capitalize mb-2 align-self-start">{{ $event->event_type }}</span>
                <div class="fw-semibold">{{ $event->title }}</div>
                <div class="small text-muted mt-1"><i class="bi bi-calendar3 me-1"></i>{{ $event->event_date->format('D, d M Y') }}</div>
                @if($event->start_time)
                <div class="small text-muted"><i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}</div>
                @endif
                <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $event->location ?? $event->branch?->location }}</div>
            </div>
        </a>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">No events found.</div>
    @endforelse
</div>

<div class="mt-3">{{ $events->links() }}</div>

@endsection
