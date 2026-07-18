@extends('layouts.app')

@section('title', 'Edit Member')
@section('subtitle', $member->name)

@section('content')
<div class="card p-4">
    <form method="POST" action="{{ route('members.update', $member) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('members._form')
    </form>
</div>
@endsection
