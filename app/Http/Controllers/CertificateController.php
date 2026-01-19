<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = Certificate::orderBy('order');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('issuer', 'like', "%{$search}%");
            });
        }

        $certificates = $query->get();
        return view('dashboard.certificates.index', compact('certificates'));
    }

    public function create()
    {
        return view('dashboard.certificates.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'issuer' => 'required',
            'issue_date' => 'required|date',
            'credential_url' => 'nullable|url',
            'logo' => 'nullable|image',
            'order' => 'integer',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('certificates', 'public');
            $validated['logo'] = $path;
        }

        Certificate::create($validated);

        return redirect()->route('dashboard.certificates.index')->with('success', 'Certificate created.');
    }

    public function edit(Certificate $certificate)
    {
        return view('dashboard.certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $validated = $request->validate([
            'name' => 'required',
            'issuer' => 'required',
            'issue_date' => 'required|date',
            'credential_url' => 'nullable|url',
            'logo' => 'nullable|image',
            'order' => 'integer',
        ]);

        $validated['is_visible'] = $request->has('is_visible');

        if ($request->hasFile('logo')) {
            if ($certificate->logo) {
                Storage::disk('public')->delete($certificate->logo);
            }
            $path = $request->file('logo')->store('certificates', 'public');
            $validated['logo'] = $path;
        }

        $certificate->update($validated);

        return redirect()->route('dashboard.certificates.index')->with('success', 'Certificate updated.');
    }

    public function destroy(Certificate $certificate)
    {
        if ($certificate->logo) {
            Storage::disk('public')->delete($certificate->logo);
        }
        $certificate->delete();
        return redirect()->route('dashboard.certificates.index')->with('success', 'Certificate deleted.');
    }
}
