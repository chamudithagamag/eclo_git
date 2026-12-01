<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', [
            'logoPath' => Setting::get('logo_path'),
            'bannerPath' => Setting::get('dashboard_banner_path'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'logo' => ['nullable', 'image', 'max:2048'],
            'dashboard_banner' => ['nullable', 'image', 'max:5120'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_banner' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_logo')) {
            $this->forget('logo_path');
        } elseif ($request->hasFile('logo')) {
            $this->replace('logo_path', $request->file('logo')->store('branding', 'public'));
        }

        if ($request->boolean('remove_banner')) {
            $this->forget('dashboard_banner_path');
        } elseif ($request->hasFile('dashboard_banner')) {
            $this->replace('dashboard_banner_path', $request->file('dashboard_banner')->store('branding', 'public'));
        }

        return back()->with('success', 'Settings updated.');
    }

    private function replace(string $key, string $newPath): void
    {
        $existing = Setting::get($key);

        if ($existing) {
            Storage::disk('public')->delete($existing);
        }

        Setting::set($key, $newPath);
    }

    private function forget(string $key): void
    {
        $existing = Setting::get($key);

        if ($existing) {
            Storage::disk('public')->delete($existing);
        }

        Setting::set($key, null);
    }
}
