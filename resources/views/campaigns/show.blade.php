@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Campaign Details</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('campaigns.public') }}" class="text-dark">Campaigns</a></li>
                    <li class="breadcrumb-item text-secondary active">Details</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">

                @if($campaign->image)
                <img src="{{ asset('img/campaigns/' . $campaign->image) }}"
                    class="img-fluid w-100 mb-4 rounded" style="max-height:300px; object-fit:cover;">
                @endif

                <h3 class="text-secondary mb-4">{{ $campaign->title }}</h3>
                <hr class="mb-4">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Goal Amount</label>
                        <p class="fs-5 fw-bold" style="color:#0d6e56">${{ number_format($campaign->target_amount ?? $campaign->goal_amount) }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Status</label>
                        <p class="fs-5">
                            <span class="badge" style="background:#0d6e56; font-size:14px;">
                                {{ $campaign->status ?? 'active' }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">End Date</label>
                        <p class="fs-5">{{ $campaign->end_date ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Created</label>
                        <p class="fs-5">{{ $campaign->created_at->format('M d, Y') }}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-muted">Description</label>
                        <p class="fs-5">{{ $campaign->description ?? '-' }}</p>
                    </div>
                </div>

                <hr class="mt-4">
                <div class="d-flex gap-2">
                    <a href="{{ route('campaigns.public') }}" class="btn btn-outline-secondary px-4">
                        <i class="fa fa-arrow-left me-2"></i> Back
                    </a>
                    <a href="{{ route('campaigns.edit', $campaign->id) }}" class="btn btn-warning px-4">
                        <i class="fa fa-edit me-2"></i> Edit
                    </a>
                    <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete?')" class="btn btn-danger px-4">
                            <i class="fa fa-trash me-2"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection