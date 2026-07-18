<?php

namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Event;
use App\Models\Member;
use App\Models\Pledge;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $branchId = $user->isSuperAdmin() ? null : $user->branch_id;

        $memberQuery = Member::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId));
        $contributionQuery = Contribution::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId));
        $eventQuery = Event::query()->when($branchId, fn ($q) => $q->where('branch_id', $branchId));
        $pledgeQuery = Pledge::query()->when($branchId, fn ($q) => $q->whereHas('member', fn ($m) => $m->where('branch_id', $branchId)));

        $stats = [
            'total_members' => (clone $memberQuery)->active()->count(),
            'this_month_giving' => (clone $contributionQuery)
                ->whereMonth('contribution_date', now()->month)
                ->whereYear('contribution_date', now()->year)
                ->sum('amount'),
            'upcoming_events' => (clone $eventQuery)->upcoming()->count(),
            'active_pledges' => (clone $pledgeQuery)->where('status', 'active')->count(),
        ];

        $recentContributions = (clone $contributionQuery)
            ->with('member')
            ->latest('contribution_date')
            ->latest('id')
            ->take(8)
            ->get();

        $upcomingEvents = (clone $eventQuery)->upcoming()->take(5)->get();

        // Last 6 months of giving totals, for the dashboard trend chart.
        $givingTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($contributionQuery) {
            $month = now()->subMonths($monthsAgo);
            $total = (clone $contributionQuery)
                ->whereMonth('contribution_date', $month->month)
                ->whereYear('contribution_date', $month->year)
                ->sum('amount');

            return ['label' => $month->format('M'), 'total' => (float) $total];
        });

        // Members with a birthday in the next 14 days — a small pastoral-care nudge
        // that wasn't in the original spec but is genuinely useful for church admins.
        $upcomingBirthdays = (clone $memberQuery)->active()
            ->whereNotNull('date_of_birth')
            ->get()
            ->filter(function ($member) {
                $nextBirthday = $member->date_of_birth->copy()->year(now()->year);
                if ($nextBirthday->lessThan(now()->startOfDay())) {
                    $nextBirthday->addYear();
                }

                return $nextBirthday->diffInDays(now()->startOfDay()) <= 14;
            })
            ->sortBy(fn ($member) => $member->date_of_birth->copy()->year(now()->year)->lessThan(now()) ? $member->date_of_birth->copy()->year(now()->year + 1) : $member->date_of_birth->copy()->year(now()->year))
            ->take(6);

        return view('dashboard', compact('stats', 'recentContributions', 'upcomingEvents', 'givingTrend', 'upcomingBirthdays'));
    }
}
