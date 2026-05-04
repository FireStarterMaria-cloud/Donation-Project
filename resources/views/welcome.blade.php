@extends('layouts.website')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            
            <!-- Left Column: Dynamic Campaigns Loop -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                <h1 class="display-4 fw-bold mb-4" style="color: #1F2E2E;">
                    Give Hope,<br>Change Lives<br>Together
                </h1>

                <!-- Campaign Cards Loop -->
                <div class="row g-3 mt-2">
                    @if($campaigns->isEmpty())
                        <div class="col-12">
                            <p class="text-muted">No active campaigns found. Please run the seeder.</p>
                        </div>
                    @else
                        @foreach($campaigns as $campaign)
                            <div class="col-12 mb-3">
                                <div class="p-3 bg-light shadow-sm" style="border-radius: 8px;">
                                    <h5 class="fw-bold mb-1">{{ $campaign->title }}</h5>
                                    <p class="text-muted mb-2 small">{{ \Illuminate\Support\Str::limit($campaign->description, 80) }}</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted small">Target: <strong>Rs {{ number_format($campaign->target_amount) }}</strong></span>
                                        <a href="/campaign/{{ $campaign->id }}" class="btn btn-sm btn-outline-primary" style="color: #006666; border-color: #006666;">Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- Right Column: Donation Submission Form -->
            <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.5s">
                <div class="p-5 shadow-lg bg-white" style="border-radius: 8px;">
                    <h4 class="fw-bold mb-2">Quick Donate</h4>
                    <p class="text-muted mb-4 small">Select an amount to make an impact instantly</p>
                    
                    @if(session('success'))
                        <div class="alert alert-success border-0 mb-4" style="background-color: #F4F9F9; color: #006666;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('donations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="campaign_id" value="1"> 
                        
                        <div class="mb-3">
                            <input type="text" name="donor_name" class="form-control py-3" placeholder="Full Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control py-3" placeholder="Email Address" required>
                        </div>
                        <div class="mb-4">
                            <input type="number" name="amount" class="form-control py-3" placeholder="Amount (Rs)" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-3" style="background-color: #FF8B72 !important; border-color: #FF8B72 !important; color: #fff; font-weight: bold;">
                            <i class="fa fa-heart me-2"></i> Submit Donation
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
