<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function home()
    {
        $campaigns = Campaign::latest()->get();
        return view('welcome', compact('campaigns'));
    }

    public function index()
    {
        $campaigns = Campaign::latest()->get();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('campaigns.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'target_amount' => 'required|numeric|min:1',
            'image'         => 'nullable|image|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img/campaigns'), $imageName);
        }

        Campaign::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'target_amount' => $request->target_amount,
            'user_id'       => auth()->id(),
            'image'         => $imageName,
        ]);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign created successfully!');
    }

    public function show($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaigns.show', compact('campaign'));
    }

    public function edit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'target_amount' => 'required|numeric|min:1',
            'image'         => 'nullable|image|max:2048',
        ]);

        $imageName = $campaign->image;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img/campaigns'), $imageName);
        }

        $campaign->update([
            'title'         => $request->title,
            'description'   => $request->description,
            'target_amount' => $request->target_amount,
            'image'         => $imageName,
        ]);

        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign updated successfully!');
    }

    public function destroy($id)
    {
        Campaign::findOrFail($id)->delete();
        return redirect()->route('campaigns.index')
            ->with('success', 'Campaign deleted successfully!');
    }
    // Public campaigns page with pictures
public function publicCampaigns()
{
    $campaigns = Campaign::latest()->get();
    return view('campaigns.public', compact('campaigns'));
}
}