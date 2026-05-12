@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Our Campaigns</h1>
            <p class="text-dark fs-5">Support our life-changing campaigns</p>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($campaigns as $campaign)
        <div class="col-md-6 col-lg-4 wow fadeIn">
            <div class="donation-item d-flex flex-column h-100 p-4">
                {{-- Campaign Image --}}
                @if($campaign->image)
                <div class="position-relative mb-3">
                  <img src="{{ Str::startsWith($campaign->image, 'http') ? $campaign->image : asset('img/campaigns/' . $campaign->image) }}"
    class="img-fluid w-100 rounded"
    style="height:200px; object-fit:cover;"
    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&q=80';">
                </div>
                @else
                <div class="mb-3 bg-light rounded d-flex align-items-center justify-content-center"
                    style="height:200px;">
                    <i class="fa fa-image fa-3x text-muted"></i>
                </div>
                @endif

                {{-- Campaign Details --}}
                <h4 class="mb-2">{{ $campaign->title }}</h4>
                <p class="text-muted mb-3">{{ Str::limit($campaign->description, 100) }}</p>

                {{-- Progress --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Goal</small>
                        <small class="fw-bold" style="color:#0d6e56">
                            ${{ number_format($campaign->target_amount) }}
                        </small>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar" role="progressbar"
                            style="width:{{ $campaign->raised_amount ? min(100, ($campaign->raised_amount/$campaign->target_amount)*100) : 0 }}%; background:#0d6e56;">
                        </div>
                    </div>
                </div>

                <a href="{{ route('donation') }}" class="btn btn-primary w-100 py-3 mt-auto">
                    <i class="fa fa-plus me-2"></i>Donate Now
                </a>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted fs-5">No campaigns yet.</p>
        </div>
        @endforelse
    </div>
</div>

@endsection