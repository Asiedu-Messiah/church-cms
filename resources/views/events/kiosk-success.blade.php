<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checked In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="background:var(--gc-purple-950);min-height:100vh;display:flex;align-items:center;">
<div class="container" style="max-width:420px">
    <div class="card p-4 text-center">
        <i class="bi bi-check-circle-fill fs-1 mb-2" style="color:var(--gc-success)"></i>
        <h5>You're Checked In!</h5>
        <p class="text-muted">Welcome, {{ $member->name }}. Glad you're here for {{ $event->title }}.</p>
        <a href="{{ route('events.kiosk', $event) }}" class="btn btn-outline-secondary btn-sm mt-2">Check In Someone Else</a>
    </div>
</div>
</body>
</html>
