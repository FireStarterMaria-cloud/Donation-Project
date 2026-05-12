@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">Login</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item text-secondary active">Login</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h3 class="text-secondary mb-1">Welcome Back!</h3>
                <p class="text-muted mb-4">Login to access your dashboard.</p>
                <hr class="mb-4">

                <form method="POST" action="{{ route('login') }}">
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
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="form-control form-control-lg"
                            placeholder="john@example.com" required autofocus>
                    </div>
                        <div class="mb-3">
    <label class="form-label fw-semibold">Password</label>
    <div class="position-relative">
        <input type="password" name="password" id="passwordField"
            class="form-control form-control-lg"
            placeholder="Enter your password" required
            style="padding-right: 45px;">
        <span onclick="togglePass('passwordField', 'eyeIcon1')"
            style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
            <i class="fa fa-eye" id="eyeIcon1"></i>
        </span>
    </div>
</div>
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-muted" for="remember">Remember me</label>
                        </div>
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-primary text-decoration-none">
                            Forgot password?
                        </a>
                        @endif
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fa fa-sign-in-alt me-2"></i> Login
                        </button>
                    </div>

                    <p class="text-center text-muted mb-0">
                        Don't have an account?
                        <a href="{{ route('register') }}" class="text-primary fw-semibold">Register here</a>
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