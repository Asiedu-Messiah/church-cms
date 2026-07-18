@extends('layouts.app')
@section('title', 'Edit Event')
@section('content')
<div class="card p-4" style="max-width:720px">
    <form method="POST" action="{{ route('events.update', $event) }}">
        @csrf @method('PUT')
        @include('events._form')
    </form>
</div>
@endsection
