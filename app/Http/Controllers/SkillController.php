<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $query = Skill::orderBy('order');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $skills = $query->get();
        return view('dashboard.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('dashboard.skills.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:technical,soft',
            'icon' => 'nullable|string|max:255',
            'proficiency' => 'integer|min:0|max:100',
            'order' => 'integer',
        ]);

        Skill::create($request->all());

        return redirect()->route('dashboard.skills.index')->with('success', 'Skill created successfully.');
    }

    public function edit(Skill $skill)
    {
        return view('dashboard.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:technical,soft',
            'icon' => 'nullable|string|max:255',
            'proficiency' => 'integer|min:0|max:100',
            'order' => 'integer',
        ]);

        $skill->update($request->all());

        return redirect()->route('dashboard.skills.index')->with('success', 'Skill updated successfully.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return redirect()->route('dashboard.skills.index')->with('success', 'Skill deleted successfully.');
    }
}
