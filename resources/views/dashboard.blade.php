@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back, ' . auth()->user()->name)

@section('content')

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-purple">
            <i class="bi bi-people-fill stat-icon"></i>
            <div class="stat-label">Active Members</div>
            <div class="stat-value">{{ number_format($stats['total_members']) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-gold">
            <i class="bi bi-cash-coin stat-icon"></i>
            <div class="stat-label">This Month's Giving</div>
            <div class="stat-value">GH₵ {{ number_format($stats['this_month_giving'], 2) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-teal">
            <i class="bi bi-calendar-event-fill stat-icon"></i>
            <div class="stat-label">Upcoming Events</div>
            <div class="stat-value">{{ number_format($stats['upcoming_events']) }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-rose">
            <i class="bi bi-bullseye stat-icon"></i>
            <div class="stat-label">Active Pledges</div>
            <div class="stat-value">{{ number_format($stats['active_pledges']) }}</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card h-100 p-4">
            <h2 class="h6 fw-semibold mb-3">Giving Trend — Last 6 Months</h2>
            @if($givingTrend->sum('total') > 0)
                <canvas id="givingTrendChart" height="110"></canvas>
            @else
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bar-chart display-6 d-block mb-2"></i>
                    No contributions recorded yet.
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100 p-4">
            <h2 class="h6 fw-semibold mb-3"><i class="bi bi-balloon-heart-fill text-danger me-1"></i>Upcoming Birthdays</h2>
            @forelse($upcomingBirthdays as $member)
                <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-2">
                        <span class="avatar">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                        <span>{{ $member->name }}</span>
                    </div>
                    <span class="badge badge-soft-purple">{{ $member->date_of_birth->format('d M') }}</span>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-calendar-heart display-6 d-block mb-2"></i>
                    No birthdays in the next 14 days.
                </div>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-semibold mb-0">Recent Contributions</h2>
                @can('manage contributions')
                <a href="{{ route('contributions.index') }}" class="small text-decoration-none">View all</a>
                @endcan
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th>Member</th><th>Type</th><th>Amount</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentContributions as $contribution)
                        <tr>
                            <td>{{ $contribution->member->name ?? 'Unknown' }}</td>
                            <td><span class="badge badge-soft-purple text-capitalize">{{ str_replace('_', ' ', $contribution->type) }}</span></td>
                            <td class="fw-semibold">GH₵ {{ number_format($contribution->amount, 2) }}</td>
                            <td>{{ $contribution->contribution_date->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No contributions recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-semibold mb-0">Upcoming Events</h2>
                <a href="{{ route('events.index') }}" class="small text-decoration-none">View all</a>
            </div>
            @forelse($upcomingEvents as $event)
                <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div>
                        <div class="fw-semibold">{{ $event->title }}</div>
                        <div class="small text-muted">
                            {{ $event->event_date->format('d M Y') }}
                            @if($event->start_time)
                                &middot; {{ \Carbon\Carbon::parse($event->start_time)->format('g:i A') }}
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-right"></i></a>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-calendar-x display-6 d-block mb-2"></i>
                    No upcoming events scheduled.
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
@if($givingTrend->sum('total') > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('givingTrendChart'), {
        type: 'line',
        data: {
            labels: @json($givingTrend->pluck('label')),
            datasets: [{
                label: 'Total Giving (GH₵)',
                data: @json($givingTrend->pluck('total')),
                borderColor: '#4b2b86',
                backgroundColor: 'rgba(75, 43, 134, 0.1)',
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#d4a72c',
                pointRadius: 4,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: (v) => 'GH₵ ' + v.toLocaleString() } } },
        }
    });
</script>
@endif
@endpush
