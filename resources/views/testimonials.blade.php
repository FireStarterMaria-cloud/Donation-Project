@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Testimonials</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Testimonials</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="bg-light p-4 rounded" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <div class="mb-2">
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                </div>
                <p>"Education is the foundation of change. By funding schools and scholarships, we help children unlock their potential."</p>
                <div class="d-flex align-items-center mt-3">
                    <img class="img-fluid rounded-circle me-3" src="{{ asset('img/testimonial-1.jpg') }}" style="width:50px; height:50px; object-fit:cover;" alt="">
                    <div>
                        <h6 class="mb-0">Alexander Bell</h6>
                        <small class="text-muted">CEO, Founder</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="bg-light p-4 rounded" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <div class="mb-2">
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                </div>
                <p>"Every hand extended in kindness brings us closer to a world free from suffering."</p>
                <div class="d-flex align-items-center mt-3">
                    <img class="img-fluid rounded-circle me-3" src="{{ asset('img/testimonial-2.jpg') }}" style="width:50px; height:50px; object-fit:cover;" alt="">
                    <div>
                        <h6 class="mb-0">Donald Pakura</h6>
                        <small class="text-muted">Project Manager</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="bg-light p-4 rounded" style="box-shadow:0 4px 20px rgba(0,0,0,0.08);">
                <div class="mb-2">
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                    <i class="fa fa-star text-primary"></i>
                </div>
                <p>"Love and compassion have the power to heal. Through donations we spread kindness to families in need."</p>
                <div class="d-flex align-items-center mt-3">
                    <img class="img-fluid rounded-circle me-3" src="{{ asset('img/testimonial-3.jpg') }}" style="width:50px; height:50px; object-fit:cover;" alt="">
                    <div>
                        <h6 class="mb-0">Boris Johnson</h6>
                        <small class="text-muted">Volunteer</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection