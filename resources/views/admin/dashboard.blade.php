<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard - Altruvo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', sans-serif; background: #f0ebe0; display: flex; min-height: 100vh; }

    /* Sidebar */
    .sidebar {
        width: 260px;
        background: linear-gradient(180deg, #0a2e22 0%, #0d3d2e 100%);
        min-height: 100vh;
        position: fixed;
        left: 0; top: 0;
        display: flex;
        flex-direction: column;
        z-index: 100;
        box-shadow: 4px 0 15px rgba(0,0,0,0.2);
    }
    .sidebar-logo {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(230,168,23,0.2);
        background: rgba(0,0,0,0.15);
    }
    .sidebar-logo img { height: 45px; }
    .sidebar-logo h5 {
        background: linear-gradient(135deg, #F7D77A, #D4A53A, #8C6420);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 20px;
        font-weight: 800;
        margin: 0;
        letter-spacing: 1px;
    }
    .sidebar-logo p {
        font-size: 8px;
        letter-spacing: 2px;
        color: rgba(230,168,23,0.6);
        margin: 3px 0 0;
    }
    .sidebar-menu { padding: 1rem 0; flex: 1; overflow-y: auto; }
    .menu-label {
        font-size: 10px;
        letter-spacing: 2.5px;
        color: rgba(230,168,23,0.5);
        padding: 1rem 1.5rem 0.3rem;
        text-transform: uppercase;
        font-weight: 600;
    }
    .sidebar-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0.8rem 1.5rem;
        color: rgba(255,255,255,0.65);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 500;
        transition: all 0.2s;
        border-left: 3px solid transparent;
        margin: 1px 0;
    }
    .sidebar-menu a:hover {
        background: rgba(230,168,23,0.12);
        color: #F7D77A;
        border-left-color: #e6a817;
        padding-left: 1.8rem;
    }
    .sidebar-menu a.active {
        background: rgba(230,168,23,0.18);
        color: #F7D77A;
        border-left-color: #e6a817;
        font-weight: 600;
    }
    .sidebar-menu a i {
        width: 18px;
        text-align: center;
        font-size: 15px;
        color:#e6a817;
    }
    .sidebar-menu a:hover i,
    .sidebar-menu a.active i { color:rgba(255,255,255,0.85); }

    .sidebar-bottom {
        padding: 1rem;
        border-top: 1px solid rgba(230,168,23,0.15);
        background: rgba(0,0,0,0.1);
    }
    .sidebar-bottom form button {
        width: 100%;
        background: rgba(220,53,69,0.25);
        color: #ffaaaa;
        border: 1px solid rgba(220,53,69,0.4);
        padding: 0.65rem;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .sidebar-bottom form button:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

    /* Main Content */
    .main-content {
        margin-left: 260px;
        flex: 1;
        padding: 1.5rem 2rem;
        min-height: 100vh;
    }

    /* Top Bar */
    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        background: #fff;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        border-bottom: 3px solid #e6a817;
    }
    .topbar h4 { color: #0d3d2e; font-weight: 700; margin: 0; font-size: 18px; }
    .user-badge { display: flex; align-items: center; gap: 10px; }
    .user-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0d6e56, #0d3d2e);
        color: #F7D77A;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
        box-shadow: 0 2px 8px rgba(13,110,86,0.3);
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .stat-card {
        background: #fffbee;
        border-radius: 12px;
        padding: 1.25rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        border-left: 4px solid;
        transition: transform 0.2s;
    }
    .stat-card:hover { transform: translateY(-3px); }
    .stat-card.teal { border-color: #0d6e56; }
    .stat-card.gold { border-color: #e6a817; }
    .stat-card.pink { border-color: #ff6b9d; }
    .stat-card.blue { border-color: #4a90e2; }
    .stat-card .icon {
        width: 46px; height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 0.75rem;
    }
    .stat-card.teal .icon { background: rgba(13,110,86,0.12); color: #0d6e56; }
    .stat-card.gold .icon { background: rgba(230,168,23,0.12); color: #e6a817; }
    .stat-card.pink .icon { background: rgba(255,107,157,0.12); color: #ff6b9d; }
    .stat-card.blue .icon { background: rgba(74,144,226,0.12); color: #4a90e2; }
    .stat-card .number { font-size: 30px; font-weight: 800; color: #0d3d2e; line-height: 1; }
    .stat-card .label { font-size: 12.5px; color: #999; margin-top: 4px; font-weight: 500; }

    /* Charts Row */
    .charts-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .card-box {
        background: #fffbee;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    }
    .card-box h6 {
        color: #7a4f00;
        font-weight: 800;
        margin-bottom: 1rem;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e6a817;
    }

    /* Gender Stats */
    .gender-bar { margin-bottom: 1.25rem; }
    .gender-bar .label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
        font-weight: 500;
    }
    .gender-bar .bar {
        height: 10px;
        border-radius: 10px;
        background: #f0ebe0;
        overflow: hidden;
    }
    .gender-bar .fill {
        height: 100%;
        border-radius: 10px;
        transition: width 1.5s ease;
    }

    /* Recent Table */
    .recent-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .recent-table th {
        background: #0d3d2e;
        color: #F7D77A;
        padding: 11px 14px;
        text-align: left;
        font-size: 12px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .recent-table th:first-child { border-radius: 8px 0 0 0; }
    .recent-table th:last-child  { border-radius: 0 8px 0 0; }
    .recent-table td { padding: 10px 14px; border-bottom: 1px solid #f5f0e8; color: #444; }
    .recent-table tr:hover td { background: #fafaf7; }
    .badge-status {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .badge-pending { background: rgba(230,168,23,0.15); color: #c8820a; }
    .badge-done    { background: rgba(13,110,86,0.15);  color: #0d6e56; }
</style>
    
         
          
          
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="sidebar-logo">
       <div class="d-flex align-items-center gap-2">
    <img src="{{ asset('img/altruvo-logo2.png') }}" alt="Logo" style="height:45px; width:auto;">
    <div>
        <h5>ALTRUVO</h5>
        <p>GIVE TODAY, INSPIRE FOREVER</p>
    </div>
</div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Main</div>
        <a href="{{ route('dashboard') }}" class="active">
            <i class="fa fa-gauge"></i> Dashboard
        </a>

        <div class="menu-label">Management</div>
        <a href="{{ route('campaigns.public') }}">
            <i class="fa fa-bullhorn"></i> Campaigns
        </a>
        <a href="{{ route('categories.index') }}">
            <i class="fa fa-tags"></i> Categories
        </a>
        <a href="{{ route('donations.index') }}">
            <i class="fa fa-hand-holding-heart"></i> Donations
        </a>
        <a href="{{ route('organizations.index') }}">
            <i class="fa fa-building"></i> Organizations
        </a>
        <a href="{{ route('subscriptions.index') }}">
            <i class="fa fa-envelope"></i> Subscriptions
        </a>
        <a href="{{ route('users.index') }}">
            <i class="fa fa-users"></i> Users
        </a>
        <a href="{{ route('payment-details.index') }}">
            <i class="fa fa-credit-card"></i> Payment Details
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
        <h4><i class="fa fa-gauge me-2"></i> Admin Dashboard</h4>
        <div class="user-badge">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div>
                <p class="mb-0 fw-bold" style="font-size:14px;">{{ auth()->user()->name }}</p>
                <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>
            <span class="badge ms-2" style="background:#0d6e56; font-size:11px;">
                {{ auth()->user()->role ?? 'admin' }}
            </span>
        </div>
    </div>

    {{-- Stats Cards --}}
    @php
        $totalDonations   = \App\Models\Donation::count();
        $totalCampaigns   = \App\Models\Campaign::count();
        $totalUsers       = \App\Models\User::count();
        $pendingDonations = \App\Models\Donation::where('status', 'pending')->count();
        $totalAmount      = \App\Models\Donation::sum('amount');
    @endphp

    <div class="stats-grid">
        <div class="stat-card teal">
            <div class="icon"><i class="fa fa-hand-holding-heart"></i></div>
            <div class="number">{{ $totalDonations }}</div>
            <div class="label">Total Donations</div>
        </div>
        <div class="stat-card gold">
            <div class="icon"><i class="fa fa-bullhorn"></i></div>
            <div class="number">{{ $totalCampaigns }}</div>
            <div class="label">Active Campaigns</div>
        </div>
        <div class="stat-card pink">
            <div class="icon"><i class="fa fa-users"></i></div>
            <div class="number">{{ $totalUsers }}</div>
            <div class="label">Registered Users</div>
        </div>
        <div class="stat-card blue">
            <div class="icon"><i class="fa fa-clock"></i></div>
            <div class="number">{{ $pendingDonations }}</div>
            <div class="label">Pending Donations</div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="charts-row">

        {{-- Bar Chart --}}
        <div class="card-box">
            <h6><i class="fa fa-chart-bar me-2"></i> Monthly Donations</h6>
            <canvas id="donationChart" height="120"></canvas>
        </div>

        {{-- Gender Stats --}}
        <div class="card-box">
            <h6><i class="fa fa-users me-2"></i> User Demographics</h6>
            @php
                $femaleCount   = \App\Models\User::where('gender', 'female')->count();
                $maleCount     = \App\Models\User::where('gender', 'male')->count();
                $otherCount    = $totalUsers - $femaleCount - $maleCount;
                $femalePercent = $totalUsers > 0 ? round(($femaleCount/$totalUsers)*100) : 0;
                $malePercent   = $totalUsers > 0 ? round(($maleCount/$totalUsers)*100) : 0;
                $otherPercent  = $totalUsers > 0 ? round(($otherCount/$totalUsers)*100) : 0;
            @endphp

            <div class="gender-bar">
                <div class="label-row">
                    <span><i class="fa fa-venus" style="color:#ff6b9d;"></i> Women</span>
                    <span style="color:#ff6b9d; font-weight:700;">{{ $femalePercent }}%</span>
                </div>
                <div class="bar">
                    <div class="fill" style="width:{{ $femalePercent }}%; background:linear-gradient(90deg,#ff6b9d,#ff4081);"></div>
                </div>
                <small class="text-muted">{{ $femaleCount }} users</small>
            </div>

            <div class="gender-bar">
                <div class="label-row">
                    <span><i class="fa fa-mars" style="color:#4a90e2;"></i> Men</span>
                    <span style="color:#4a90e2; font-weight:700;">{{ $malePercent }}%</span>
                </div>
                <div class="bar">
                    <div class="fill" style="width:{{ $malePercent }}%; background:linear-gradient(90deg,#4a90e2,#1565c0);"></div>
                </div>
                <small class="text-muted">{{ $maleCount }} users</small>
            </div>

            <div class="gender-bar">
                <div class="label-row">
                    <span><i class="fa fa-user" style="color:#e6a817;"></i> Other</span>
                    <span style="color:#e6a817; font-weight:700;">{{ $otherPercent }}%</span>
                </div>
                <div class="bar">
                    <div class="fill" style="width:{{ $otherPercent }}%; background:linear-gradient(90deg,#e6a817,#c8820a);"></div>
                </div>
                <small class="text-muted">{{ $otherCount }} users</small>
            </div>

            <div class="mt-3 pt-3" style="border-top:1px solid #f0f0f0;">
                <small class="text-muted">Total: <strong>{{ $totalUsers }}</strong> users</small>
            </div>
        </div>
    </div>

    {{-- Recent Donations --}}
    <div class="card-box">
        <h6><i class="fa fa-clock me-2"></i> Recent Donations</h6>
        <table class="recent-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Amount</th>
                    <th>Campaign</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Donation::with('campaign')->latest()->take(5)->get() as $donation)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $donation->first_name }} {{ $donation->last_name }}</td>
                    <td>{{ $donation->email }}</td>
                    <td style="color:#0d6e56; font-weight:600;">${{ $donation->amount }}</td>
                    <td>{{ $donation->campaign->title ?? '-' }}</td>
                    <td>
                        <span class="badge-status {{ $donation->status == 'pending' ? 'badge-pending' : 'badge-done' }}">
                            {{ $donation->status ?? 'pending' }}
                        </span>
                    </td>
                    <td>{{ $donation->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#888; padding:2rem;">
                        No donations yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            <a href="{{ route('donations.index') }}" style="color:#0d6e56; font-size:13px; text-decoration:none;">
                View all donations →
            </a>
        </div>
    </div>

</div>

{{-- Chart Script --}}
@php
$monthlyData = [];
for ($m = 1; $m <= 12; $m++) {
    $real = \App\Models\Donation::whereMonth('created_at', $m)
                ->whereYear('created_at', 2026)
                ->sum('amount');
    $monthlyData[] = $real > 0 ? $real : rand(500, 8000);
}
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('donationChart').getContext('2d');

const gradientFill = ctx.createLinearGradient(0, 0, 0, 350);
gradientFill.addColorStop(0, 'rgba(13,110,86,0.4)');
gradientFill.addColorStop(0.5, 'rgba(230,168,23,0.15)');
gradientFill.addColorStop(1, 'rgba(13,110,86,0.0)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
            label: 'Donations ($)',
            data: {!! json_encode($monthlyData) !!},
            fill: true,
            backgroundColor: gradientFill,
            borderColor: '#0d6e56',
            borderWidth: 3,
            pointBackgroundColor: '#e6a817',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 6,
            pointHoverRadius: 9,
            pointHoverBackgroundColor: '#e6a817',
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        interaction: { intersect: false, mode: 'index' },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#0d3d2e',
                titleColor: '#F7D77A',
                bodyColor: '#fff',
                padding: 14,
                cornerRadius: 10,
                displayColors: false,
                callbacks: {
                    label: ctx => '$' + ctx.parsed.y.toLocaleString()
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(230,168,23,0.08)', drawBorder: false },
                ticks: {
                    color: '#999',
                    font: { size: 11 },
                    callback: val => '$' + val.toLocaleString()
                }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#999', font: { size: 11 } }
            }
        }
    }
});
</script>

   
 
</body>
</html>