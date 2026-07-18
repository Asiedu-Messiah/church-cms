<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Confirm Check In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:var(--gc-purple-950);min-height:100vh;display:flex;align-items:center;">
<div class="container" style="max-width:420px">
    <div class="card p-4 text-center">
        <div class="mx-auto mb-3" style="width:64px;height:64px;border-radius:50%;background:var(--gc-purple-700);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;">
            {{ strtoupper(substr($member->name, 0, 1)) }}
        </div>
        <h5>{{ $member->name }}</h5>
        <p class="text-muted small">{{ $event->title }} &middot; {{ $event->event_date->format('d M Y') }}</p>

        @if($alreadyCheckedIn)
            <div class="alert alert-info small">You're already checked in for this event. Welcome back!</div>
            <a href="{{ route('events.kiosk', $event) }}" class="btn btn-outline-secondary w-100">Not You? Check In Someone Else</a>
        @else
            <form method="POST" action="{{ route('events.kiosk.confirm', $event) }}">
                @csrf
                <input type="hidden" name="member_id" value="{{ $member->id }}">
                <button type="submit" class="btn btn-primary btn-lg w-100 mb-2">Yes, Check Me In</button>
            </form>
            <a href="{{ route('events.kiosk', $event) }}" class="btn btn-outline-secondary w-100">Not Me</a>
        @endif
    </div>
</div>
</body>
</html>
