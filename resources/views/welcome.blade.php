@extends('layouts.app-layout')

@section('content')

{{-- Hero/Carousel Section --}}
<div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
    <div class="owl-carousel header-carousel py-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="carousel-text">
                        <h1 class="display-1 text-uppercase mb-3">Together for a Better Tomorrow</h1>
                        <p class="fs-5 mb-5">We believe in creating opportunities and empowering communities through education, healthcare, and sustainable development.</p>
                        <div class="d-flex">
                            <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('donation') }}">Donate Now</a>
                            <a class="btn btn-secondary py-3 px-4" href="{{ route('subscriptions.create') }}">Join Us Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="carousel-img">
                        <img class="w-100" src="img/carousel-1.jpg" alt="Image">
                    </div>
                </div>
            </div>
        </div>
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="carousel-text">
                        <h1 class="display-1 text-uppercase mb-3">Together, We Can End Hunger</h1>
                        <p class="fs-5 mb-5">No one should go to bed hungry. Your support helps us bring smiles, hope, and a brighter future to those in need.</p>
                        <div class="d-flex mt-4">
                            @if(session('success'))
                            <div class="alert alert-success border-0 mb-4">
                                <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                            </div>
                            @endif
                            <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('donation') }}">Donate Now</a>
                            <a class="btn btn-secondary py-3 px-4" href="{{ route('subscriptions.create') }}">Join Us Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="carousel-img">
                        <img class="w-100" src="img/carousel-2.jpg" alt="Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- About Section --}}
<div class="container-fluid py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 wow fadeIn" data-wow-delay="0.2s">
                <div class="about-img">
                    <img class="img-fluid w-100" src="img/about.jpg" alt="Image">
                </div>
            </div>
            <div class="col-lg-6">
                <p class="section-title bg-white text-start text-primary pe-3">About Us</p>
                <h1 class="display-6 mb-4">Join Hands, Change the World</h1>
                <p class="mb-4">Every hand extended in kindness brings us closer to a world free from suffering.</p>
                <div class="row g-4 pt-2">
                    <div class="col-sm-6">
                        <div class="h-100">
                            <h3>Our Mission</h3>
                            <p>Our mission is to uplift underprivileged communities by providing resources, education, and tools for growth.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="h-100 bg-primary p-4 text-center">
                            <p class="fs-5 text-dark">Through your donations, we spread kindness and support to children and families.</p>
                            <a class="btn btn-secondary py-3 px-4" href="{{ route('donation') }}">Donate Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Campaigns Section --}}
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mx-auto wow fadeIn" data-wow-delay="0.1s" style="max-width: 500px;">
            <p class="section-title bg-white text-center text-primary px-3">Campaigns</p>
            <h1 class="display-6 mb-4">Our Active Campaigns</h1>
        </div>
        <div class="row g-4">
            @forelse($campaigns as $campaign)
            <div class="col-md-6 col-lg-4 wow fadeIn">
                 <div class="donation-item d-flex flex-column h-100">
    {{-- Image --}}
    @if($campaign->image)
        <img src="{{ Str::startsWith($campaign->image, 'http') ? $campaign->image : asset('img/campaigns/' . $campaign->image) }}"
            alt="{{ $campaign->title }}"
            style="width:100%; height:220px; object-fit:cover; border-radius:8px 8px 0 0;"
            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&q=80';">
    @else
        <div style="width:100%; height:220px; background:#f5f0e8; border-radius:8px 8px 0 0; display:flex; align-items:center; justify-content:center;">
            <i class="fa fa-image fa-3x text-muted"></i>
        </div>
    @endif

    <div class="donation-detail p-4 flex-grow-1 d-flex flex-column">
        <h4 class="mb-2">{{ $campaign->title }}</h4>
        <p class="text-muted">{{ Str::limit($campaign->description, 100) }}</p>

        {{-- Progress Bar --}}
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-1">
                <small class="text-muted">Goal</small>
                <small class="fw-bold" style="color:#0d6e56;">
                    ${{ number_format($campaign->target_amount) }}
                </small>
            </div>
            <div class="progress" style="height:8px;">
                <div class="progress-bar" role="progressbar"
                    style="width:{{ $campaign->raised_amount && $campaign->target_amount ? min(100, ($campaign->raised_amount/$campaign->target_amount)*100) : 0 }}%; background:#0d6e56;">
                </div>
            </div>
        </div>

        <a href="{{ route('donation') }}" class="btn btn-primary w-100 py-3 mt-auto">
            <i class="fa fa-plus me-2"></i>Donate Now
        </a>
    </div>
</div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">No campaigns yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Banner Section --}}
<div class="container-fluid banner py-5">
    <div class="container">
        <div class="banner-inner bg-light p-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="row justify-content-center">
                <div class="col-lg-8 py-5 text-center">
                    <h1 class="display-6 wow fadeIn">Our Door Are Always Open!</h1>
                    <p class="fs-5 mb-4">Through your donations and volunteer work, we spread kindness and support.</p>
                    <div class="d-flex justify-content-center">
                        <a class="btn btn-primary py-3 px-4 me-3" href="{{ route('donation') }}">Donate Now</a>
                        <a class="btn btn-secondary py-3 px-4" href="{{ route('subscriptions.create') }}">Join Us Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Newsletter --}}
<div class="container-fluid bg-primary py-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 text-center">
                <h1 class="display-6 mb-4">Subscribe the Newsletter</h1>
                <div class="position-relative w-100 mb-2">
                    <input class="form-control border-0 w-100 ps-4 pe-5" type="text"
                        placeholder="Enter Your Email" style="height: 60px;">
                    <button type="button"
                        class="btn btn-lg-square shadow-none position-absolute top-0 end-0 mt-2 me-2">
                        <i class="fa fa-paper-plane text-primary fs-4"></i>
                    </button>
                </div>
                <p class="mb-0">Don't worry, we won't spam you.</p>
            </div>
        </div>
    </div>
</div>

@endsection