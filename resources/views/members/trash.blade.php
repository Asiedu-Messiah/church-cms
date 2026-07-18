@extends('layouts.app')

@section('title', 'Deleted Members')
@section('subtitle', 'Members removed within the retention window can be restored')

@section('content')

<div class="mb-3">
    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Members</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Name</th><th>Phone</th><th>Branch</th><th>Deleted</th><th></th></tr></thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td class="fw-semibold">{{ $member->name }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->branch?->name ?? '—' }}</td>
                    <td>{{ $member->deleted_at->diffForHumans() }}</td>
                    <td class="text-end">
                        <form action="{{ route('members.restore', $member->id) }}" method="POST" class="d-inline">
                            @csrf @method('PUT')
                            <button class="btn btn-sm btn-outline-success"><i class="bi bi-arrow-counterclockwise"></i> Restore</button>
                        </form>
                        <form action="{{ route('members.force-delete', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('This permanently deletes the record and cannot be undone. Continue?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i> Delete Forever</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">Trash is empty.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $members->links() }}</div>

@endsection
