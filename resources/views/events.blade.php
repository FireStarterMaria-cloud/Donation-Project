@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Events</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Events</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="event-item h-100 p-4">
                <img class="img-fluid w-100 mb-4" src="{{ asset('img/event-1.jpg') }}" alt="">
                <h3>Education Program</h3>
                <p>Through your donations and volunteer work, we spread kindness and support to children.</p>
                <div class="bg-light p-4">
                    <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i>10:00 AM - 18:00 PM</p>
                    <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i>Jan 01 - Jan 10</p>
                    <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>123 Street, New York, USA</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="event-item h-100 p-4">
                <img class="img-fluid w-100 mb-4" src="{{ asset('img/event-2.jpg') }}" alt="">
                <h3>Awareness Program</h3>
                <p>Through your donations and volunteer work, we spread kindness and support to children.</p>
                <div class="bg-light p-4">
                    <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i>10:00 AM - 18:00 PM</p>
                    <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i>Jan 01 - Jan 10</p>
                    <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>123 Street, New York, USA</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="event-item h-100 p-4">
                <img class="img-fluid w-100 mb-4" src="{{ asset('img/event-3.jpg') }}" alt="">
                <h3>Health Care Program</h3>
                <p>Through your donations and volunteer work, we spread kindness and support to children.</p>
                <div class="bg-light p-4">
                    <p class="mb-1"><i class="fa fa-clock text-primary me-2"></i>10:00 AM - 18:00 PM</p>
                    <p class="mb-1"><i class="fa fa-calendar-alt text-primary me-2"></i>Jan 01 - Jan 10</p>
                    <p class="mb-0"><i class="fa fa-map-marker-alt text-primary me-2"></i>123 Street, New York, USA</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection