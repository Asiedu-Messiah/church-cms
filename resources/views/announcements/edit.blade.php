@extends('layouts.app')
@section('title', 'Edit Announcement')
@section('content')
<div class="card p-4" style="max-width:680px">
    <form method="POST" action="{{ route('announcements.update', $announcement) }}">
        @csrf @method('PUT')
        @include('announcements._form')
    </form>
</div>
@endsection
