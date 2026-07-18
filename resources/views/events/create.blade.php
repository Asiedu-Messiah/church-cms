@extends('layouts.app')
@section('title', 'New Event')
@section('content')
<div class="card p-4" style="max-width:720px">
    <form method="POST" action="{{ route('events.store') }}">
        @csrf
        @include('events._form')
    </form>
</div>
@endsection
