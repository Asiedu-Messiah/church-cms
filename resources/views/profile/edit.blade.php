@extends('layouts.app')

@section('title', 'Account Settings')
@section('subtitle', 'Manage your profile and security')

@section('content')

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4 mb-3">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-4 mb-3">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card p-4">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>

@endsection
