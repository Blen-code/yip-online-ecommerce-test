<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title', 'Dashboard') | ShopLaravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --brand-dark:#0a0a0a; --brand-green:#1a7a4a; --brand-green-light:#22a05e; --brand-gray:#f7f7f5; }
        body { font-family:'DM Sans',sans-serif; background:var(--brand-gray); }
        h1,h2,h3,h4,h5,h6 { font-family:'Syne',sans-serif; }
        .sidebar { width:240px; min-height:100vh; background:var(--brand-dark); position:fixed; top:0; left:0; z-index:100; padding-top:1rem; }
        .sidebar-brand { font-family:'Syne',sans-serif; font-weight:800; font-size:1.3rem; color:#fff; padding:1rem 1.2rem 1.5rem; display:block; text-decoration:none; border-bottom:1px solid rgba(255,255,255,.1); }
        .sidebar-brand span { color:var(--brand-green-light); }
        .sidebar .nav-link { color:rgba(255,255,255,.7); border-radius:8px; margin:2px 8px; padding:.55rem .85rem; font-size:.9rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background:var(--brand-green); color:#fff; }
        .sidebar .nav-link i { width:1.4rem; }
        .main-content { margin-left:240px; padding:2rem; }
        .topbar { background:#fff; border-bottom:1px solid #e8e8e4; padding:.8rem 2rem; display:flex; justify-content:space-between; align-items:center; margin-left:240px; position:sticky; top:0; z-index:99; }
        .table th { background:var(--brand-dark); color:#fff; }
        .stat-card { border-radius:12px; border:none; }
        .btn-brand { background:var(--brand-green); color:#fff; border:none; font-family:'Syne',sans-serif; font-weight:600; }
        .btn-brand:hover { background:var(--brand-green-light); color:#fff; }
        @media(max-width:768px) {
            .sidebar { width:100%; min-height:auto; position:relative; }
            .main-content, .topbar { margin-left:0; }
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">Shop<span>Laravel</span> <small class="d-block text-muted fs-6 fw-normal">Admin Panel</small></a>
    <nav class="nav flex-column mt-2">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
            <i class="bi bi-box-seam"></i> Products
        </a>
        <a class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-receipt"></i> Orders
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people"></i> Users
        </a>
        <hr class="border-secondary mx-2">
        <a class="nav-link" href="{{ route('home') }}" target="_blank">
            <i class="bi bi-shop"></i> View Store
        </a>
        <form action="{{ route('logout') }}" method="POST" class="mx-2 mt-1">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent text-danger w-100 text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </nav>
</div>

{{-- Topbar --}}
<div class="topbar">
    <h6 class="mb-0 fw-bold">@yield('title', 'Dashboard')</h6>
    <span class="text-muted small"><i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}</span>
</div>

{{-- Main Content --}}
<div class="main-content">

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>