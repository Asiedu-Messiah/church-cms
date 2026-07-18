@extends('layouts.app')
@section('title', 'New Pledge')
@section('content')
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('pledges.store') }}">
        @csrf
        @include('pledges._form')
    </form>
</div>
@endsection
