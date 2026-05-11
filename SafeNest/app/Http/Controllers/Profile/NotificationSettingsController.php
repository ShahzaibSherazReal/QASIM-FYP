<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationSettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $settings = $request->user()->notification_settings ?? [
            'order_updates' => true,
            'promotions' => false,
            'security_advisories' => true,
        ];

        return view('profile.notifications', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'order_updates' => ['sometimes', 'boolean'],
            'promotions' => ['sometimes', 'boolean'],
            'security_advisories' => ['sometimes', 'boolean'],
        ]);

        $settings = [
            'order_updates' => (bool) ($data['order_updates'] ?? false),
            'promotions' => (bool) ($data['promotions'] ?? false),
            'security_advisories' => (bool) ($data['security_advisories'] ?? false),
        ];

        $request->user()->update(['notification_settings' => $settings]);

        return redirect()->route('profile.notifications.edit')->with('status', __('Notification settings saved.'));
    }
}

