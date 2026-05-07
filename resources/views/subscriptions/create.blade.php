@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Subscribe</h1>
            <p class="text-dark fs-5">Stay updated with our latest campaigns.</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Subscribe</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            @if(session('success'))
            <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
            @endif

            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-1">Join Our Community</h3>
                <p class="text-muted mb-4">Subscribe to get notified about new campaigns.</p>
                <hr class="mb-4">

                <form action="{{ route('subscriptions.store') }}" method="POST">
                    @csrf

                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control form-control-lg"
                            placeholder="john@example.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Campaign <span class="text-danger">*</span></label>
                        <select name="campaign_id" class="form-select form-select-lg" required>
                            <option value="" disabled selected>Select a campaign</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" {{ old('campaign_id') == $campaign->id ? 'selected' : '' }}>
                                    {{ $campaign->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Subscription Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select form-select-lg" required>
                            <option value="" disabled selected>Select type</option>
                            <option value="newsletter" {{ old('type') == 'newsletter' ? 'selected' : '' }}>Newsletter</option>
                            <option value="updates" {{ old('type') == 'updates' ? 'selected' : '' }}>Campaign Updates</option>
                            <option value="both" {{ old('type') == 'both' ? 'selected' : '' }}>Both</option>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fa fa-envelope me-2"></i> Subscribe Now
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection