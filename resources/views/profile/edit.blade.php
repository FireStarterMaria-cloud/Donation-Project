@extends('layouts.app-layout')

@section('content')

<div class="container-fluid bg-primary py-5 mb-5">
    <div class="container">
        <div class="col-12 text-center">
            <h1 class="display-4 text-dark text-uppercase mb-3">My Profile</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-dark">Dashboard</a></li>
                    <li class="breadcrumb-item text-secondary active">Profile</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            @if(session('status') === 'profile-updated')
            <div class="alert alert-success mb-4">
                ✅ Profile updated successfully!
            </div>
            @endif

            {{-- Profile Avatar --}}
            <div class="text-center mb-4">
                <div style="width:90px; height:90px; border-radius:50%; background:#0d6e56; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:36px; margin:0 auto 1rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h4 class="mb-0">{{ auth()->user()->name }}</h4>
                <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>

            {{-- Update Profile Form --}}
            <div class="bg-light p-5 rounded mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h5 class="text-secondary mb-4 fw-bold">
                    <i class="fa fa-user me-2"></i> Update Profile Information
                </h5>
                <hr class="mb-4">

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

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
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                            class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                            class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Gender</label>
                        <select name="gender" class="form-select form-select-lg">
                            <option value="" disabled>Select gender</option>
                            <option value="male"   {{ auth()->user()->gender == 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ auth()->user()->gender == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ auth()->user()->gender == 'other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="fa fa-save me-2"></i> Save Changes
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg px-4">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            {{-- Change Password Form --}}
            <div class="bg-light p-5 rounded mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <h5 class="text-secondary mb-4 fw-bold">
                    <i class="fa fa-lock me-2"></i> Change Password
                </h5>
                <hr class="mb-4">

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Password</label>
                        <div class="position-relative">
                            <input type="password" name="current_password" id="currentPass"
                                class="form-control form-control-lg" style="padding-right:45px;">
                            <span onclick="togglePass('currentPass', 'eye1')"
                                style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
                                <i class="fa fa-eye" id="eye1"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password</label>
                        <div class="position-relative">
                            <input type="password" name="password" id="newPass"
                                class="form-control form-control-lg" style="padding-right:45px;">
                            <span onclick="togglePass('newPass', 'eye2')"
                                style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
                                <i class="fa fa-eye" id="eye2"></i>
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirm New Password</label>
                        <div class="position-relative">
                            <input type="password" name="password_confirmation" id="confirmPass"
                                class="form-control form-control-lg" style="padding-right:45px;">
                            <span onclick="togglePass('confirmPass', 'eye3')"
                                style="position:absolute; right:14px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888;">
                                <i class="fa fa-eye" id="eye3"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning btn-lg px-4">
                        <i class="fa fa-key me-2"></i> Update Password
                    </button>
                </form>
            </div>

            {{-- Delete Account --}}
            <div class="bg-light p-5 rounded" style="box-shadow: 0 4px 20px rgba(0,0,0,0.08); border-left: 4px solid #dc3545;">
                <h5 class="text-danger mb-3 fw-bold">
                    <i class="fa fa-trash me-2"></i> Delete Account
                </h5>
                <p class="text-muted mb-4">Once deleted, all data will be permanently removed.</p>
                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Enter Password to Confirm</label>
                        <input type="password" name="password"
                            class="form-control form-control-lg"
                            placeholder="Enter your password">
                    </div>
                    <button type="submit"
                        onclick="return confirm('Are you sure? This cannot be undone!')"
                        class="btn btn-danger btn-lg px-4">
                        <i class="fa fa-trash me-2"></i> Delete My Account
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
function togglePass(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

@endsection