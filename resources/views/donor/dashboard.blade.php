<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Dashboard - Altruvo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f5f0e8; display:flex; min-height:100vh; }
        .sidebar {
            width:260px; background:#0d3d2e; min-height:100vh;
            position:fixed; left:0; top:0;
            display:flex; flex-direction:column; z-index:100;
        }
        .sidebar-logo { padding:1.5rem; border-bottom:1px solid rgba(255,255,255,0.1); }
        .sidebar-logo h5 {
            background:linear-gradient(135deg,#F7D77A,#D4A53A,#8C6420);
            -webkit-background-clip:text; -webkit-text-fill-color:transparent;
            font-size:18px; font-weight:700; margin:0;
        }
        .sidebar-logo p { font-size:8px; letter-spacing:2px; color:#0d6e56; margin:2px 0 0; }
        .sidebar-menu { padding:1rem 0; flex:1; }
        .menu-label {
            font-size:10px; letter-spacing:2px; color:rgba(255,255,255,0.4);
            padding:0.5rem 1.5rem; text-transform:uppercase; margin-top:0.5rem;
        }
        .sidebar-menu a {
            display:flex; align-items:center; gap:12px;
            padding:0.75rem 1.5rem; color:rgba(255,255,255,0.7);
            text-decoration:none; font-size:14px;
            transition:all 0.2s; border-left:3px solid transparent;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background:rgba(230,168,23,0.15); color:#e6a817; border-left-color:#e6a817;
        }
        .sidebar-menu a i { width:18px; text-align:center; }
        .sidebar-bottom { padding:1rem; border-top:1px solid rgba(255,255,255,0.1); }
        .sidebar-bottom form button {
            width:100%; background:rgba(220,53,69,0.2); color:#ff6b6b;
            border:1px solid rgba(220,53,69,0.3); padding:0.6rem;
            border-radius:8px; font-size:14px; cursor:pointer; transition:all 0.2s;
        }
        .sidebar-bottom form button:hover { background:#dc3545; color:#fff; }
        .main-content { margin-left:260px; flex:1; padding:2rem; }
        .topbar {
            display:flex; justify-content:space-between; align-items:center;
            margin-bottom:2rem; background:#fff; padding:1rem 1.5rem;
            border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,0.06);
        }
        .topbar h4 { color:#0d3d2e; font-weight:700; margin:0; }
        .user-avatar {
            width:40px; height:40px; border-radius:50%;
            background:#0d6e56; color:#fff;
            display:flex; align-items:center; justify-content:center;
            font-weight:700; font-size:16px;
        }
        .card-box {
            background:#fff; border-radius:12px;
            padding:1.5rem; box-shadow:0 2px 10px rgba(0,0,0,0.06);
            margin-bottom:1rem;
        }
        .card-box h6 { color:#0d3d2e; font-weight:700; margin-bottom:1rem; }
        .action-card {
            background:#fff; border-radius:12px; padding:1.5rem;
            box-shadow:0 2px 10px rgba(0,0,0,0.06);
            text-align:center; border-top:4px solid #0d6e56;
            transition:transform 0.2s;
        }
        .action-card:hover { transform:translateY(-4px); }
        .action-card i { font-size:2.5rem; color:#0d6e56; margin-bottom:1rem; }
        .action-card h5 { color:#0d3d2e; font-weight:700; }
        .action-card p { color:#888; font-size:13px; }
        .btn-teal {
            background:#0d6e56; color:#fff; border:none;
            padding:0.6rem 1.5rem; border-radius:8px;
            font-weight:600; text-decoration:none; display:inline-block;
            transition:background 0.2s;
        }
        .btn-teal:hover { background:#0d3d2e; color:#fff; }
        .btn-gold {
            background:#e6a817; color:#fff; border:none;
            padding:0.6rem 1.5rem; border-radius:8px;
            font-weight:600; text-decoration:none; display:inline-block;
        }
        .btn-gold:hover { background:#c8820a; color:#fff; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('img/altruvo-logo2.png') }}" alt="Logo" style="height:45px;">
            <div>
                <h5>ALTRUVO</h5>
                <p>GIVE TODAY, INSPIRE FOREVER</p>
            </div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Menu</div>
        <a href="{{ route('dashboard') }}" class="active">
            <i class="fa fa-gauge"></i> My Dashboard
        </a>
        <a href="{{ route('campaigns.public') }}">
            <i class="fa fa-bullhorn"></i> Campaigns
        </a>
        <a href="{{ route('donation') }}">
            <i class="fa fa-hand-holding-heart"></i> Donate Now
        </a>
        <a href="{{ route('subscriptions.create') }}">
            <i class="fa fa-envelope"></i> Subscribe
        </a>

        <div class="menu-label">Account</div>
        <a href="{{ route('profile.edit') }}">
            <i class="fa fa-user"></i> My Profile
        </a>
    </div>

    <div class="sidebar-bottom">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="fa fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="main-content">

    {{-- Top Bar --}}
    <div class="topbar">
        <h4><i class="fa fa-heart me-2" style="color:#0d6e56;"></i> My Dashboard</h4>
        <div class="d-flex align-items-center gap-3">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="mb-0 fw-bold" style="font-size:14px;">{{ auth()->user()->name }}</p>
                <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>
            <span class="badge ms-2" style="background:#e6a817; font-size:11px;">Donor</span>
        </div>
    </div>

    {{-- Welcome Banner --}}
    <div class="card-box mb-4" style="background:linear-gradient(135deg,#0d3d2e,#0d6e56); color:#fff; border-radius:12px;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1" style="color:#F7D77A;">Welcome back, {{ auth()->user()->name }}! 👋</h4>
                <p class="mb-3" style="color:rgba(255,255,255,0.8);">
                    Your generosity helps change lives every day. Thank you for being part of Altruvo!
                </p>
                <a href="{{ route('donation') }}" class="btn-gold">
                    <i class="fa fa-heart me-2"></i> Donate Now
                </a>
            </div>
            <i class="fa fa-hand-holding-heart" style="font-size:5rem; color:rgba(255,255,255,0.1);"></i>
        </div>
    </div>

    {{-- Action Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="action-card">
                <i class="fa fa-bullhorn"></i>
                <h5>Browse Campaigns</h5>
                <p>Explore all active charity campaigns</p>
                <a href="{{ route('campaigns.public') }}" class="btn-teal">View Campaigns</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="action-card" style="border-top-color:#e6a817;">
                <i class="fa fa-hand-holding-heart" style="color:#e6a817;"></i>
                <h5>Make a Donation</h5>
                <p>Support a cause that matters to you</p>
                <a href="{{ route('donation') }}" class="btn-gold">Donate Now</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="action-card" style="border-top-color:#4a90e2;">
                <i class="fa fa-user" style="color:#4a90e2;"></i>
                <h5>My Profile</h5>
                <p>Update your personal information</p>
                <a href="{{ route('profile.edit') }}" class="btn-teal" style="background:#4a90e2;">Edit Profile</a>
            </div>
        </div>
    </div>

    {{-- Subscribe CTA --}}
    <div class="card-box" style="border-left:4px solid #e6a817;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-1"><i class="fa fa-envelope me-2" style="color:#e6a817;"></i> Stay Updated</h6>
                <p class="text-muted mb-0" style="font-size:13px;">
                    Subscribe to receive updates about new campaigns and causes.
                </p>
            </div>
            <a href="{{ route('subscriptions.create') }}" class="btn-gold">Subscribe</a>
        </div>
    </div>

</div>

</body>
</html>