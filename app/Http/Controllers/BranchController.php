<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBranchRequest;
use App\Models\Branch;

class BranchController extends Controller
{
    public function index()
    {
        $this->authorize('manage branches', Branch::class);

        $branches = Branch::withCount('members')->orderBy('name')->paginate(15);

        return view('branches.index', compact('branches'));
    }

    public function create()
    {
        $this->authorize('manage branches', Branch::class);

        return view('branches.create');
    }

    public function store(StoreBranchRequest $request)
    {
        Branch::create($request->validated());

        return redirect()->route('branches.index')->with('status', 'Branch added.');
    }

    public function edit(Branch $branch)
    {
        $this->authorize('manage branches', Branch::class);

        return view('branches.edit', compact('branch'));
    }

    public function update(StoreBranchRequest $request, Branch $branch)
    {
        $branch->update($request->validated());

        return redirect()->route('branches.index')->with('status', 'Branch updated.');
    }

    public function destroy(Branch $branch)
    {
        $this->authorize('manage branches', Branch::class);

        $branch->delete();

        return back()->with('status', 'Branch removed.');
    }
}
