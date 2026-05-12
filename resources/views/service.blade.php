@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Our Services</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Service</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="service-item h-100 p-4">
                <div class="btn-square bg-light mb-4">
                    <i class="fa fa-droplet fa-2x text-secondary"></i>
                </div>
                <h3>Pure Water</h3>
                <p>We're creating programs that address urgent needs while fostering long-term solutions.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="service-item h-100 p-4">
                <div class="btn-square bg-light mb-4">
                    <i class="fa fa-hospital fa-2x text-secondary"></i>
                </div>
                <h3>Health Care</h3>
                <p>We're creating programs that address urgent needs while fostering long-term solutions.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="service-item h-100 p-4">
                <div class="btn-square bg-light mb-4">
                    <i class="fa fa-hands-holding-child fa-2x text-secondary"></i>
                </div>
                <h3>Social Care</h3>
                <p>We're creating programs that address urgent needs while fostering long-term solutions.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="service-item h-100 p-4">
                <div class="btn-square bg-light mb-4">
                    <i class="fa fa-bowl-food fa-2x text-secondary"></i>
                </div>
                <h3>Healthy Food</h3>
                <p>We're creating programs that address urgent needs while fostering long-term solutions.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="service-item h-100 p-4">
                <div class="btn-square bg-light mb-4">
                    <i class="fa fa-school-flag fa-2x text-secondary"></i>
                </div>
                <h3>Primary Education</h3>
                <p>We're creating programs that address urgent needs while fostering long-term solutions.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="service-item h-100 p-4">
                <div class="btn-square bg-light mb-4">
                    <i class="fa fa-home fa-2x text-secondary"></i>
                </div>
                <h3>Residence</h3>
                <p>We're creating programs that address urgent needs while fostering long-term solutions.</p>
            </div>
        </div>
    </div>
</div>

@endsection