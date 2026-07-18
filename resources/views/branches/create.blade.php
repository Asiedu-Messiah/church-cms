@extends('layouts.app')
@section('title', 'Add Branch')
@section('content')
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('branches.store') }}">@csrf @include('branches._form')</form>
</div>
@endsection
