@extends('layouts.app')
@section('title', 'Check-In QR Code')
@section('subtitle', $event->title)

@section('content')

<div class="card p-5 text-center mx-auto no-print" style="max-width:480px">
    <h5 class="mb-3">Scan to Check In</h5>
    <div class="d-flex justify-content-center mb-3">
        {!! $qrSvg !!}
    </div>
    <p class="text-muted small mb-3">
        Display this on a screen at the entrance, or print it. Members scan it with their
        phone camera, search their phone number, and check themselves in — no staff needed.
    </p>
    <div class="d-flex gap-2 justify-content-center">
        <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
        <a href="{{ route('events.show', $event) }}" class="btn btn-outline-secondary btn-sm">Back to Event</a>
    </div>
    <div class="small text-muted mt-3">This link expires in 24 hours for security. Regenerate as needed on event day.</div>
</div>

@endsection
