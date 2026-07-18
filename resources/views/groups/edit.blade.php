@extends('layouts.app')
@section('title', 'Edit Group')
@section('content')
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('groups.update', $group) }}">@csrf @method('PUT') @include('groups._form')</form>
</div>
@endsection
