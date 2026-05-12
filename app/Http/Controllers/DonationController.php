<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Campaign;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    // ✅ PUBLIC donation form
    public function publicForm()
    {
        $campaigns = Campaign::all();
        return view('donation', compact('campaigns'));
    }

    // ✅ PUBLIC store
    public function publicStore(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email',
            'amount'      => 'required|numeric|min:1',
            'campaign_id' => 'required|exists:campaigns,id',
        ]);

        Donation::create([
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'amount'         => $request->amount,
            'campaign_id'    => $request->campaign_id,
            'message'        => $request->message,
            'payment_method' => 'cash',
            'status'         => 'pending',
            'user_id'        => auth()->id() ?? null,
        ]);

        return redirect()->route('donation')
            ->with('success', 'Thank you! Your donation was submitted successfully.');
    }

    // ADMIN
    public function index()
    {
        $donations = Donation::with('campaign')->latest()->get();
        return view('donations.index', compact('donations'));
    }

    public function create()
    {
        $campaigns = Campaign::all();
        return view('donations.create', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email',
            'amount'      => 'required|numeric|min:1',
            'campaign_id' => 'required|exists:campaigns,id',
        ]);

        Donation::create($request->only([
            'first_name', 'last_name', 'email',
            'amount', 'campaign_id'
        ]));

        return redirect()->route('donations.index')
            ->with('success', 'Donation submitted successfully');
    }

    public function show($id)
    {
        $donation = Donation::with('campaign')->findOrFail($id);
        return view('donations.show', compact('donation'));
    }

    public function edit($id)
    {
        $donation  = Donation::findOrFail($id);
        $campaigns = Campaign::all();
        return view('donations.edit', compact('donation', 'campaigns'));
    }

    public function update(Request $request, $id)
    {
        $donation = Donation::findOrFail($id);

        $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email',
            'amount'      => 'required|numeric|min:1',
            'campaign_id' => 'required|exists:campaigns,id',
        ]);

        $donation->update($request->only([
            'first_name', 'last_name', 'email',
            'amount', 'campaign_id'
        ]));

        return redirect()->route('donations.index')
            ->with('success', 'Donation updated successfully');
    }

    public function destroy($id)
    {
        Donation::findOrFail($id)->delete();
        return redirect()->route('donations.index')
            ->with('success', 'Donation deleted');
    }
}