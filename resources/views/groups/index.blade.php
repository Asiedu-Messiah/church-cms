@extends('layouts.app')
@section('title', 'Groups & Ministries')
@section('subtitle', 'Choirs, small groups, and ministry teams')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('groups.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Group</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Name</th><th>Type</th><th>Branch</th><th>Leader</th><th>Members</th><th></th></tr></thead>
            <tbody>
                @foreach($groups as $group)
                <tr>
                    <td class="fw-semibold">{{ $group->name }}</td>
                    <td><span class="badge badge-soft-purple text-capitalize">{{ str_replace('_',' ',$group->type) }}</span></td>
                    <td>{{ $group->branch->name }}</td>
                    <td>{{ $group->leader?->name ?? '—' }}</td>
                    <td>{{ $group->members_count }}</td>
                    <td class="text-end">
                        <a href="{{ route('groups.edit', $group) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('groups.destroy', $group) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this group?')">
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
<div class="mt-3">{{ $groups->links() }}</div>
@endsection
