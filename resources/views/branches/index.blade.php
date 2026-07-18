@extends('layouts.app')
@section('title', 'Branches')
@section('subtitle', 'All church branches and congregations')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('branches.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Branch</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Name</th><th>Location</th><th>Pastor</th><th>Contact</th><th>Members</th><th></th></tr></thead>
            <tbody>
                @foreach($branches as $branch)
                <tr>
                    <td class="fw-semibold">{{ $branch->name }}</td>
                    <td>{{ $branch->location }}</td>
                    <td>{{ $branch->pastor_name ?? '—' }}</td>
                    <td>{{ $branch->contact_phone ?? '—' }}</td>
                    <td>{{ $branch->members_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('branches.edit', $branch) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('branches.destroy', $branch) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this branch?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $branches->links() }}</div>
@endsection
