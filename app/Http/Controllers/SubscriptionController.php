<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\Campaign;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    // Admin - view all subscriptions
    public function index()
    {
        $subscriptions = Subscription::with(['user', 'campaign'])->latest()->get();
        return view('subscriptions.index', compact('subscriptions'));
    }

    // Public - show subscription form
    public function create()
    {
        $campaigns = Campaign::all();
        return view('subscriptions.create', compact('campaigns'));
    }

    // Public - save subscription
    public function store(Request $request)
    {
        $request->validate([
            'email'       => 'required|email',
            'campaign_id' => 'required|exists:campaigns,id',
            'type'        => 'required|string',
        ]);

        Subscription::create([
            'email'       => $request->email,
            'campaign_id' => $request->campaign_id,
            'type'        => $request->type,
            'user_id'     => auth()->id() ?? null,
            'is_active'   => true,
        ]);

        return redirect()->route('subscriptions.create')
            ->with('success', 'You have successfully subscribed!');
    }

    // Admin - delete subscription
    public function destroy($id)
    {
        Subscription::findOrFail($id)->delete();
        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted!');
    }
    public function show($id)
{
    $subscription = Subscription::with('campaign')->findOrFail($id);
    return view('subscriptions.show', compact('subscription'));
}
}