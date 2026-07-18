@extends('layouts.public')

@section('title', 'Grace Chapel — Welcome Home')

@section('content')

<section class="public-hero text-center">
    <div class="container">
        <div class="badge badge-soft-gold mb-3 px-3 py-2">A community of faith across Ghana</div>
        <h1 class="display-4 mb-3">Welcome to Grace Chapel</h1>
        <p class="lead mb-4 opacity-75">Sunday Worship at 9:00 AM &middot; Midweek Prayers on Wednesdays &middot; Everyone is welcome.</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="#give" class="btn btn-gold btn-lg">Give Online</a>
            <a href="#events" class="btn btn-outline-light btn-lg">See Upcoming Events</a>
        </div>
    </div>
</section>

<section id="branches" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4" style="color:var(--gc-purple-700)">Our Branches</h2>
        <div class="row g-4">
            @foreach($branches as $branch)
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <h5>{{ $branch->name }}</h5>
                    <p class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>{{ $branch->location }}</p>
                    <p class="text-muted small mb-1"><i class="bi bi-person me-1"></i>{{ $branch->pastor_name }}</p>
                    <p class="text-muted small mb-0"><i class="bi bi-telephone me-1"></i>{{ $branch->contact_phone }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="events" class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-4" style="color:var(--gc-purple-700)">Upcoming Events</h2>
        <div class="row g-4">
            @forelse($upcomingEvents as $event)
            <div class="col-md-3">
                <div class="card p-3 h-100 text-center">
                    <div class="fw-bold" style="color:var(--gc-gold-500);font-size:1.3rem">{{ $event->event_date->format('d') }}</div>
                    <div class="text-muted small text-uppercase mb-2">{{ $event->event_date->format('M Y') }}</div>
                    <div class="fw-semibold">{{ $event->title }}</div>
                    <div class="small text-muted mt-1">{{ $event->location ?? $event->branch?->location }}</div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">No upcoming events at this time. Please check back soon.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="announcements" class="py-5">
    <div class="container">
        <h2 class="text-center mb-4" style="color:var(--gc-purple-700)">Announcements</h2>
        <div class="row g-4">
            @forelse($announcements as $a)
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <h6 class="fw-bold">{{ $a->title }}</h6>
                    <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($a->body, 150) }}</p>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">No announcements right now.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="give" class="py-5 text-center" style="background:linear-gradient(135deg, var(--gc-purple-800), var(--gc-purple-950));color:#fff;">
    <div class="container">
        <h2 class="mb-3">Give Online</h2>
        <p class="opacity-75 mb-4">Support the ministry via Mobile Money — MTN MoMo, Vodafone Cash, or AirtelTigo Money.</p>
        <div class="row justify-content-center g-3">
            <div class="col-md-3"><div class="card p-3"><i class="bi bi-phone-fill fs-3 mb-2" style="color:var(--gc-purple-700)"></i><div class="fw-semibold text-dark">MTN MoMo</div></div></div>
            <div class="col-md-3"><div class="card p-3"><i class="bi bi-phone-fill fs-3 mb-2" style="color:var(--gc-purple-700)"></i><div class="fw-semibold text-dark">Vodafone Cash</div></div></div>
            <div class="col-md-3"><div class="card p-3"><i class="bi bi-phone-fill fs-3 mb-2" style="color:var(--gc-purple-700)"></i><div class="fw-semibold text-dark">AirtelTigo Money</div></div></div>
        </div>
        <p class="small opacity-50 mt-4">Log in to your member portal for full giving history and receipts.</p>
    </div>
</section>

@endsection
