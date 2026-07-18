<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #211934; font-size: 13px; }
        .header { text-align: center; border-bottom: 2px dashed #d8cdf2; padding-bottom: 14px; margin-bottom: 14px; }
        .church-name { font-size: 22px; font-weight: bold; color: #4b2b86; }
        .muted { color: #6b647f; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 5px 0; }
        .label { color: #6b647f; }
        .value { text-align: right; }
        .amount-row { border-top: 1px solid #e7e2f3; margin-top: 10px; padding-top: 10px; display: block; }
        .amount-label { font-weight: bold; }
        .amount-value { font-size: 22px; font-weight: bold; color: #4b2b86; float: right; }
        .footer { text-align: center; color: #6b647f; font-size: 11px; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="church-name">Grace Chapel</div>
        <div class="muted">{{ $contribution->branch?->name ?? 'Grace Chapel' }}</div>
        <div class="muted">{{ $contribution->branch?->location }} &middot; {{ $contribution->branch?->contact_phone }}</div>
        <div style="margin-top:6px;font-weight:bold;">OFFICIAL GIVING RECEIPT</div>
    </div>

    <table>
        <tr><td class="label">Receipt No.</td><td class="value">#{{ str_pad($contribution->id, 6, '0', STR_PAD_LEFT) }}</td></tr>
        <tr><td class="label">Date</td><td class="value">{{ $contribution->contribution_date->format('d F Y') }}</td></tr>
        <tr><td class="label">Member</td><td class="value">{{ $contribution->member->name }}</td></tr>
        <tr><td class="label">Phone</td><td class="value">{{ $contribution->member->phone }}</td></tr>
        <tr><td class="label">Type</td><td class="value">{{ ucfirst(str_replace('_', ' ', $contribution->type)) }}</td></tr>
        <tr><td class="label">Payment Method</td><td class="value">{{ $contribution->payment_method_label }}</td></tr>
        <tr><td class="label">Reference</td><td class="value">{{ $contribution->transaction_reference ?? '—' }}</td></tr>
    </table>

    <div class="amount-row">
        <span class="amount-label">Amount</span>
        <span class="amount-value">{{ $contribution->formatted_amount }}</span>
    </div>

    <div class="footer">
        Recorded by {{ $contribution->recorder?->name ?? 'System' }} &middot; Thank you for your faithful giving.
    </div>
</body>
</html>
