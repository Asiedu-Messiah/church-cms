<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\Contribution;
use App\Models\Event;
use App\Models\Member;
use App\Models\Pledge;
use App\Models\Setting;
use App\Observers\LogsActivityObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Audit trail: log create/update/delete/restore for the modules that matter
        // most for accountability (giving records and membership changes).
        Member::observe(LogsActivityObserver::class);
        Contribution::observe(LogsActivityObserver::class);
        Pledge::observe(LogsActivityObserver::class);
        Event::observe(LogsActivityObserver::class);
        Announcement::observe(LogsActivityObserver::class);

        // Make church branding settings available to every view (public layout,
        // receipts, etc.) without each controller having to fetch them. Skipped
        // during console commands (migrations, seeders, tests bootstrapping) since
        // the settings table won't exist yet on a fresh install.
        if (! $this->app->runningInConsole()) {
            View::share('churchSettings', [
                'church_name' => Setting::get('church_name', 'Grace Chapel'),
                'service_times' => Setting::get('service_times', 'Sundays 9:00 AM'),
            ]);
        }
    }
}
