@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold" style="font-family:'Syne',sans-serif;">Create Account</h2>
                    <p class="text-muted">Join ShopLaravel and start shopping</p>
                </div>

                @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control form-control-lg @error('name') is-invalid @enderror"
                               placeholder="John Doe" required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control form-control-lg @error('email') is-invalid @enderror"
                               placeholder="you@example.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone <small class="text-muted">(optional)</small></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control form-control-lg @error('phone') is-invalid @enderror"
                               placeholder="08012345678">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password"
                               class="form-control form-control-lg @error('password') is-invalid @enderror"
                               placeholder="Min 8 characters" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control form-control-lg" placeholder="Repeat password" required>
                    </div>

                    <button type="submit" class="btn btn-brand w-100 btn-lg">
                        <i class="bi bi-person-check me-1"></i>Create Account
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted mb-0">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color:#1a7a4a;">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection