@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Our Team</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Team</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-md-6 col-lg-4">
            <div class="team-item d-flex h-100 p-4">
                <div class="team-detail pe-4">
                    <img class="img-fluid mb-4" src="{{ asset('img/team-1.jpg') }}" alt="">
                    <h3>Boris Johnson</h3>
                    <span>Founder & CEO</span>
                </div>
                <div class="team-social bg-light d-flex flex-column justify-content-center flex-shrink-0 p-4">
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-x-twitter"></i></a>
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="team-item d-flex h-100 p-4">
                <div class="team-detail pe-4">
                    <img class="img-fluid mb-4" src="{{ asset('img/team-2.jpg') }}" alt="">
                    <h3>Donald Pakura</h3>
                    <span>Project Manager</span>
                </div>
                <div class="team-social bg-light d-flex flex-column justify-content-center flex-shrink-0 p-4">
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-x-twitter"></i></a>
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="team-item d-flex h-100 p-4">
                <div class="team-detail pe-4">
                    <img class="img-fluid mb-4" src="{{ asset('img/team-3.jpg') }}" alt="">
                    <h3>Alexander Bell</h3>
                    <span>Volunteer</span>
                </div>
                <div class="team-social bg-light d-flex flex-column justify-content-center flex-shrink-0 p-4">
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-x-twitter"></i></a>
                    <a class="btn btn-square btn-primary my-2" href="#!"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection