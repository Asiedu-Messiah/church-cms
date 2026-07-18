<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePledgeRequest;
use App\Models\Member;
use App\Models\Pledge;
use Illuminate\Http\Request;

class PledgeController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage pledges', Pledge::class);

        $pledges = Pledge::query()
            ->with('member')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pledges.index', compact('pledges'));
    }

    public function create()
    {
        $this->authorize('manage pledges', Pledge::class);

        $members = Member::active()->orderBy('name')->get(['id', 'name']);

        return view('pledges.create', compact('members'));
    }

    public function store(StorePledgeRequest $request)
    {
        Pledge::create($request->validated());

        return redirect()->route('pledges.index')->with('status', 'Pledge created successfully.');
    }

    public function edit(Pledge $pledge)
    {
        $this->authorize('manage pledges', Pledge::class);

        $members = Member::active()->orderBy('name')->get(['id', 'name']);

        return view('pledges.edit', compact('pledge', 'members'));
    }

    public function update(StorePledgeRequest $request, Pledge $pledge)
    {
        $pledge->update($request->validated());

        return redirect()->route('pledges.index')->with('status', 'Pledge updated successfully.');
    }

    public function destroy(Pledge $pledge)
    {
        $this->authorize('manage pledges', Pledge::class);

        $pledge->delete();

        return back()->with('status', 'Pledge deleted.');
    }
}
