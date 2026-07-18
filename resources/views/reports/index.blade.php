@extends('layouts.app')

@section('title', 'Reports')
@section('subtitle', 'Giving summaries by type, branch, and method')

@section('content')

<div class="card p-3 mb-4 no-print">
    <form class="row g-2 align-items-end" method="GET">
        <div class="col-md-3">
            <label class="form-label small">From</label>
            <input type="date" name="from" value="{{ $from }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label small">To</label>
            <input type="date" name="to" value="{{ $to }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Branch</label>
            <select name="branch_id" class="form-select">
                <option value="">All Branches</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected($branchId == $branch->id)>{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Apply</button>
            <a href="{{ route('reports.export', request()->query()) }}" class="btn btn-outline-secondary" title="Export CSV"><i class="bi bi-filetype-csv"></i></a>
            <a href="{{ route('reports.export-pdf', request()->query()) }}" class="btn btn-outline-secondary" title="Export PDF"><i class="bi bi-file-earmark-pdf"></i></a>
        </div>
    </form>
</div>

<div class="card p-4 mb-4 text-center">
    <div class="text-muted small">Total Giving in Period</div>
    <div class="display-6 fw-bold" style="color:var(--gc-purple-700)">GH₵ {{ number_format($grandTotal, 2) }}</div>
    <div class="text-muted small">{{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white"><strong>By Type</strong></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <tbody>
                        @forelse($totalsByType as $row)
                        <tr>
                            <td class="text-capitalize">{{ str_replace('_',' ',$row->type) }}</td>
                            <td class="text-end fw-semibold">GH₵ {{ number_format($row->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td class="text-center text-muted py-3">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white"><strong>By Branch</strong></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <tbody>
                        @forelse($totalsByBranch as $row)
                        <tr>
                            <td>{{ $row->branch?->name ?? 'Unassigned' }}</td>
                            <td class="text-end fw-semibold">GH₵ {{ number_format($row->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td class="text-center text-muted py-3">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white"><strong>By Payment Method</strong></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <tbody>
                        @forelse($totalsByMethod as $row)
                        <tr>
                            <td>{{ ['momo' => 'MTN MoMo', 'vodafone_cash' => 'Vodafone Cash', 'airteltigo' => 'AirtelTigo Money', 'cash' => 'Cash'][$row->payment_method] ?? $row->payment_method }}</td>
                            <td class="text-end fw-semibold">GH₵ {{ number_format($row->total, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td class="text-center text-muted py-3">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
