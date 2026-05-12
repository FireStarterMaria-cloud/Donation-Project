@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Donation Details</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('donations.index') }}" class="text-dark">Donations</a></li>
                    <li class="breadcrumb-item text-secondary active">Details</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="text-secondary mb-0">Donation #{{ $donation->id }}</h3>
                    <span class="badge fs-6" style="background:{{ $donation->status == 'pending' ? '#e6a817' : '#0d6e56' }}">
                        {{ $donation->status ?? 'pending' }}
                    </span>
                </div>
                <hr class="mb-4">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">First Name</label>
                        <p class="fs-5">{{ $donation->first_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Last Name</label>
                        <p class="fs-5">{{ $donation->last_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Email</label>
                        <p class="fs-5">{{ $donation->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Phone</label>
                        <p class="fs-5">{{ $donation->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Amount</label>
                        <p class="fs-5 fw-bold" style="color:#0d6e56">${{ $donation->amount }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Campaign</label>
                        <p class="fs-5">{{ $donation->campaign->title ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Payment Method</label>
                        <p class="fs-5">{{ $donation->payment_method ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Date</label>
                        <p class="fs-5">{{ $donation->created_at->format('M d, Y') }}</p>
                    </div>
                    @if($donation->message)
                    <div class="col-12">
                        <label class="form-label fw-semibold text-muted">Message</label>
                        <p class="fs-5">{{ $donation->message }}</p>
                    </div>
                    @endif
                </div>

                <hr class="mt-4">
                <div class="d-flex gap-2">
                    <a href="{{ route('donations.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fa fa-arrow-left me-2"></i> Back
                    </a>
                    <form action="{{ route('donations.destroy', $donation->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            onclick="return confirm('Delete this donation?')"
                            class="btn btn-danger px-4">
                            <i class="fa fa-trash me-2"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection