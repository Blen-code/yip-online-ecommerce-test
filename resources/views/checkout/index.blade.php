@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4" style="font-family:'Syne',sans-serif;">
        <i class="bi bi-credit-card me-2"></i>Checkout
    </h1>

    <div class="row gy-4">
        {{-- Shipping Form --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Shipping Information</h5>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('checkout.initiate') }}" method="POST" id="checkout-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                   class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" placeholder="e.g. 08012345678" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Delivery Address <span class="text-danger">*</span></label>
                            <textarea name="address" rows="3"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="Street, City, State" required>{{ old('address', auth()->user()->address) }}</textarea>
                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Order Notes <small class="text-muted">(optional)</small></label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="Any special delivery instructions…">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100" id="pay-btn">
                            <i class="bi bi-lock me-1"></i>Pay ₦{{ number_format($total, 2) }} with Paystack
                        </button>

                        <p class="text-center text-muted small mt-3">
                            <i class="bi bi-shield-check text-success me-1"></i>
                            You'll be redirected to Paystack's secure payment page.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $item['image'] ? asset('images/products/'.$item['image']) : 'https://placehold.co/45x45/f7f7f5/999?text=img' }}"
                                 width="45" height="45" style="object-fit:cover;border-radius:6px;"
                                 onerror="this.src='https://placehold.co/45x45/f7f7f5/999?text=img'">
                            <div>
                                <div class="fw-semibold small">{{ $item['name'] }}</div>
                                <div class="text-muted small">× {{ $item['quantity'] }}</div>
                            </div>
                        </div>
                        <span class="fw-bold small">₦{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total</span>
                        <span style="color:#1a7a4a;">₦{{ number_format($total, 2) }}</span>
                    </div>
                    <div class="mt-3 text-muted small">
                        <i class="bi bi-info-circle me-1"></i>
                        Payment via Paystack — card, bank transfer, USSD accepted.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('checkout-form').addEventListener('submit', function() {
    const btn = document.getElementById('pay-btn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Redirecting to Paystack…';
});
</script>
@endpush