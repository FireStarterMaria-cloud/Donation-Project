@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">About Us</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">About</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
            <img class="img-fluid w-100" src="{{ asset('img/about.jpg') }}" alt="About">
        </div>
        <div class="col-lg-6">
            <h1 class="display-6 mb-4">Join Hands, Change the World</h1>
            <p class="mb-4">Every hand extended in kindness brings us closer to a world free from suffering. Be part of a global movement dedicated to building a future where equality and compassion thrive.</p>
            <h3>Our Mission</h3>
            <p>Our mission is to uplift underprivileged communities by providing resources, education, and tools for growth.</p>
            <a href="{{ route('donation') }}" class="btn btn-primary py-3 px-4 mt-3">Donate Now</a>
        </div>
    </div>
</div>

@endsection