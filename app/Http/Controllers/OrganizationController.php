<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    // Display Organizations
    public function index()
    {
        $organizations = Organization::latest()->get();

        return view('organizations.index', compact('organizations'));
    }

    // Store Organization
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'acronym' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
        ]);

        Organization::create($request->only([
            'name',
            'acronym',
            'description',
            'category',
        ]));

        return redirect()->route('organizations.index')
            ->with('success', 'Organization added successfully!');
    }

    // Update Organization
    public function update(Request $request, Organization $organization)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'acronym' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $organization->update($request->only([
            'name',
            'acronym',
            'description',
            'category',
            'status',
        ]));

        return redirect()->route('organizations.index')
            ->with('success', 'Organization updated successfully!');
    }

    // Delete Organization
    public function destroy(Organization $organization)
    {
        $organization->delete();

        return redirect()->route('organizations.index')
            ->with('success', 'Organization deleted successfully!');
    }
}