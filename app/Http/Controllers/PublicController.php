<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Branch;
use App\Models\Event;

class PublicController extends Controller
{
    public function home()
    {
        $branches = Branch::all();
        $upcomingEvents = Event::upcoming()->take(4)->get();
        $announcements = Announcement::published()->latest('published_at')->take(3)->get();

        return view('public.home', compact('branches', 'upcomingEvents', 'announcements'));
    }
}
