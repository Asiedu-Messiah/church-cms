<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGroupRequest;
use App\Models\Branch;
use App\Models\Group;
use App\Models\Member;

class GroupController extends Controller
{
    public function index()
    {
        $this->authorize('manage groups', Group::class);

        $groups = Group::with(['branch', 'leader'])->withCount('members')->orderBy('name')->paginate(15);

        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        $this->authorize('manage groups', Group::class);

        $branches = Branch::orderBy('name')->get();
        $members = Member::active()->orderBy('name')->get(['id', 'name']);

        return view('groups.create', compact('branches', 'members'));
    }

    public function store(StoreGroupRequest $request)
    {
        Group::create($request->validated());

        return redirect()->route('groups.index')->with('status', 'Group created.');
    }

    public function edit(Group $group)
    {
        $this->authorize('manage groups', Group::class);

        $branches = Branch::orderBy('name')->get();
        $members = Member::active()->orderBy('name')->get(['id', 'name']);

        return view('groups.edit', compact('group', 'branches', 'members'));
    }

    public function update(StoreGroupRequest $request, Group $group)
    {
        $group->update($request->validated());

        return redirect()->route('groups.index')->with('status', 'Group updated.');
    }

    public function destroy(Group $group)
    {
        $this->authorize('manage groups', Group::class);

        $group->delete();

        return back()->with('status', 'Group removed.');
    }
}
