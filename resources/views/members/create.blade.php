@extends('layouts.app')

@section('title', 'Add Member')
@section('subtitle', 'Register a new church member')

@section('content')
<div class="card p-4">
    <form method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data">
        @csrf
        @include('members._form')
    </form>
</div>
@endsection
