<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::latest()->get();
        return view('organizations.index', compact('organizations'));
    }

    public function create()
    {
        return view('organizations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'website'     => 'nullable|url',
        ]);

        Organization::create($request->only('name', 'description', 'website'));

        return redirect()->route('organizations.index')
            ->with('success', 'Organization created successfully!');
    }

    public function edit($id)
    {
        $organization = Organization::findOrFail($id);
        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);

        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'website'     => 'nullable|url',
        ]);

        $organization->update($request->only('name', 'description', 'website'));

        return redirect()->route('organizations.index')
            ->with('success', 'Organization updated successfully!');
    }

    public function destroy($id)
    {
        Organization::findOrFail($id)->delete();
        return redirect()->route('organizations.index')
            ->with('success', 'Organization deleted!');
    }
    public function show($id)
{
    $organization = Organization::findOrFail($id);
    return view('organizations.show', compact('organization'));
}
}