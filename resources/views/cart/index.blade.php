@extends('layouts.app')
@section('title', 'Shopping Cart')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4" style="font-family:'Syne',sans-serif;">
        <i class="bi bi-bag me-2"></i>Your Cart
        @if(!empty($cart))
            <small class="text-muted fs-5 fw-normal">({{ collect($cart)->sum('quantity') }} items)</small>
        @endif
    </h1>

    @if(empty($cart))
        <div class="text-center py-5">
            <i class="bi bi-bag-x" style="font-size:5rem;color:#ccc;"></i>
            <h3 class="mt-3 text-muted">Your cart is empty</h3>
            <p class="text-muted">Browse our products and add something you love!</p>
            <a href="{{ route('products.index') }}" class="btn btn-brand btn-lg mt-2">
                <i class="bi bi-grid me-1"></i>Shop Now
            </a>
        </div>
    @else
    <div class="row gy-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th class="py-3 ps-4">Product</th>
                                    <th class="py-3">Price</th>
                                    <th class="py-3">Quantity</th>
                                    <th class="py-3">Subtotal</th>
                                    <th class="py-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $id => $item)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $item['image'] ? asset('images/products/'.$item['image']) : 'https://placehold.co/60x60/f7f7f5/999?text=img' }}"
                                                 width="60" height="60"
                                                 style="object-fit:cover;border-radius:8px;border:1px solid #e8e8e4;"
                                                 onerror="this.src='https://placehold.co/60x60/f7f7f5/999?text=img'">
                                            <div>
                                                <div class="fw-semibold">{{ $item['name'] }}</div>
                                                <small class="text-muted">Stock: {{ $item['stock'] }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>₦{{ number_format($item['price'], 2) }}</td>
                                    <td style="width:140px;">
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex gap-1">
                                            @csrf @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                                   min="1" max="{{ $item['stock'] }}"
                                                   class="form-control form-control-sm text-center" style="width:65px;"
                                                   onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="fw-bold" style="color:#1a7a4a;">
                                        ₦{{ number_format($item['price'] * $item['quantity'], 2) }}
                                    </td>
                                    <td>
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                </a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Clear all items?')">
                        <i class="bi bi-trash me-1"></i>Clear Cart
                    </button>
                </form>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                        <span>₦{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                        <span>Total</span>
                        <span style="color:#1a7a4a;">₦{{ number_format($total, 2) }}</span>
                    </div>

                    @auth
                        <a href="{{ route('checkout.index') }}" class="btn btn-brand w-100 btn-lg">
                            <i class="bi bi-credit-card me-1"></i>Proceed to Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-brand w-100 btn-lg">
                            <i class="bi bi-person me-1"></i>Login to Checkout
                        </a>
                        <p class="text-center text-muted small mt-2">
                            No account? <a href="{{ route('register') }}">Register here</a>
                        </p>
                    @endauth

                    <div class="mt-3 text-center text-muted small">
                        <i class="bi bi-shield-lock me-1 text-success"></i>
                        Secured by Paystack. Your payment details are safe.
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection