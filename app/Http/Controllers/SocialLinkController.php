<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index()
    {
        $links = SocialLink::orderBy('order')->get();
        return view('dashboard.settings.social', compact('links'));
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $validated = $request->validate([
            'url' => 'nullable|string',
            'order' => 'required|integer',
            'is_visible' => 'boolean',
        ]);

        // Handle checkbox not being present in request if unchecked
        $validated['is_visible'] = $request->has('is_visible');

        $socialLink->update($validated);

        return redirect()->back()->with('success', 'Link updated successfully.');
    }

    public function toggle(SocialLink $socialLink)
    {
        $socialLink->update(['is_visible' => !$socialLink->is_visible]);
        return redirect()->back()->with('success', 'Visibility toggled.');
    }

    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'links' => 'required|array',
            'links.*.id' => 'required|exists:social_links,id',
            'links.*.url' => 'nullable|string',
            'links.*.order' => 'required|integer',
            'links.*.is_visible' => 'boolean',
        ]);

        foreach ($validated['links'] as $linkData) {
            $link = SocialLink::find($linkData['id']);

            // Handle checkbox boolean
            $isVisible = isset($linkData['is_visible']);

            $link->update([
                'url' => $linkData['url'],
                'order' => $linkData['order'],
                'is_visible' => $isVisible,
            ]);
        }

        return redirect()->back()->with('success', 'All links updated successfully.');
    }
}
