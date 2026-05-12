@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Features</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Features</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <div class="rounded overflow-hidden">
                <div class="row g-0">
                    <div class="col-sm-6">
                        <div class="text-center bg-primary py-5 px-4 h-100">
                            <i class="fa fa-users fa-3x text-secondary mb-3"></i>
                            <h1 class="display-5 mb-0">500</h1>
                            <span class="text-dark">Team Members</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-center bg-secondary py-5 px-4 h-100">
                            <i class="fa fa-award fa-3x text-primary mb-3"></i>
                            <h1 class="display-5 text-white mb-0">70</h1>
                            <span class="text-white">Award Winning</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-center bg-secondary py-5 px-4 h-100">
                            <i class="fa fa-list-check fa-3x text-primary mb-3"></i>
                            <h1 class="display-5 text-white mb-0">3000</h1>
                            <span class="text-white">Total Projects</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-center bg-primary py-5 px-4 h-100">
                            <i class="fa fa-comments fa-3x text-secondary mb-3"></i>
                            <h1 class="display-5 mb-0">7000</h1>
                            <span class="text-dark">Client's Review</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <h1 class="display-6 mb-4">Few Reasons Why People Choosing Us!</h1>
            <p class="mb-4">We believe in creating opportunities and empowering communities through education, healthcare, and sustainable development.</p>
            <p class="text-dark"><i class="fa fa-check text-primary me-2"></i>Quality Services</p>
            <p class="text-dark"><i class="fa fa-check text-primary me-2"></i>Dedicated Team</p>
            <p class="text-dark"><i class="fa fa-check text-primary me-2"></i>Community Impact</p>
            <a href="{{ route('donation') }}" class="btn btn-primary py-3 px-4 mt-3">Donate Now</a>
        </div>
    </div>
</div>

@endsection