@extends('layouts.app')

@section('title', 'Record Giving')
@section('subtitle', 'Quick-entry form for tithes, offerings, and pledges')

@section('content')

<div class="card p-4" style="max-width:640px">
    <form method="POST" action="{{ route('contributions.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Member</label>
            <select name="member_id" class="form-select" required>
                <option value="">Search / select member</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}" @selected(old('member_id', $selectedMember?->id) == $member->id)>{{ $member->name }} — {{ $member->phone }}</option>
                @endforeach
            </select>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    @foreach(['tithe','offering','pledge','building_fund','special'] as $type)
                        <option value="{{ $type }}" @selected(old('type') === $type)>{{ ucfirst(str_replace('_',' ',$type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Amount (GH₵)</label>
                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select" required>
                    <option value="momo" @selected(old('payment_method')==='momo')>MTN MoMo</option>
                    <option value="vodafone_cash" @selected(old('payment_method')==='vodafone_cash')>Vodafone Cash</option>
                    <option value="airteltigo" @selected(old('payment_method')==='airteltigo')>AirtelTigo Money</option>
                    <option value="cash" @selected(old('payment_method')==='cash')>Cash</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Transaction Reference</label>
                <input type="text" name="transaction_reference" class="form-control" value="{{ old('transaction_reference') }}" placeholder="e.g. MoMo trans. ID">
            </div>
            <div class="col-md-6">
                <label class="form-label">Contribution Date</label>
                <input type="date" name="contribution_date" class="form-control" value="{{ old('contribution_date', now()->toDateString()) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Notes (optional)</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Record Contribution</button>
            <a href="{{ route('contributions.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection
