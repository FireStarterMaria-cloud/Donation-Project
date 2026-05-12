@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Contact Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Contact</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-6">
            <h2 class="mb-4">Get In Touch</h2>
            <p class="mb-4">We would love to hear from you. Fill in the form and we will get back to you shortly.</p>
            <div class="d-flex mb-3">
                <div class="flex-shrink-0 btn-square bg-primary me-3">
                    <i class="fa fa-map-marker-alt text-dark"></i>
                </div>
                <div>
                    <h6>Address</h6>
                    <p class="mb-0">123 Street, New York, USA</p>
                </div>
            </div>
            <div class="d-flex mb-3">
                <div class="flex-shrink-0 btn-square bg-primary me-3">
                    <i class="fa fa-phone-alt text-dark"></i>
                </div>
                <div>
                    <h6>Phone</h6>
                    <p class="mb-0">+012 345 6789</p>
                </div>
            </div>
            <div class="d-flex">
                <div class="flex-shrink-0 btn-square bg-primary me-3">
                    <i class="fa fa-envelope text-dark"></i>
                </div>
                <div>
                    <h6>Email</h6>
                    <p class="mb-0">info@domain.com</p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-4">Send Message</h3>
                <div class="mb-3">
                    <input type="text" class="form-control form-control-lg" placeholder="Your Name">
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control form-control-lg" placeholder="Your Email">
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control form-control-lg" placeholder="Subject">
                </div>
                <div class="mb-4">
                    <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary btn-lg py-3">
                        <i class="fa fa-paper-plane me-2"></i> Send Message
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection