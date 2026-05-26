<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'YIP Online') — Blessing Store</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand-dark: #0a0a0a;
            --brand-green: #1a7a4a;
            --brand-green-light: #22a05e;
            --brand-gold: #d4a017;
            --brand-gray: #f7f7f5;
            --brand-border: #e8e8e4;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff;
            color: var(--brand-dark);
        }
        h1,h2,h3,h4,h5,h6,.navbar-brand { font-family: 'Syne', sans-serif; }

        /* ── Navbar ────────────────────────────────── */
        .navbar {
            background: var(--brand-dark) !important;
            padding: 0.9rem 0;
            border-bottom: 2px solid var(--brand-green);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #fff !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: var(--brand-green-light); }
        .nav-link { color: rgba(255,255,255,0.85) !important; font-weight: 500; }
        .nav-link:hover { color: var(--brand-green-light) !important; }
        .cart-badge {
            background: var(--brand-green);
            color: #fff;
            border-radius: 50%;
            font-size: 0.65rem;
            padding: 1px 5px;
            margin-left: 2px;
        }

        /* ── Buttons ───────────────────────────────── */
        .btn-brand {
            background: var(--brand-green);
            color: #fff;
            border: none;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: background .2s;
        }
        .btn-brand:hover { background: var(--brand-green-light); color: #fff; }
        .btn-dark-brand {
            background: var(--brand-dark);
            color: #fff;
            border: none;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
        }
        .btn-dark-brand:hover { background: #222; color: #fff; }

        /* ── Product Cards ─────────────────────────── */
        .product-card {
            border: 1px solid var(--brand-border);
            border-radius: 12px;
            overflow: hidden;
            transition: transform .22s, box-shadow .22s;
            background: #fff;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,.09);
        }
        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: var(--brand-gray);
        }
        .product-card .price {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            color: var(--brand-green);
            font-size: 1.15rem;
        }
        .badge-category {
            background: var(--brand-gray);
            color: #555;
            font-size: .75rem;
            border-radius: 20px;
            padding: 2px 10px;
        }

        /* ── Footer ─────────────────────────────────── */
        footer {
            background: var(--brand-dark);
            color: rgba(255,255,255,0.7);
            border-top: 2px solid var(--brand-green);
        }
        footer a { color: rgba(255,255,255,0.6); text-decoration: none; }
        footer a:hover { color: var(--brand-green-light); }

        /* ── Alert ──────────────────────────────────── */
        .toast-container { z-index: 9999; }

        /* ── Admin sidebar ──────────────────────────── */
        .admin-sidebar {
            background: var(--brand-dark);
            min-height: 100vh;
            padding-top: 1.5rem;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.7) !important;
            border-radius: 8px;
            padding: .6rem 1rem;
            margin-bottom: 2px;
        }
        .admin-sidebar .nav-link.active,
        .admin-sidebar .nav-link:hover {
            background: var(--brand-green);
            color: #fff !important;
        }
        .admin-sidebar .nav-link i { width: 1.4rem; }

        /* ── Misc ───────────────────────────────────── */
        .section-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2rem;
        }
        .table th { background: var(--brand-dark); color: #fff; font-family: 'Syne', sans-serif; }
        .table-hover tbody tr:hover { background: var(--brand-gray); }
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Navbar ── --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            YIP<span>Online Store</span>
        </a>

        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('products.index') }}">
                        <i class="bi bi-grid me-1"></i>Shop
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav align-items-center gap-1">
                {{-- Cart --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart.index') }}">
                        <i class="bi bi-bag me-1"></i>Cart
                        @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>

                @auth
                    {{-- Admin link --}}
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Admin
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">
                                <i class="bi bi-receipt me-1"></i>My Orders
                            </a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="bi bi-person me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-brand btn-sm px-3" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- ── Flash Messages ── --}}
@if(session('success') || session('error'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    @if(session('success'))
    <div class="toast show align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="toast show align-items-center text-bg-danger border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body fw-semibold"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    @endif
</div>
@endif

{{-- ── Page Content ── --}}
<main>
    @yield('content')
</main>

{{-- ── Footer ── --}}
<footer class="py-5 mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <h5 class="text-white fw-bold">YIP<span class="text-success">Online</span></h5>
                <p class="small mt-2">Your trusted online store for quality products across Nigeria. Powered by Laravel & Paystack. Built by Blencode (Blessing Paul)</p>
            </div>
            <div class="col-md-2">
                <h6 class="text-white mb-3">Shop</h6>
                <ul class="list-unstyled small">
                    <li><a href="{{ route('products.index') }}">All Products</a></li>
                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                </ul>
            </div>
            <div class="col-md-2">
                <h6 class="text-white mb-3">Account</h6>
                <ul class="list-unstyled small">
                    @auth
                        <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white mb-3">Payment</h6>
                <p class="small">We accept Paystack — secure payments via card, bank transfer, USSD & more.</p>
                <span class="badge bg-success">🔒 SSL Secured</span>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small mb-0">© {{ date('Y') }} YIP Online Limited. A Test Ecommerce Built By Blessing Paul.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Auto-hide toasts after 4s
document.querySelectorAll('.toast').forEach(t => {
    setTimeout(() => {
        const toast = bootstrap.Toast.getOrCreateInstance(t);
        toast.hide();
    }, 4000);
});
</script>

@stack('scripts')
</body>
</html>