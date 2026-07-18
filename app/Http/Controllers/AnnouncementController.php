<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Branch;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $this->authorize('manage announcements', Announcement::class);

        $announcements = Announcement::with('branch')->latest()->paginate(15);

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        $this->authorize('manage announcements', Announcement::class);

        $branches = Branch::orderBy('name')->get();

        return view('announcements.create', compact('branches'));
    }

    public function store(StoreAnnouncementRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['published_at'] = $data['published_at'] ?? now();

        Announcement::create($data);

        return redirect()->route('announcements.index')->with('status', 'Announcement published.');
    }

    public function edit(Announcement $announcement)
    {
        $this->authorize('manage announcements', Announcement::class);

        $branches = Branch::orderBy('name')->get();

        return view('announcements.edit', compact('announcement', 'branches'));
    }

    public function update(StoreAnnouncementRequest $request, Announcement $announcement)
    {
        $announcement->update($request->validated());

        return redirect()->route('announcements.index')->with('status', 'Announcement updated.');
    }

    public function destroy(Announcement $announcement)
    {
        $this->authorize('manage announcements', Announcement::class);

        $announcement->delete();

        return back()->with('status', 'Announcement removed.');
    }
}
