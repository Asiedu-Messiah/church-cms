<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Contribution;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view reports', Contribution::class);

        $filters = $this->resolveFilters($request);
        $data = $this->buildReportData($filters);
        $branches = Branch::orderBy('name')->get();

        return view('reports.index', array_merge($data, $filters, ['branches' => $branches]));
    }

    public function export(Request $request)
    {
        $this->authorize('view reports', Contribution::class);

        $filters = $this->resolveFilters($request);

        $contributions = Contribution::with('member')
            ->betweenDates($filters['from'], $filters['to'])
            ->when($filters['branchId'], fn ($q) => $q->where('branch_id', $filters['branchId']))
            ->when($filters['type'], fn ($q) => $q->ofType($filters['type']))
            ->orderBy('contribution_date')
            ->get();

        $filename = "giving-report-{$filters['from']}-to-{$filters['to']}.csv";

        return response()->streamDownload(function () use ($contributions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Date', 'Member', 'Type', 'Amount (GHS)', 'Payment Method', 'Reference']);
            foreach ($contributions as $c) {
                fputcsv($handle, [
                    $c->contribution_date->toDateString(),
                    $c->member->name,
                    $c->type,
                    $c->amount,
                    $c->payment_method_label,
                    $c->transaction_reference,
                ]);
            }
            fclose($handle);
        }, $filename);
    }

    public function exportPdf(Request $request)
    {
        $this->authorize('view reports', Contribution::class);

        $filters = $this->resolveFilters($request);
        $data = $this->buildReportData($filters);

        $pdf = Pdf::loadView('reports.pdf', array_merge($data, $filters))->setPaper('a4');

        return $pdf->download("giving-report-{$filters['from']}-to-{$filters['to']}.pdf");
    }

    protected function resolveFilters(Request $request): array
    {
        return [
            'from' => $request->get('from', now()->startOfMonth()->toDateString()),
            'to' => $request->get('to', now()->toDateString()),
            'branchId' => $request->get('branch_id'),
            'type' => $request->get('type'),
        ];
    }

    protected function buildReportData(array $filters): array
    {
        $query = Contribution::query()
            ->betweenDates($filters['from'], $filters['to'])
            ->ofType($filters['type'])
            ->when($filters['branchId'], fn ($q) => $q->where('branch_id', $filters['branchId']));

        $totalsByType = (clone $query)
            ->selectRaw('type, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        $totalsByBranch = (clone $query)
            ->with('branch')
            ->selectRaw('branch_id, SUM(amount) as total')
            ->groupBy('branch_id')
            ->get();

        $totalsByMethod = (clone $query)
            ->selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get();

        $grandTotal = (clone $query)->sum('amount');

        return compact('totalsByType', 'totalsByBranch', 'totalsByMethod', 'grandTotal');
    }
}
