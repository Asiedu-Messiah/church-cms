@extends('layouts.app')

@section('title', 'Contributions')
@section('subtitle', 'Tithes, offerings, and giving history')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <form class="d-flex gap-2 flex-wrap" method="GET">
        <select name="type" class="form-select" style="width:170px">
            <option value="">All Types</option>
            @foreach(['tithe','offering','pledge','building_fund','special'] as $type)
                <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst(str_replace('_',' ',$type)) }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" style="width:160px">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" style="width:160px">
        <button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
    </form>
    <a href="{{ route('contributions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Record Giving</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>Date</th><th>Member</th><th>Type</th><th>Amount</th><th>Method</th><th>Reference</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($contributions as $c)
                <tr>
                    <td>{{ $c->contribution_date->format('d M Y') }}</td>
                    <td>{{ $c->member->name }}</td>
                    <td><span class="badge badge-soft-purple text-capitalize">{{ str_replace('_',' ',$c->type) }}</span></td>
                    <td class="fw-semibold">{{ $c->formatted_amount }}</td>
                    <td>{{ $c->payment_method_label }}</td>
                    <td class="text-muted small">{{ $c->transaction_reference ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('contributions.receipt', $c) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-receipt"></i></a>
                        <form action="{{ route('contributions.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this record?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No contributions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $contributions->links() }}</div>

@endsection
