@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Edit Campaign</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('campaigns.public') }}" class="text-dark">Campaigns</a></li>
                    <li class="breadcrumb-item text-secondary active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-1">Edit Campaign</h3>
                <p class="text-muted mb-4">Update the campaign details below.</p>
                <hr class="mb-4">

                <form action="{{ route('campaigns.update', $campaign->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $campaign->title) }}"
                            class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4"
                            class="form-control">{{ old('description', $campaign->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Goal Amount <span class="text-danger">*</span></label>
                        <input type="number" name="goal_amount" value="{{ old('goal_amount', $campaign->goal_amount) }}"
                            class="form-control form-control-lg" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fa fa-save me-2"></i> Update
                        </button>
                        <a href="{{ route('campaigns.public') }}" class="btn btn-outline-secondary btn-lg px-4">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection