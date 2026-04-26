<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(Request $request): View
    {
        $companies = $request->user()
            ->companies()
            ->withCount('reviews')
            ->latest()
            ->get();

        return view('companies.index', compact('companies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Company::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tone_of_voice' => ['required', 'string', 'max:255'],
            'auto_reply_enabled' => ['nullable', 'boolean'],
        ]);

        $request->user()->companies()->create([
            'name' => $validated['name'],
            'tone_of_voice' => $validated['tone_of_voice'],
            'auto_reply_enabled' => (bool) ($validated['auto_reply_enabled'] ?? false),
        ]);

        return back()->with('success', 'Company added successfully.');
    }
}
