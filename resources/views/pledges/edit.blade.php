@extends('layouts.app')
@section('title', 'Update Pledge')
@section('content')
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('pledges.update', $pledge) }}">
        @csrf @method('PUT')
        @include('pledges._form')
    </form>
</div>
@endsection
