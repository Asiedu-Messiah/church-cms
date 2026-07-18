<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #211934; font-size: 12px; }
        h1 { color: #4b2b86; font-size: 18px; margin-bottom: 2px; }
        .muted { color: #6b647f; font-size: 11px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f5f2fc; text-align: left; padding: 6px 8px; font-size: 10px; text-transform: uppercase; color: #6b647f; }
        td { padding: 6px 8px; border-bottom: 1px solid #eee; }
        .total-box { text-align: center; padding: 14px; background: #f5f2fc; border-radius: 8px; margin-bottom: 20px; }
        .total-amount { font-size: 24px; font-weight: bold; color: #4b2b86; }
    </style>
</head>
<body>
    <h1>Grace Chapel — Giving Report</h1>
    <div class="muted">{{ \Carbon\Carbon::parse($from)->format('d M Y') }} — {{ \Carbon\Carbon::parse($to)->format('d M Y') }}</div>

    <div class="total-box">
        <div class="muted">Total Giving in Period</div>
        <div class="total-amount">GH₵ {{ number_format($grandTotal, 2) }}</div>
    </div>

    <table>
        <tr><th colspan="2">By Type</th></tr>
        @foreach($totalsByType as $row)
        <tr><td>{{ ucfirst(str_replace('_', ' ', $row->type)) }}</td><td>GH₵ {{ number_format($row->total, 2) }}</td></tr>
        @endforeach
    </table>

    <table>
        <tr><th colspan="2">By Branch</th></tr>
        @foreach($totalsByBranch as $row)
        <tr><td>{{ $row->branch?->name ?? 'Unassigned' }}</td><td>GH₵ {{ number_format($row->total, 2) }}</td></tr>
        @endforeach
    </table>

    <table>
        <tr><th colspan="2">By Payment Method</th></tr>
        @foreach($totalsByMethod as $row)
        <tr><td>{{ ['momo' => 'MTN MoMo', 'vodafone_cash' => 'Vodafone Cash', 'airteltigo' => 'AirtelTigo Money', 'cash' => 'Cash'][$row->payment_method] ?? $row->payment_method }}</td><td>GH₵ {{ number_format($row->total, 2) }}</td></tr>
        @endforeach
    </table>
</body>
</html>
