@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Organization Details</h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-4">{{ $organization->name }}</h3>
                <hr class="mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Name</label>
                        <p class="fs-5">{{ $organization->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Email</label>
                        <p class="fs-5">{{ $organization->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Phone</label>
                        <p class="fs-5">{{ $organization->phone ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">Website</label>
                        <p class="fs-5">{{ $organization->website ?? '-' }}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-muted">Address</label>
                        <p class="fs-5">{{ $organization->address ?? '-' }}</p>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-muted">Description</label>
                        <p class="fs-5">{{ $organization->description ?? '-' }}</p>
                    </div>
                </div>
                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('organizations.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fa fa-arrow-left me-2"></i> Back
                    </a>
                    <a href="{{ route('organizations.edit', $organization->id) }}" class="btn btn-warning px-4">
                        <i class="fa fa-edit me-2"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection