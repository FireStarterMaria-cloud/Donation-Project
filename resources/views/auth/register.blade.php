@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Register</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Register</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-1">Create Account</h3>
                <p class="text-muted mb-4">Fill in the details below to register.</p>
                <hr class="mb-4">

                <form method="POST" action="{{ route('register') }}">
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
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="form-control form-control-lg"
                            placeholder="John Doe" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control form-control-lg"
                            placeholder="john@example.com" required>
                    </div>
                            {{-- Password --}}
<div class="mb-3">
    <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
    <div class="position-relative">
        <input type="password" name="password" id="passwordField"
            class="form-control form-control-lg"
            placeholder="Min 8 characters" required
            style="padding-right: 45px;">
        <span onclick="togglePass('passwordField', 'eye1')"
            style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
            <i class="fa fa-eye" id="eye1"></i>
        </span>
    </div>
</div>

{{-- Confirm Password --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
    <div class="position-relative">
        <input type="password" name="password_confirmation" id="confirmField"
            class="form-control form-control-lg"
            placeholder="Repeat your password" required
            style="padding-right: 45px;">
        <span onclick="togglePass('confirmField', 'eye2')"
            style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
            <i class="fa fa-eye" id="eye2"></i>
        </span>
    </div>
</div>
        <div class="mb-4">
    <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
     <select name="gender" class="form-select form-select-lg" required>
    <option value="" disabled selected>Select gender</option>
        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
        <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>Male</option>
        <option value="other"  {{ old('gender') == 'other'  ? 'selected' : '' }}>Other / Prefer not to say</option>
</select>
</div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fa fa-user-plus me-2"></i> Register
                        </button>
                    </div>

                    <p class="text-center text-muted mb-0">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-primary fw-semibold">Login here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
   <script>
function togglePass(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

@endsection
