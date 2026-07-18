@extends('layouts.app')
@section('title', 'Add Group')
@section('content')
<div class="card p-4" style="max-width:600px">
    <form method="POST" action="{{ route('groups.store') }}">@csrf @include('groups._form')</form>
</div>
@endsection
