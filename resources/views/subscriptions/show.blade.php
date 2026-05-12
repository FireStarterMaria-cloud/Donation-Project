@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Subscription Details</h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-4">Subscription #{{ $subscription->id }}</h3>
                <hr class="mb-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Email</label>
                    <p class="fs-5">{{ $subscription->email ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Campaign</label>
                    <p class="fs-5">{{ $subscription->campaign->title ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Type</label>
                    <p class="fs-5">{{ $subscription->type ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Status</label>
                    <p class="fs-5">
                        <span class="badge" style="background:{{ $subscription->is_active ? '#0d6e56' : '#dc3545' }}; font-size:14px;">
                            {{ $subscription->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Date</label>
                    <p class="fs-5">{{ $subscription->created_at->format('M d, Y') }}</p>
                </div>
                <hr>
                <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

@endsection