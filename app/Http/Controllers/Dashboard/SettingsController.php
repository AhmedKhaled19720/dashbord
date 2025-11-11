<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\DashSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        if (!$user || !$user->hasRole('super_admin')) {
            return redirect()->route('dashboard.home')
                ->with('error', __('You do not have permission to access this page.'));
        }

        $settings = DashSetting::orderBy('group')->orderBy('key')->get();
        $groupedSettings = $settings->groupBy('group');

        return view('dashboard.settings.index', compact('groupedSettings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        if (!$user || !$user->hasRole('super_admin')) {
            return redirect()->route('dashboard.home')
                ->with('error', __('You do not have permission to perform this action.'));
        }

        $validated = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string',
        ]);

        foreach ($validated['settings'] as $key => $value) {
            $setting = DashSetting::where('key', $key)->first();
            
            if ($setting) {
                // Validate based on type
                if ($setting->type === 'url' && $value) {
                    $validator = Validator::make(['value' => $value], [
                        'value' => 'url',
                    ]);
                    if ($validator->fails()) {
                        return back()->withErrors($validator)->withInput();
                    }
                }

                if ($setting->type === 'color' && $value) {
                    $validator = Validator::make(['value' => $value], [
                        'value' => 'regex:/^#[0-9A-Fa-f]{6}$/',
                    ]);
                    if ($validator->fails()) {
                        return back()->withErrors($validator)->withInput();
                    }
                }

                $setting->update(['value' => $value]);
            }
        }

        return redirect()->route('dashboard.settings.index')
            ->with('success', __('Settings updated successfully'));
    }

    /**
     * Upload logo
     */
    public function uploadLogo(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        if (!$user || !$user->hasRole('super_admin')) {
            return response()->json([
                'success' => false,
                'message' => __('You do not have permission to perform this action.'),
            ], 403);
        }

        $request->validate([
            'logo_type' => 'required|in:sidebar,auth,favicon',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $logoType = $request->logo_type;
        $key = $logoType === 'favicon' ? 'favicon' : "logo.{$logoType}";

        // Create logos directory if it doesn't exist
        if (!Storage::disk('public')->exists('img/logos')) {
            Storage::disk('public')->makeDirectory('img/logos');
        }

        // Delete old logo if exists
        $oldSetting = DashSetting::where('key', $key)->first();
        if ($oldSetting && $oldSetting->value && strpos($oldSetting->value, 'img/logos/') === 0) {
            Storage::disk('public')->delete($oldSetting->value);
        }

        // Upload new logo
        $path = $request->file('logo')->store('img/logos', 'public');
        $publicPath = $path;

        // Update setting
        DashSetting::set($key, $publicPath, 'image', 'logos');

        return response()->json([
            'success' => true,
            'path' => Storage::url($publicPath),
            'message' => __('Logo uploaded successfully'),
        ]);
    }
}
