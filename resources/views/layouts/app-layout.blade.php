<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Altruvo - Give Today, Inspire Forever</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="{{ asset('img/favicon.ico') }}" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@600;700&family=Open+Sans&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <meta name="description" content="Altruvo - Pakistan's trusted charity and donation platform. Give today, inspire forever. Support fundraising campaigns for education, healthcare and community development.">
    <meta name="keywords" content="charity, donation, fundraising, Altruvo, donate online, Pakistan charity, education fund, healthcare donation, community development">
    <meta property="og:title" content="Altruvo - Give Today, Inspire Forever">
    <meta property="og:description" content="Join Altruvo to support life-changing charity campaigns across Pakistan.">
</head>
<body>
    
       <!-- Topbar Start -->
<div class="container-fluid bg-secondary top-bar wow fadeIn" data-wow-delay="0.1s">
    <div class="row align-items-center h-100">
        <div class="col-lg-4 text-center text-lg-start">
            <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 py-1">
                <img src="{{ asset('img/altruvo-logo2.png') }}" style="height:50px; width:auto;">
                 <div style="line-height:1;">
              <p class="mb-0 fw-bold" style="font-size:26px; font-family:Georgia,serif; background:linear-gradient(135deg, #F7D77A, #D4A53A, #8C6420); -webkit-background-clip:text; -webkit-text-fill-color:transparent; line-height:1; margin-bottom:2px !important;">
    ALTRUVO
</p>
<p class="mb-0" style="font-size:9px; letter-spacing:2px; color:#000; font-weight:600; line-height:1;">
    GIVE TODAY, INSPIRE FOREVER
</p>
  </div>
            </a>
        </div>
        <div class="col-lg-8 d-none d-lg-block">
            <div class="row">
                {{-- Call Us --}}
<div class="col-lg-4">
    <div class="d-flex justify-content-end">
        <div class="flex-shrink-0 btn-square" style="background:#D4A53A;">
            <i class="fa fa-phone-alt" style="color:#0d6e56;"></i>
        </div>
        <div class="ms-2">
            <h6 class="mb-0" style="color:#F7D77A;">Call Us</h6>
            <span class="text-white">+012 345 6789</span>
        </div>
    </div>
</div>

{{-- Mail Us --}}
<div class="col-lg-4">
    <div class="d-flex justify-content-end">
        <div class="flex-shrink-0 btn-square" style="background:#D4A53A;">
            <i class="fa fa-envelope-open" style="color:#0d6e56;"></i>
        </div>
        <div class="ms-2">
            <h6 class="mb-0" style="color:#F7D77A;">Mail Us</h6>
            <span class="text-white">info@domain.com</span>
        </div>
    </div>
</div>

{{-- Address --}}
<div class="col-lg-4">
    <div class="d-flex justify-content-end">
        <div class="flex-shrink-0 btn-square" style="background:#D4A53A;">
            <i class="fa fa-map-marker-alt" style="color:#0d6e56;"></i>
        </div>
        <div class="ms-2">
            <h6 class="mb-0" style="color:#F7D77A;">Address</h6>
            <span class="text-white">123 Street, NY, USA</span>
        </div>
    </div>
</div>
              
                           
                
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid bg-secondary px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="nav-bar">
            <nav class="navbar navbar-expand-lg bg-primary navbar-dark px-4 py-lg-0">
                <h4 class="d-lg-none m-0">Menu</h4>
                <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav me-auto">
                        <div class="navbar-nav ms-auto py-4 py-lg-0">
                            <a href="{{ route('home') }}" class="nav-item nav-link">Home</a>
                            <a href="{{ route('about') }}" class="nav-item nav-link">About</a>
                            <a href="{{ route('service') }}" class="nav-item nav-link">Service</a>
                            <a href="{{ route('campaigns.public') }}" class="nav-item nav-link">Campaigns</a>
                            <a href="{{ route('donation') }}" class="nav-item nav-link">Donation</a>
                            <a href="{{ route('contact') }}" class="nav-item nav-link">Contact</a>
                            <a href="{{ route('subscriptions.create') }}" class="nav-item nav-link">Subscribe</a>
                            @auth
    @role('admin')
        <a href="{{ route('dashboard') }}" class="nav-item nav-link text-warning fw-bold">
            <i class="fa fa-cog me-1"></i> Admin
        </a>
    @endrole
@endauth
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu m-0">
                                <a href="{{ route('events') }}" class="dropdown-item">Event</a>
                                <a href="{{ route('features') }}" class="dropdown-item">Feature</a>
                                <a href="{{ route('team') }}" class="dropdown-item">Our Team</a>
                                <a href="{{ route('testimonials') }}" class="dropdown-item">Testimonial</a>
                            </div>
                        </div>
                    </div>
                  <div class="d-none d-lg-flex ms-auto align-items-center">
                  <div class="d-none d-lg-flex ms-auto align-items-center gap-2">

    @if(Request::is('dashboard') || Request::is('donations*') || Request::is('campaigns*') || Request::is('categories*') || Request::is('organizations*') || Request::is('users*') || Request::is('subscriptions*') || Request::is('payment-details*'))
        {{-- Admin pages par sirf social links --}}
        <a class="btn btn-square btn-dark ms-2" href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        <a class="btn btn-square btn-dark ms-2" href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a class="btn btn-square btn-dark ms-2" href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
    @else
        {{-- Public pages par Login/Register --}}
        @auth
            <a href="{{ route('profile.edit') }}" class="btn btn-sm ms-2"
                style="background:#f5f0e8; color:#0d6e56; border:none; padding:8px 16px; border-radius:8px; font-weight:600;">
                <i class="fa fa-user me-1"></i> {{ auth()->user()->name }}
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-sm"
                style="background:#0d6e56; color:#fff; border:none; padding:8px 16px; border-radius:8px;">
                <i class="fa fa-cog me-1"></i> Dashboard
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm"
                    style="background:#dc3545; color:#fff; border:none; padding:8px 16px; border-radius:8px;">
                    <i class="fa fa-sign-out-alt me-1"></i> Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm ms-2"
                style="background:#f5f0e8; color:#0d6e56; border:none; padding:8px 16px; border-radius:8px; font-weight:600;">
                <i class="fa fa-sign-in-alt me-1"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-sm"
                style="background:#0d6e56; color:#f5f0e8; border:none; padding:8px 16px; border-radius:8px; font-weight:600;">
                <i class="fa fa-user-plus me-1"></i> Register
                </a>
        @endauth

        <a class="btn btn-square btn-dark ms-2" href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
        <a class="btn btn-square btn-dark ms-2" href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a class="btn btn-square btn-dark ms-2" href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
    @endif

</div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->
 {{-- Flash Messages --}}
@if(session('error'))
<div style="position:fixed; top:20px; right:20px; z-index:9999; min-width:320px;">
    <div class="alert alert-danger alert-dismissible fade show shadow-lg rounded-3" role="alert">
        <i class="fa fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<script>
    setTimeout(() => {
        document.querySelector('.alert-danger')?.remove();
    }, 4000);
</script>
@endif

@if(session('success'))
<div style="position:fixed; top:20px; right:20px; z-index:9999; min-width:320px;">
    <div class="alert alert-success alert-dismissible fade show shadow-lg rounded-3" role="alert">
        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<script>
    setTimeout(() => {
        document.querySelector('.alert-success')?.remove();
    }, 4000);
</script>
@endif


{{-- Page Content --}}
@yield('content')

    <!-- Footer Start -->
    <div class="container-fluid footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container">
            <div class="row g-5 py-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Our Office</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>123 Street, New York, USA</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+012 345 67890</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@example.com</p>
                    <div class="d-flex pt-3">
                            <a class="btn btn-square btn-primary me-2" href="https://twitter.com" target="_blank"><i class="fab fa-x-twitter"></i></a>
                                 <a class="btn btn-square btn-primary me-2" href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                 <a class="btn btn-square btn-primary me-2" href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                                 <a class="btn btn-square btn-primary me-2" href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Quick Links</h4>
                   <a class="btn btn-link" href="{{ route('about') }}">About Us</a>
                     <a class="btn btn-link" href="{{ route('contact') }}">Contact Us</a>
                     <a class="btn btn-link" href="{{ route('service') }}">Our Services</a>
                     <a class="btn btn-link" href="{{ route('contact') }}">Terms & Condition</a>
                     <a class="btn btn-link" href="{{ route('contact') }}">Support</a> 
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Business Hours</h4>
                    <p class="mb-1">Monday - Friday</p>
                    <h6 class="text-light">09:00 am - 07:00 pm</h6>
                    <p class="mb-1">Saturday</p>
                    <h6 class="text-light">09:00 am - 12:00 pm</h6>
                    <p class="mb-1">Sunday</p>
                    <h6 class="text-light">Closed</h6>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Gallery</h4>
                    <div class="row g-2">
                        <div class="col-4"><img class="img-fluid w-100" src="{{ asset('img/gallery-1.jpg') }}" alt=""></div>
                        <div class="col-4"><img class="img-fluid w-100" src="{{ asset('img/gallery-2.jpg') }}" alt=""></div>
                        <div class="col-4"><img class="img-fluid w-100" src="{{ asset('img/gallery-3.jpg') }}" alt=""></div>
                        <div class="col-4"><img class="img-fluid w-100" src="{{ asset('img/gallery-4.jpg') }}" alt=""></div>
                        <div class="col-4"><img class="img-fluid w-100" src="{{ asset('img/gallery-5.jpg') }}" alt=""></div>
                        <div class="col-4"><img class="img-fluid w-100" src="{{ asset('img/gallery-6.jpg') }}" alt=""></div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    
    <!-- Footer End -->

    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>