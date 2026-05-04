<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        // Fetch the 3 most recent active campaigns
        $campaigns = Campaign::latest()->take(3)->get();

        // Send campaigns data to the welcome view
        return view('welcome', compact('campaigns'));
    }
}

