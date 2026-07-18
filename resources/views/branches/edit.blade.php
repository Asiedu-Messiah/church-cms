@extends('layouts.app')
@section('title', 'Edit Branch')
@section('content')
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('branches.update', $branch) }}">@csrf @method('PUT') @include('branches._form')</form>
</div>
@endsection
