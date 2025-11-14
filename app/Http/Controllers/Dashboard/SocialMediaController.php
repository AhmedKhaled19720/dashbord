<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\MasterData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SocialMediaController extends Controller
{
    /**
     * Display the social media settings page
     */
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user || !$user->hasRole('super_admin')) {
            return redirect()->route('dashboard.home')
                ->with('error', __('You do not have permission to access this page.'));
        }

        // Get contact information
        $contactEmail = MasterData::get('contact.email');
        $contactPhone = MasterData::get('contact.phone');

        // Get social media with active status
        $socialMediaData = [];
        $socialPlatforms = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'whatsapp'];
        foreach ($socialPlatforms as $platform) {
            $data = MasterData::where('key', "social.{$platform}")->first();
            $socialMediaData[$platform] = [
                'value' => $data ? $data->value : '',
                'is_active' => $data ? $data->is_active : false,
            ];
        }

        return view('dashboard.social-media.index', compact('socialMediaData', 'contactEmail', 'contactPhone'));
    }

    /**
     * Update social media settings
     */
    public function update(Request $request)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user || !$user->hasRole('super_admin')) {
            return redirect()->route('dashboard.home')
                ->with('error', __('You do not have permission to perform this action.'));
        }

        // Update contact information
        if ($request->filled('contact_email')) {
            MasterData::set('contact.email', $request->contact_email, 'Contact Email', 'Email address for contact');
        }
        if ($request->filled('contact_phone')) {
            MasterData::set('contact.phone', $request->contact_phone, 'Contact Phone', 'Phone number for contact');
        }

        // Update social media links
        $socialPlatforms = ['facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'whatsapp'];
        foreach ($socialPlatforms as $platform) {
            $value = $request->input("social_{$platform}", '');
            $isActive = $request->has("social_{$platform}_active") ? true : false;

            if ($value) {
                // For WhatsApp, validate phone number format, for others validate URL
                if ($platform === 'whatsapp') {
                    // WhatsApp can be phone number or URL
                    $validator = Validator::make(['value' => $value], [
                        'value' => 'nullable|string',
                    ]);
                } else {
                    $validator = Validator::make(['url' => $value], [
                        'url' => 'url',
                    ]);
                }
                if ($validator->fails()) {
                    continue;
                }
            }

            $data = MasterData::updateOrCreate(
                ['key' => "social.{$platform}"],
                [
                    'name' => ucfirst($platform),
                    'value' => $value,
                    'description' => ucfirst($platform) . ($platform === 'whatsapp' ? ' phone number' : ' profile URL'),
                    'is_active' => $isActive,
                ]
            );

            // Update is_active if already exists
            if ($data->wasRecentlyCreated === false) {
                $data->update(['is_active' => $isActive]);
            }
        }

        return redirect()->route('dashboard.social-media.index')
            ->with('success', __('Social media settings updated successfully'));
    }
}
