@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Admin Dashboard</h1>
            <p class="text-dark fs-5">Welcome, {{ auth()->user()->name }}!</p>
        </div>
    </div>
</div>

<div class="container py-5">

    @if(session('success'))
    <div class="alert alert-success mb-4">✅ {{ session('success') }}</div>
    @endif

    {{-- User Info + Logout Bar --}}
    <div class="d-flex justify-content-between align-items-center mb-5 bg-light p-4 rounded"
        style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div class="d-flex align-items-center gap-3">
            <div style="width:50px; height:50px; border-radius:50%; background:#0d6e56; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:20px;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <h5 class="mb-0">{{ auth()->user()->name }}</h5>
                <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                <i class="fa fa-user me-2"></i> Profile
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="fa fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Dashboard Cards --}}
    <div class="row g-4">

        {{-- Campaigns --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-bullhorn fa-3x text-primary mb-3"></i>
                <h4>Campaigns</h4>
                <p class="text-muted">Manage all donation campaigns</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('campaigns.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                    <a href="{{ route('campaigns.create') }}" class="btn btn-outline-primary">
                        <i class="fa fa-plus me-1"></i> Add New
                    </a>
                </div>
            </div>
        </div>

        {{-- Categories --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-tags fa-3x text-primary mb-3"></i>
                <h4>Categories</h4>
                <p class="text-muted">Manage donation categories</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('categories.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                    <a href="{{ route('categories.create') }}" class="btn btn-outline-primary">
                        <i class="fa fa-plus me-1"></i> Add New
                    </a>
                </div>
            </div>
        </div>

        {{-- Donations --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-hand-holding-heart fa-3x text-primary mb-3"></i>
                <h4>Donations</h4>
                <p class="text-muted">View all received donations</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('donations.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                </div>
            </div>
        </div>

        {{-- Organizations --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-building fa-3x text-primary mb-3"></i>
                <h4>Organizations</h4>
                <p class="text-muted">Manage organizations</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('organizations.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                    <a href="{{ route('organizations.create') }}" class="btn btn-outline-primary">
                        <i class="fa fa-plus me-1"></i> Add New
                    </a>
                </div>
            </div>
        </div>

        {{-- Subscriptions --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-envelope fa-3x text-primary mb-3"></i>
                <h4>Subscriptions</h4>
                <p class="text-muted">View all subscriptions</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                    <a href="{{ route('subscriptions.create') }}" class="btn btn-outline-primary">
                        <i class="fa fa-plus me-1"></i> Add New
                    </a>
                </div>
            </div>
        </div>

        {{-- Users --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-users fa-3x text-primary mb-3"></i>
                <h4>Users</h4>
                <p class="text-muted">Manage registered users</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('users.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                </div>
            </div>
        </div>

        {{-- Payment Details --}}
        <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <i class="fa fa-credit-card fa-3x text-primary mb-3"></i>
                <h4>Payment Details</h4>
                <p class="text-muted">View all payment records</p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('payment-details.index') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View All
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection