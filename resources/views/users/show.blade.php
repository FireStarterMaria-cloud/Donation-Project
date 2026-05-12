@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">User Details</h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="text-center mb-4">
                    <div style="width:80px; height:80px; border-radius:50%; background:#0d6e56; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:32px; margin:0 auto 1rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h3 class="text-secondary">{{ $user->name }}</h3>
                </div>
                <hr class="mb-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Full Name</label>
                    <p class="fs-5">{{ $user->name }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Email</label>
                    <p class="fs-5">{{ $user->email }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Role</label>
                    <p class="fs-5">
                        <span class="badge" style="background:#0d6e56; font-size:14px;">
                            {{ $user->role ?? 'user' }}
                        </span>
                    </p>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-muted">Joined</label>
                    <p class="fs-5">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
                <hr>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">
                    <i class="fa fa-arrow-left me-2"></i> Back
                </a>
            </div>
        </div>
    </div>
</div>

@endsection