@extends('layouts.app')

@section('title', 'Members')
@section('subtitle', 'Manage your church membership records')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, phone, email..." style="min-width:240px">
        <select name="branch_id" class="form-select" style="width:180px">
            <option value="">All Branches</option>
            @foreach($branches as $branch)
                <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>{{ $branch->name }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" style="width:150px">
            <option value="">All Status</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
        </select>
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <div class="d-flex gap-2">
        <a href="{{ route('members.trash') }}" class="btn btn-outline-secondary"><i class="bi bi-trash3"></i></a>
        <a href="{{ route('members.import.form') }}" class="btn btn-outline-secondary"><i class="bi bi-upload me-1"></i>Import CSV</a>
        <a href="{{ route('members.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Member</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Branch</th><th>Group</th><th>Status</th><th>Joined</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td>
                        <a href="{{ route('members.show', $member) }}" class="fw-semibold text-decoration-none">{{ $member->name }}</a>
                    </td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->branch?->name ?? '—' }}</td>
                    <td>{{ $member->group?->name ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $member->status === 'active' ? 'badge-soft-green' : 'badge-soft-gray' }} text-capitalize">{{ $member->status }}</span>
                    </td>
                    <td>{{ $member->membership_date?->format('d M Y') ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this member?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No members found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $members->links() }}</div>

@endsection
