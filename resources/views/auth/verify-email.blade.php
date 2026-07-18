@extends('layouts.guest')

@section('title', 'Verify Email')

@section('content')
<h1>Verify your email</h1>
<p class="auth-subtitle">Thanks for signing up! Please verify your email address by clicking the link we just emailed you.</p>

@if (session('status') == 'verification-link-sent')
    <div class="alert alert-success py-2">A new verification link has been sent to your email address.</div>
@endif

<div class="d-flex align-items-center justify-content-between">
    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary">Resend Verification Email</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link text-decoration-none">Log Out</button>
    </form>
</div>
@endsection
