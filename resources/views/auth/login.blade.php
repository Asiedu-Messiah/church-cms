@extends('layouts.guest')

@section('title', 'Sign In')

@section('content')
<h1>Welcome back</h1>
<p class="auth-subtitle">Sign in to your Grace Chapel account</p>

@if (session('status'))
    <div class="alert alert-success py-2">{{ session('status') }}</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
            <label class="form-check-label small" for="remember_me">Remember me</label>
        </div>
        @if (Route::has('password.request'))
            <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
        @endif
    </div>

    <button type="submit" class="btn btn-primary w-100">Log In</button>

    @if (Route::has('register'))
        <p class="text-center small text-muted mt-3 mb-0">
            Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none">Register</a>
        </p>
    @endif
</form>
@endsection
