@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            @role('admin')
                <h1 class="display-4 text-dark text-uppercase mb-3">Admin Dashboard</h1>
            @else
                <h1 class="display-4 text-dark text-uppercase mb-3">My Dashboard</h1>
            @endrole
            <p class="text-dark fs-5">Welcome, {{ auth()->user()->name }}!</p>
        </div>
    </div>
</div>

<div class="container py-5">

    {{-- User Info Bar --}}
    <div class="d-flex justify-content-between align-items-center mb-4 bg-light p-4 rounded"
        style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        <div class="d-flex align-items-center gap-3">
            <div style="width:50px; height:50px; border-radius:50%; background:#0d6e56; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; font-size:20px;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <h5 class="mb-0">{{ auth()->user()->name }}</h5>
                <small class="text-muted">{{ auth()->user()->email }}</small>
                <span class="badge ms-2" style="background:#0d6e56;">
                    {{ auth()->user()->getRoleNames()->first() ?? 'user' }}
                </span>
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

    @role('admin')
    {{-- ===================== ADMIN CONTENT ===================== --}}

        {{-- Gender Statistics --}}
        <div class="row g-4 mb-5">
            <div class="col-12">
                <div class="bg-light rounded p-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                    <h5 class="mb-4 fw-bold" style="color:#0d3d2e;">
                        <i class="fa fa-users me-2"></i> User Demographics
                    </h5>
                    @php
                        $totalUsers    = \App\Models\User::count();
                        $femaleCount   = \App\Models\User::where('gender', 'female')->count();
                        $maleCount     = \App\Models\User::where('gender', 'male')->count();
                        $otherCount    = $totalUsers - $femaleCount - $maleCount;
                        $femalePercent = $totalUsers > 0 ? round(($femaleCount / $totalUsers) * 100) : 0;
                        $malePercent   = $totalUsers > 0 ? round(($maleCount / $totalUsers) * 100) : 0;
                        $otherPercent  = $totalUsers > 0 ? round(($otherCount / $totalUsers) * 100) : 0;
                    @endphp

                    <div class="row g-3">
                        {{-- Women --}}
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 mb-1">
                                <div style="width:36px; height:36px; border-radius:50%; background:#ff6b9d; color:#fff; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0;">
                                    <i class="fa fa-venus"></i>
                                </div>
                                <span class="fw-bold" style="min-width:60px;">Women</span>
                                <div class="progress flex-grow-1" style="height:14px; border-radius:10px;">
                                    <div class="progress-bar" role="progressbar"
                                        style="width:{{ $femalePercent }}%; background:linear-gradient(90deg, #ff6b9d, #ff4081); border-radius:10px;">
                                    </div>
                                </div>
                                <span class="fw-bold ms-2" style="color:#ff6b9d; min-width:45px;">{{ $femalePercent }}%</span>
                                <small class="text-muted" style="min-width:55px;">{{ $femaleCount }} users</small>
                            </div>
                        </div>
                        {{-- Men --}}
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 mb-1">
                                <div style="width:36px; height:36px; border-radius:50%; background:#4a90e2; color:#fff; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0;">
                                    <i class="fa fa-mars"></i>
                                </div>
                                <span class="fw-bold" style="min-width:60px;">Men</span>
                                <div class="progress flex-grow-1" style="height:14px; border-radius:10px;">
                                    <div class="progress-bar" role="progressbar"
                                        style="width:{{ $malePercent }}%; background:linear-gradient(90deg, #4a90e2, #1565c0); border-radius:10px;">
                                    </div>
                                </div>
                                <span class="fw-bold ms-2" style="color:#4a90e2; min-width:45px;">{{ $malePercent }}%</span>
                                <small class="text-muted" style="min-width:55px;">{{ $maleCount }} users</small>
                            </div>
                        </div>
                        {{-- Other --}}
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 mb-1">
                                <div style="width:36px; height:36px; border-radius:50%; background:#e6a817; color:#fff; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0;">
                                    <i class="fa fa-user"></i>
                                </div>
                                <span class="fw-bold" style="min-width:60px;">Other</span>
                                <div class="progress flex-grow-1" style="height:14px; border-radius:10px;">
                                    <div class="progress-bar" role="progressbar"
                                        style="width:{{ $otherPercent }}%; background:linear-gradient(90deg, #e6a817, #c8820a); border-radius:10px;">
                                    </div>
                                </div>
                                <span class="fw-bold ms-2" style="color:#e6a817; min-width:45px;">{{ $otherPercent }}%</span>
                                <small class="text-muted" style="min-width:55px;">{{ $otherCount }} users</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top d-flex align-items-center gap-2">
                        <div style="width:36px; height:36px; border-radius:50%; background:#0d6e56; color:#fff; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:700;">
                            {{ $totalUsers }}
                        </div>
                        <small class="text-muted">Total registered users</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Admin Cards --}}
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-bullhorn fa-3x text-primary mb-3"></i>
                    <h4>Campaigns</h4>
                    <p class="text-muted">Manage all donation campaigns</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('campaigns.public') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                        <a href="{{ route('campaigns.create') }}" class="btn btn-outline-primary"><i class="fa fa-plus me-1"></i> Add New</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-tags fa-3x text-primary mb-3"></i>
                    <h4>Categories</h4>
                    <p class="text-muted">Manage donation categories</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('categories.index') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                        <a href="{{ route('categories.create') }}" class="btn btn-outline-primary"><i class="fa fa-plus me-1"></i> Add New</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-hand-holding-heart fa-3x text-primary mb-3"></i>
                    <h4>Donations</h4>
                    <p class="text-muted">View all received donations</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('donations.index') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-building fa-3x text-primary mb-3"></i>
                    <h4>Organizations</h4>
                    <p class="text-muted">Manage organizations</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('organizations.index') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                        <a href="{{ route('organizations.create') }}" class="btn btn-outline-primary"><i class="fa fa-plus me-1"></i> Add New</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-envelope fa-3x text-primary mb-3"></i>
                    <h4>Subscriptions</h4>
                    <p class="text-muted">View all subscriptions</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('subscriptions.index') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-users fa-3x text-primary mb-3"></i>
                    <h4>Users</h4>
                    <p class="text-muted">Manage registered users</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('users.index') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-credit-card fa-3x text-primary mb-3"></i>
                    <h4>Payment Details</h4>
                    <p class="text-muted">View all payment records</p>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('payment-details.index') }}" class="btn btn-primary"><i class="fa fa-list me-1"></i> View All</a>
                    </div>
                </div>
            </div>
        </div>

    @else
    {{-- ===================== DONOR CONTENT ===================== --}}

        <div class="row g-4">
            {{-- Welcome Card --}}
            <div class="col-12">
                <div class="bg-light rounded p-4 text-center" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-heart fa-3x mb-3" style="color:#0d6e56;"></i>
                    <h4>Thank you for being part of Altruvo!</h4>
                    <p class="text-muted">Your generosity helps change lives every day.</p>
                    <a href="{{ route('donation') }}" class="btn btn-primary btn-lg mt-2">
                        <i class="fa fa-hand-holding-heart me-2"></i> Donate Now
                    </a>
                </div>
            </div>

            {{-- View Campaigns --}}
            <div class="col-md-6">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-bullhorn fa-3x text-primary mb-3"></i>
                    <h4>Campaigns</h4>
                    <p class="text-muted">Browse all active charity campaigns</p>
                    <a href="{{ route('campaigns.public') }}" class="btn btn-primary">
                        <i class="fa fa-list me-1"></i> View Campaigns
                    </a>
                </div>
            </div>

            {{-- Profile --}}
            <div class="col-md-6">
                <div class="bg-light rounded p-4 text-center h-100" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                    <i class="fa fa-user fa-3x text-primary mb-3"></i>
                    <h4>My Profile</h4>
                    <p class="text-muted">Update your personal information</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                        <i class="fa fa-edit me-1"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>

    @endrole

</div>

@endsection