@extends('layouts.app')
@section('title', 'Announcements')
@section('subtitle', 'Publish updates to your congregation')

@section('content')

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('announcements.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Announcement</a>
</div>

<div class="row g-3">
    @forelse($announcements as $a)
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between">
                <span class="fw-semibold">{{ $a->title }}</span>
                @if($a->published_at && $a->published_at->isPast())
                    <span class="badge badge-soft-green">Published</span>
                @else
                    <span class="badge badge-soft-gray">Scheduled</span>
                @endif
            </div>
            <p class="small text-muted mt-2 mb-2">{{ \Illuminate\Support\Str::limit($a->body, 140) }}</p>
            <div class="small text-muted">{{ $a->branch?->name ?? 'All Branches' }} &middot; expires {{ $a->expires_at?->format('d M Y') ?? 'never' }}</div>
            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('announcements.edit', $a) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('announcements.destroy', $a) }}" onsubmit="return confirm('Remove this announcement?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">No announcements yet.</div>
    @endforelse
</div>

<div class="mt-3">{{ $announcements->links() }}</div>

@endsection
