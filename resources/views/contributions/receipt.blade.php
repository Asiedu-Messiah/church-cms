@extends('layouts.app')

@section('title', 'Receipt')
@section('subtitle', 'Contribution #' . $contribution->id)

@section('content')

<div class="mb-3 no-print">
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer me-1"></i>Print Receipt</button>
    <a href="{{ route('contributions.receipt.pdf', $contribution) }}" class="btn btn-gold"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
    <a href="{{ route('contributions.index') }}" class="btn btn-outline-secondary">Back to Contributions</a>
</div>

<div class="receipt-box">
    <div class="receipt-header">
        <div class="fw-bold fs-4" style="font-family:'Poppins',sans-serif;color:var(--gc-purple-700);">Grace Chapel</div>
        <div class="text-muted small">{{ $contribution->branch?->name ?? 'Grace Chapel' }}</div>
        <div class="text-muted small">{{ $contribution->branch?->location }} &middot; {{ $contribution->branch?->contact_phone }}</div>
        <div class="mt-2 fw-semibold">OFFICIAL GIVING RECEIPT</div>
    </div>

    <table class="table table-borderless mb-0">
        <tr><td class="text-muted">Receipt No.</td><td class="text-end fw-semibold">#{{ str_pad($contribution->id, 6, '0', STR_PAD_LEFT) }}</td></tr>
        <tr><td class="text-muted">Date</td><td class="text-end">{{ $contribution->contribution_date->format('d F Y') }}</td></tr>
        <tr><td class="text-muted">Member</td><td class="text-end">{{ $contribution->member->name }}</td></tr>
        <tr><td class="text-muted">Phone</td><td class="text-end">{{ $contribution->member->phone }}</td></tr>
        <tr><td class="text-muted">Type</td><td class="text-end text-capitalize">{{ str_replace('_',' ',$contribution->type) }}</td></tr>
        <tr><td class="text-muted">Payment Method</td><td class="text-end">{{ $contribution->payment_method_label }}</td></tr>
        <tr><td class="text-muted">Reference</td><td class="text-end">{{ $contribution->transaction_reference ?? '—' }}</td></tr>
    </table>

    <div class="border-top mt-3 pt-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Amount</span>
        <span class="fs-3 fw-bold" style="color:var(--gc-purple-700);font-family:'Poppins',sans-serif;">{{ $contribution->formatted_amount }}</span>
    </div>

    <div class="text-center text-muted small mt-4">
        Recorded by {{ $contribution->recorder?->name ?? 'System' }} &middot; Thank you for your faithful giving.
    </div>
</div>

@endsection
