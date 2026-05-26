@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="font-family:'Syne',sans-serif;">Welcome Back</h2>
                    <p class="text-muted">Sign in to your ShopLaravel account</p>
                </div>

                @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               placeholder="you@example.com" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password"
                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                    </div>
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-muted" for="remember">Remember me</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 btn-lg">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted mb-0">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color:#1a7a4a;">Register</a>
                </p>

                <div class="mt-4 p-3 bg-light rounded-3">
                    <small class="text-muted d-block fw-semibold mb-1">Demo Credentials:</small>
                    <small class="text-muted">Admin: admin@shop.com / password</small><br>
                    <small class="text-muted">Customer: customer@shop.com / password</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection