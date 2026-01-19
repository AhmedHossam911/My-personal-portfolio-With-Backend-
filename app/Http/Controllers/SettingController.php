<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('dashboard.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Toggle keys (boolean-like)
        $toggleKeys = ['hero_visible', 'about_visible', 'skills_visible', 'projects_visible', 'contact_visible'];

        foreach ($toggleKeys as $key) {
            $value = $request->has($key) ? '1' : '0';
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // Text keys (content & social links)
        $textKeys = [
            // Social
            'facebook',
            'instagram',
            'linkedin',
            'github',
            'phone',
            'whatsapp',
            'telegram',
            'youtube',
            'email',

            // Hero
            'hero_greeting',
            'hero_title',
            'hero_subtitle',

            // About
            'about_title',
            'about_role',
            'about_education',
            'about_text',

            // Section Titles
            'skills_title',
            'skills_subtitle',
            'projects_title',
            'certificates_title',
            'contact_title',
            'contact_subtitle'
        ];

        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $value = $request->input($key);

                // Update Settings Table
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);

                // Sync with SocialLink Table for social keys
                if (in_array($key, ['facebook', 'instagram', 'linkedin', 'github', 'phone', 'whatsapp', 'telegram', 'youtube', 'email'])) {
                    // Update URL if the social link exists, otherwise user must create it in Social Manager for the icon
                    SocialLink::where('platform', 'LIKE', $key)->update(['url' => $value]);

                    // Note: If 'phone' or 'email', the platform name in DB might be 'Phone' or 'Email'. 
                    // The LIKE operator helps case-insensitivity in some DBs, strictly we should match logic.
                    // Let's also try strict Match with ucfirst
                    SocialLink::where('platform', ucfirst($key))->update(['url' => $value]);
                }
            }
        }

        // Handle Profile Image Upload
        if ($request->hasFile('profile_image')) {
            $request->validate(['profile_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048']);
            $path = $request->file('profile_image')->store('profile', 'public');
            Setting::updateOrCreate(['key' => 'profile_image'], ['value' => $path]);
        }

        // Handle Hero Image Upload
        if ($request->hasFile('hero_image')) {
            $request->validate(['hero_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048']);
            $path = $request->file('hero_image')->store('hero', 'public');
            Setting::updateOrCreate(['key' => 'hero_image'], ['value' => $path]);
        }

        // Handle CV Upload
        if ($request->hasFile('cv_file')) {
            $request->validate(['cv_file' => 'mimes:pdf|max:5120']); // Max 5MB, PDF only
            $path = $request->file('cv_file')->store('cv', 'public');
            Setting::updateOrCreate(['key' => 'cv_file'], ['value' => $path]);
        }

        return redirect()->back()->with('success', 'Settings updated.');
    }
}
