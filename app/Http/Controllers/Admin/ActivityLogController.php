<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $this->authorize('manage branches', ActivityLog::class);

        $logs = ActivityLog::with('user')->latest()->paginate(30);

        return view('admin.activity-log', compact('logs'));
    }
}
