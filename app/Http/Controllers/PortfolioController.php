<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Message;
use App\Models\SocialLink;

class PortfolioController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->all();
        // Default settings if not in DB
        $settings = array_merge([
            'hero_visible' => '1',
            'about_visible' => '1',
            'skills_visible' => '1',
            'projects_visible' => '1',
            'contact_visible' => '1',
        ], $settings);

        $projects = Project::where('is_visible', true)
            ->orderBy('order', 'asc')
            ->get();

        $socialLinksCollection = SocialLink::where('is_visible', true)
            ->orderBy('order', 'asc')
            ->get();

        $socialLinks = $socialLinksCollection->pluck('url', 'platform')->mapWithKeys(function ($url, $platform) {
            return [strtolower($platform) => $url];
        })->toArray();

        // Ensure default keys exist
        $socialLinks = array_merge([
            'github' => null,
            'linkedin' => null,
            'email' => null,
        ], $socialLinks);

        $certificates = \App\Models\Certificate::where('is_visible', true)->orderBy('order')->get();
        $socialLinks['certificates_count'] = $certificates->count();

        $sections = \App\Models\Section::where('is_visible', true)->orderBy('order')->get();
        $skills = \App\Models\Skill::where('is_visible', true)->orderBy('order')->get();

        return view('welcome', compact('projects', 'settings', 'socialLinks', 'socialLinksCollection', 'certificates', 'sections', 'skills'));
    }

    public function storeMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string',
            'phone' => 'required|string|max:255',
        ]);

        Message::create($validated);

        return redirect()->back()->with('success', 'Message sent successfully! I will get back to you soon via email or phone.');
    }
}
