@extends('layouts.app')
@section('title', 'New Announcement')
@section('content')
<div class="card p-4" style="max-width:680px">
    <form method="POST" action="{{ route('announcements.store') }}">
        @csrf
        @include('announcements._form')
    </form>
</div>
@endsection
