<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function profile(Request $request)
    {
        $member = $request->user()->member;
        abort_unless($member, 404, 'No member profile linked to this account.');

        return view('portal.profile', compact('member'));
    }

    public function giving(Request $request)
    {
        $member = $request->user()->member;
        abort_unless($member, 404, 'No member profile linked to this account.');

        $contributions = $member->contributions()->latest('contribution_date')->paginate(15);
        $totalThisYear = $member->contributions()->whereYear('contribution_date', now()->year)->sum('amount');

        return view('portal.giving', compact('member', 'contributions', 'totalThisYear'));
    }

    public function pledges(Request $request)
    {
        $member = $request->user()->member;
        abort_unless($member, 404, 'No member profile linked to this account.');

        $pledges = $member->pledges()->latest()->get();

        return view('portal.pledges', compact('member', 'pledges'));
    }

    public function events(Request $request)
    {
        $member = $request->user()->member;
        abort_unless($member, 404, 'No member profile linked to this account.');

        $events = \App\Models\Event::upcoming()
            ->where('branch_id', $member->branch_id)
            ->with(['rsvps' => fn ($q) => $q->where('member_id', $member->id)])
            ->get();

        return view('portal.events', compact('member', 'events'));
    }
}
