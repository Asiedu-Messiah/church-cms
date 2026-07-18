@extends('layouts.app')

@section('title', 'Activity Log')
@section('subtitle', 'An audit trail of who changed what across the system')

@section('content')

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>When</th><th>User</th><th>Action</th><th>Record</th><th>Description</th></tr></thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="small text-muted">{{ $log->created_at->format('d M Y, g:i A') }}</td>
                    <td>{{ $log->user?->name ?? 'System' }}</td>
                    <td>
                        <span class="badge {{ match($log->action) {
                            'created' => 'badge-soft-green',
                            'deleted' => 'badge-soft-red',
                            'restored' => 'badge-soft-gold',
                            default => 'badge-soft-purple',
                        } }} text-capitalize">{{ $log->action }}</span>
                    </td>
                    <td>{{ $log->subject_label }}</td>
                    <td class="small text-muted">{{ $log->description }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">No activity recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $logs->links() }}</div>

@endsection
