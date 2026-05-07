@extends('layouts.app-layout')

@section('content')

{{-- Success Message --}}
@if(session('success'))
<div class="container mt-4">
    <div class="alert alert-success border-0" style="background-color:#d4edda; color:#155724; border-radius:8px;">
        ✅ {{ session('success') }}
    </div>
</div>
@endif

{{-- Page Header --}}
<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-12 text-center">
                <h1 class="display-4 text-dark text-uppercase mb-3">Make a Donation</h1>
                <p class="fs-5 text-dark">Your support helps us empower communities through education and healthcare.</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item text-secondary active">Donation Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

{{-- Donation Form --}}
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-1">Donate Today</h3>
                <p class="text-muted mb-4">Fill in your details below to make a difference.</p>
                <hr class="mb-4">

                <form action="{{ route('donation.store') }}" method="POST">
                    @csrf

                    {{-- Validation Errors --}}
                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Name Row --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}"
                                class="form-control form-control-lg" placeholder="John" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}"
                                class="form-control form-control-lg" placeholder="Doe" required>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control form-control-lg" placeholder="john@example.com" required>
                    </div>

                    {{-- Phone --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}"
                            class="form-control form-control-lg" placeholder="+1 234 567 890">
                    </div>

                    {{-- Amount Buttons --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Choose Amount <span class="text-danger">*</span></label>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <button type="button" class="btn btn-outline-secondary amt-btn" onclick="selectAmount(this, 10)">$10</button>
                            <button type="button" class="btn btn-outline-secondary amt-btn" onclick="selectAmount(this, 25)">$25</button>
                            <button type="button" class="btn btn-outline-secondary amt-btn active-amt" onclick="selectAmount(this, 50)">$50</button>
                            <button type="button" class="btn btn-outline-secondary amt-btn" onclick="selectAmount(this, 100)">$100</button>
                            <button type="button" class="btn btn-outline-secondary amt-btn" onclick="selectAmount(this, 'custom')">Custom</button>
                        </div>
                        <input type="number" name="amount" id="amountInput" value="50" min="1"
                            class="form-control form-control-lg" placeholder="Enter amount ($)" required>
                    </div>

                   {{-- Campaign --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Campaign <span class="text-danger">*</span></label>
                        <select name="campaign_id" class="form-select form-select-lg" required>
                            <option value="" disabled selected>Select a campaign</option>
                            @foreach($campaigns as $campaign)
                                <option value="{{ $campaign->id }}" {{ old('campaign_id') == $campaign->id ? 'selected' : '' }}>
                                    {{ $campaign->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Message --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Message <span class="text-muted">(optional)</span></label>
                        <textarea name="message" rows="4"
                            class="form-control" placeholder="Leave a note with your donation...">{{ old('message') }}</textarea>
                    </div>

                    {{-- Submit --}}
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fa fa-heart me-2"></i> Donate Now
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<style>
    .amt-btn { min-width: 70px; }
    .active-amt {
        background-color: var(--bs-secondary) !important;
        color: #fff !important;
        border-color: var(--bs-secondary) !important;
    }
</style>

<script>
    function selectAmount(btn, value) {
        document.querySelectorAll('.amt-btn').forEach(b => b.classList.remove('active-amt'));
        btn.classList.add('active-amt');
        const input = document.getElementById('amountInput');
        if (value === 'custom') {
            input.value = '';
            input.focus();
        } else {
            input.value = value;
        }
    }
</script>

@endsection