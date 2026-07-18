@extends('layouts.app')
@section('title', 'My Giving')
@section('content')

<div class="card p-4 mb-4 text-center">
    <div class="text-muted small">Total Giving This Year</div>
    <div class="display-6 fw-bold" style="color:var(--gc-purple-700)">GH₵ {{ number_format($totalThisYear, 2) }}</div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Method</th></tr></thead>
            <tbody>
                @forelse($contributions as $c)
                <tr>
                    <td>{{ $c->contribution_date->format('d M Y') }}</td>
                    <td class="text-capitalize">{{ str_replace('_',' ',$c->type) }}</td>
                    <td class="fw-semibold">{{ $c->formatted_amount }}</td>
                    <td>{{ $c->payment_method_label }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-5">No giving recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $contributions->links() }}</div>
@endsection
