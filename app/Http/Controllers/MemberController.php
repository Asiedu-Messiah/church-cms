<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Models\Branch;
use App\Models\Family;
use App\Models\Group;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('manage members', Member::class);

        $members = Member::query()
            ->with(['branch', 'group'])
            ->search($request->get('q'))
            ->when($request->filled('branch_id'), fn ($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $branches = Branch::orderBy('name')->get();

        return view('members.index', compact('members', 'branches'));
    }

    public function create()
    {
        $this->authorize('manage members', Member::class);

        $branches = Branch::orderBy('name')->get();
        $groups = Group::orderBy('name')->get();
        $families = Family::orderBy('family_name')->get();

        return view('members.create', compact('branches', 'groups', 'families'));
    }

    public function store(StoreMemberRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('member-photos', 'public');
        }

        $member = Member::create($data);

        return redirect()->route('members.show', $member)->with('status', 'Member added successfully.');
    }

    public function show(Member $member)
    {
        $this->authorize('manage members', Member::class);

        $member->load(['branch', 'group', 'family.members', 'contributions' => fn ($q) => $q->latest('contribution_date')->take(10), 'pledges']);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $this->authorize('manage members', Member::class);

        $branches = Branch::orderBy('name')->get();
        $groups = Group::orderBy('name')->get();
        $families = Family::orderBy('family_name')->get();

        return view('members.edit', compact('member', 'branches', 'groups', 'families'));
    }

    public function update(StoreMemberRequest $request, Member $member)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('member-photos', 'public');
        }

        $member->update($data);

        return redirect()->route('members.show', $member)->with('status', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $this->authorize('manage members', Member::class);

        $member->delete();

        return redirect()->route('members.index')->with('status', 'Member moved to trash.');
    }

    public function trash()
    {
        $this->authorize('manage members', Member::class);

        $members = Member::onlyTrashed()->with('branch')->orderByDesc('deleted_at')->paginate(15);

        return view('members.trash', compact('members'));
    }

    public function restore(int $memberId)
    {
        $this->authorize('manage members', Member::class);

        $member = Member::onlyTrashed()->findOrFail($memberId);
        $member->restore();

        return back()->with('status', 'Member restored.');
    }

    public function forceDestroy(int $memberId)
    {
        $this->authorize('manage members', Member::class);

        $member = Member::onlyTrashed()->findOrFail($memberId);
        $member->forceDelete();

        return back()->with('status', 'Member permanently deleted.');
    }

    public function importForm()
    {
        $this->authorize('manage members', Member::class);

        $branches = Branch::orderBy('name')->get();

        return view('members.import', compact('branches'));
    }

    /**
     * Bulk-import members from a CSV file.
     *
     * Expected header row: name,phone,email,address,gender,marital_status,membership_date
     * Rows that fail validation are skipped and reported back to the user rather than
     * aborting the whole import — this keeps a single bad row from blocking 50 good ones.
     */
    public function import(Request $request)
    {
        $this->authorize('manage members', Member::class);

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = array_map('trim', fgetcsv($handle));

        $imported = 0;
        $skipped = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNumber++;
            if (count($row) !== count($header)) {
                $skipped[] = "Row {$rowNumber}: column count mismatch";
                continue;
            }

            $data = array_combine($header, $row);

            $validator = Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'phone' => ['required', 'string', 'max:20', 'unique:members,phone'],
                'email' => ['nullable', 'email', 'max:255'],
                'gender' => ['nullable', 'in:male,female'],
                'marital_status' => ['nullable', 'in:single,married,divorced,widowed'],
                'membership_date' => ['nullable', 'date'],
            ]);

            if ($validator->fails()) {
                $rowName = $data['name'] ?? 'unnamed';
                $skipped[] = "Row {$rowNumber} ({$rowName}): " . $validator->errors()->first();
                continue;
            }

            Member::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?: null,
                'address' => $data['address'] ?? null,
                'gender' => $data['gender'] ?: null,
                'marital_status' => $data['marital_status'] ?: null,
                'membership_date' => $data['membership_date'] ?: null,
                'branch_id' => $request->branch_id,
                'status' => 'active',
            ]);
            $imported++;
        }

        fclose($handle);

        $status = "Imported {$imported} member(s).";
        if ($skipped) {
            $status .= ' ' . count($skipped) . ' row(s) skipped.';
        }

        return redirect()->route('members.index')
            ->with('status', $status)
            ->with('importSkipped', $skipped);
    }
}
