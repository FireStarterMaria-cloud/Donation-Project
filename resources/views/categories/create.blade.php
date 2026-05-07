@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Add Category</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}" class="text-dark">Categories</a></li>
                    <li class="breadcrumb-item text-secondary active">Add New</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-1">New Category</h3>
                <p class="text-muted mb-4">Fill in the details below.</p>
                <hr class="mb-4">

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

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
                        <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" id="nameInput"
                            class="form-control form-control-lg" placeholder="e.g. Education" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug" value="{{ old('slug') }}" id="slugInput"
                            class="form-control form-control-lg" placeholder="e.g. education" required>
                        <small class="text-muted">Auto-generated from name.</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fa fa-save me-2"></i> Save Category
                        </button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg px-4">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('nameInput').addEventListener('input', function() {
        document.getElementById('slugInput').value = this.value
            .toLowerCase()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '');
    });
</script>

@endsection