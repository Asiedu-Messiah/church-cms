@extends('layouts.app')

@section('title', 'Church Settings')
@section('subtitle', 'Branding shown on the public site and printed receipts')

@section('content')

<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('settings.update') }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Church Name</label>
            <input type="text" name="church_name" class="form-control" value="{{ old('church_name', $settings['church_name']) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Service Times</label>
            <input type="text" name="service_times" class="form-control" value="{{ old('service_times', $settings['service_times']) }}" placeholder="Sundays 9:00 AM">
        </div>
        <div class="mb-3">
            <label class="form-label">Contact Email</label>
            <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email']) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Giving MoMo Number</label>
            <input type="text" name="momo_number" class="form-control" value="{{ old('momo_number', $settings['momo_number']) }}" placeholder="+233...">
        </div>

        <button type="submit" class="btn btn-primary">Save Settings</button>
    </form>
</div>

@endsection
