@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Verify Email</h1>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-3">Verify Your Email</h3>

                @if(session('status') == 'verification-link-sent')
                <div class="alert alert-success mb-4">
                    ✅ A new verification link has been sent to your email!
                </div>
                @endif

                <p class="text-muted mb-4">Thanks for signing up! Please verify your email by clicking the link we sent you.</p>

                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fa fa-envelope me-2"></i> Resend Verification Email
                        </button>
                    </div>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-danger btn-lg py-3">
                            <i class="fa fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection