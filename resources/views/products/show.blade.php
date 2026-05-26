@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container py-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category]) }}">{{ $product->category }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row gy-5">
        {{-- Product Image --}}
        <div class="col-md-5">
            <div class="rounded-3 overflow-hidden border" style="background:#f7f7f5;">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                     class="w-100" style="max-height:420px;object-fit:contain;padding:2rem;"
                     onerror="this.src='https://placehold.co/500x420/f7f7f5/999?text=No+Image'">
            </div>
        </div>

        {{-- Product Info --}}
        <div class="col-md-7">
            <span class="badge-category" style="background:#f7f7f5;color:#555;font-size:.8rem;border-radius:20px;padding:3px 12px;">
                {{ $product->category }}
            </span>
            <h1 class="mt-2 fw-bold" style="font-family:'Syne',sans-serif;">{{ $product->name }}</h1>

            <div class="d-flex align-items-center gap-3 mt-3">
                <span class="fs-2 fw-bold" style="font-family:'Syne',sans-serif;color:#1a7a4a;">
                    {{ $product->formatted_price }}
                </span>
                @if($product->isInStock())
                    <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i>In Stock ({{ $product->stock }})</span>
                @else
                    <span class="badge bg-danger fs-6">Out of Stock</span>
                @endif
            </div>

            <p class="mt-4 text-muted lh-lg">{{ $product->description }}</p>

            <hr>

            @if($product->isInStock())
            <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3">
                @csrf
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="input-group" style="width:130px;">
                        <span class="input-group-text">Qty</span>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-brand btn-lg px-5">
                        <i class="bi bi-bag-plus me-1"></i>Add to Cart
                    </button>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-bag me-1"></i>View Cart
                    </a>
                </div>
            </form>
            @else
                <button class="btn btn-secondary btn-lg" disabled>Out of Stock</button>
            @endif

            <div class="mt-4 d-flex gap-4 flex-wrap">
                <span class="text-muted small"><i class="bi bi-shield-check me-1 text-success"></i>Secure Paystack Payment</span>
                <span class="text-muted small"><i class="bi bi-arrow-repeat me-1 text-success"></i>Easy Returns</span>
                <span class="text-muted small"><i class="bi bi-truck me-1 text-success"></i>Fast Delivery</span>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($related->isNotEmpty())
    <div class="mt-5">
        <h3 class="fw-bold mb-4" style="font-family:'Syne',sans-serif;">Related Products</h3>
        <div class="row row-cols-2 row-cols-md-4 g-4">
            @foreach($related as $rel)
            <div class="col">
                <div class="product-card h-100">
                    <a href="{{ route('products.show', $rel) }}">
                        <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}"
                             onerror="this.src='https://placehold.co/400x220/f7f7f5/999?text=No+Image'">
                    </a>
                    <div class="p-3">
                        <small class="text-muted">{{ $rel->category }}</small>
                        <h6 class="fw-bold mt-1">{{ $rel->name }}</h6>
                        <div class="price">{{ $rel->formatted_price }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection