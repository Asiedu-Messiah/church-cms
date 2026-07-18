<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Check In — {{ $event->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:var(--gc-purple-950);min-height:100vh;display:flex;align-items:center;">
<div class="container" style="max-width:420px">
    <div class="card p-4 text-center">
        <i class="bi bi-church fs-1 mb-2" style="color:var(--gc-purple-700)"></i>
        <h4 class="mb-1">{{ $event->title }}</h4>
        <p class="text-muted small mb-4">{{ $event->event_date->format('l, d F Y') }}</p>

        @if ($errors->any())
            <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('events.kiosk.lookup', $event) }}">
            @csrf
            <label class="form-label small text-muted">Enter your phone number to check in</label>
            <input type="tel" name="phone" class="form-control form-control-lg text-center mb-3" placeholder="024xxxxxxx" required autofocus>
            <button type="submit" class="btn btn-primary btn-lg w-100">Find Me</button>
        </form>
    </div>
</div>
</body>
</html>
