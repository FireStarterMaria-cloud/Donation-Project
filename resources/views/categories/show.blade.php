@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Category Details</h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-4">{{ $category->name }}</h3>
                <hr class="mb-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Name</label>
                    <p class="fs-5">{{ $category->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Slug</label>
                    <p class="fs-5"><span class="badge bg-secondary">{{ $category->slug }}</span></p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Created</label>
                    <p class="fs-5">{{ $category->created_at->format('M d, Y') }}</p>
                </div>
                <hr>
                <div class="d-flex gap-2">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fa fa-arrow-left me-2"></i> Back
                    </a>
                    <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning px-4">
                        <i class="fa fa-edit me-2"></i> Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection