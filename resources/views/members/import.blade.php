@extends('layouts.app')

@section('title', 'Import Members')
@section('subtitle', 'Bulk-upload members from a CSV file')

@section('content')

<div class="card p-4" style="max-width:640px">
    @if(session('importSkipped') && count(session('importSkipped')))
        <div class="alert alert-warning">
            <strong>Some rows were skipped:</strong>
            <ul class="mb-0 small">
                @foreach(session('importSkipped') as $reason)
                    <li>{{ $reason }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('members.import') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Branch to assign these members to</label>
            <select name="branch_id" class="form-select" required>
                <option value="">Select branch</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">CSV File</label>
            <input type="file" name="csv_file" class="form-control" accept=".csv,.txt" required>
            <div class="form-text">
                Header row required: <code>name,phone,email,address,gender,marital_status,membership_date</code>.
                <code>gender</code> must be <code>male</code> or <code>female</code>; <code>marital_status</code> one of
                <code>single, married, divorced, widowed</code>; dates as <code>YYYY-MM-DD</code>. Optional fields may be left blank.
            </div>
        </div>

        <div class="mb-3">
            <a href="data:text/csv;charset=utf-8,name%2Cphone%2Cemail%2Caddress%2Cgender%2Cmarital_status%2Cmembership_date%0AKwame%20Mensah%2C%2B233241234567%2Ckwame%40example.com%2CEast%20Legon%2C%20Accra%2Cmale%2Csingle%2C2024-01-15" download="members-template.csv" class="small">
                <i class="bi bi-download me-1"></i>Download a sample CSV template
            </a>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-upload me-1"></i>Import Members</button>
            <a href="{{ route('members.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection
