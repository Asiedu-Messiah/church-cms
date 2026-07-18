<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContributionRequest;
use App\Models\Contribution;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ContributionController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage contributions', Contribution::class);

        $contributions = Contribution::query()
            ->with(['member', 'branch'])
            ->when($request->filled('member_id'), fn ($q) => $q->where('member_id', $request->member_id))
            ->when($request->filled('type'), fn ($q) => $q->ofType($request->type))
            ->when($request->filled('from') && $request->filled('to'), fn ($q) => $q->betweenDates($request->from, $request->to))
            ->latest('contribution_date')
            ->paginate(20)
            ->withQueryString();

        return view('contributions.index', compact('contributions'));
    }

    public function create(Request $request)
    {
        $this->authorize('manage contributions', Contribution::class);

        $members = Member::active()->orderBy('name')->get(['id', 'name', 'phone']);
        $selectedMember = $request->filled('member_id') ? Member::find($request->member_id) : null;

        return view('contributions.create', compact('members', 'selectedMember'));
    }

    public function store(StoreContributionRequest $request)
    {
        $data = $request->validated();
        $data['recorded_by'] = $request->user()->id;
        $data['branch_id'] = $data['branch_id'] ?? Member::find($data['member_id'])->branch_id;

        $contribution = Contribution::create($data);

        return redirect()->route('contributions.receipt', $contribution)->with('status', 'Contribution recorded successfully.');
    }

    public function receipt(Contribution $contribution)
    {
        $this->authorize('manage contributions', Contribution::class);

        $contribution->load(['member', 'branch', 'recorder']);

        return view('contributions.receipt', compact('contribution'));
    }

    public function receiptPdf(Contribution $contribution)
    {
        $this->authorize('manage contributions', Contribution::class);

        $contribution->load(['member', 'branch', 'recorder']);

        $pdf = Pdf::loadView('contributions.receipt-pdf', compact('contribution'))->setPaper('a5');

        return $pdf->download("receipt-{$contribution->id}.pdf");
    }

    public function destroy(Contribution $contribution)
    {
        $this->authorize('manage contributions', Contribution::class);

        $contribution->delete();

        return back()->with('status', 'Contribution deleted.');
    }
}
