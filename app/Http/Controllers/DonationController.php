<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DonationController extends Controller
{
     public function store(Request $request)
    {
        // Validate incoming donation data
        $validated = $request->validate([
            'campaign_id' => 'required|integer',
            'donor_name'  => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'amount'      => 'required|numeric|min:10',
        ]);

        // Save record into your database
        Donation::create($validated);

        // Send a success message back to the page
        return redirect()->back()->with('success', 'Thank you! Your donation was successful.');
    }
}

