<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
    {
        $this->authorize('manage branches', Setting::class);

        $settings = [
            'church_name' => Setting::get('church_name', 'Grace Chapel'),
            'service_times' => Setting::get('service_times', 'Sundays 9:00 AM · Wednesdays 6:00 PM'),
            'contact_email' => Setting::get('contact_email', 'hello@gracechapel.gh'),
            'momo_number' => Setting::get('momo_number', '+233241234567'),
        ];

        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $this->authorize('manage branches', Setting::class);

        $data = $request->validate([
            'church_name' => ['required', 'string', 'max:255'],
            'service_times' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'momo_number' => ['nullable', 'string', 'max:20'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('status', 'Settings updated.');
    }
}
