@extends('layouts.app')
@section('title', 'Shop')

@section('content')

{{-- Hero --}}
<div style="background:linear-gradient(135deg,#0a0a0a 60%,#1a7a4a); padding:3.5rem 0 2.5rem;">
    <div class="container text-white text-center">
        <h1 style="font-family:'Syne',sans-serif;font-weight:800;font-size:2.8rem;">
            Quality Products, <span style="color:#22a05e;">Delivered.</span>
        </h1>
        <p class="lead mt-2 text-white-50">Browse our curated collection — electronics, fashion, home & more.</p>

        {{-- Search --}}
        <form action="{{ route('products.index') }}" method="GET" class="mt-4 d-flex justify-content-center gap-2 flex-wrap">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control form-control-lg w-auto" placeholder="Search products…"
                   style="min-width:280px;max-width:400px;">
            <button class="btn btn-brand btn-lg px-4" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
</div>

<div class="container py-5">
    <div class="row gy-4">

        {{-- Sidebar Filters --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="bi bi-funnel me-1"></i>Filter by Category</h6>
                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('products.index', array_merge(request()->except('category','page'), [])) }}"
                           class="btn btn-sm {{ !request('category') ? 'btn-brand' : 'btn-outline-secondary' }} text-start">
                            All Categories
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                               class="btn btn-sm {{ request('category') == $cat ? 'btn-brand' : 'btn-outline-secondary' }} text-start">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3"><i class="bi bi-sort-down me-1"></i>Sort By</h6>
                    <form action="{{ route('products.index') }}" method="GET">
                        @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                        @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Newest</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low → High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A–Z</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        {{-- Products Grid --}}
        <div class="col-md-9">
            @if(request('search') || request('category'))
                <div class="mb-3">
                    <small class="text-muted">
                        Showing {{ $products->total() }} result(s)
                        @if(request('search')) for "<strong>{{ request('search') }}</strong>"@endif
                        @if(request('category')) in <strong>{{ request('category') }}</strong>@endif
                        — <a href="{{ route('products.index') }}">Clear filters</a>
                    </small>
                </div>
            @endif

            @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No products found</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-brand mt-2">Browse All</a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4">
                    @foreach($products as $product)
                    <div class="col">
                        <div class="product-card h-100 d-flex flex-column">
                            <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     onerror="this.src='https://placehold.co/400x220/f7f7f5/999?text=No+Image'">
                            </a>
                            <div class="card-body d-flex flex-column p-3">
                                <span class="badge-category mb-2">{{ $product->category }}</span>
                                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                    <h6 class="fw-bold mb-1">{{ $product->name }}</h6>
                                </a>
                                <p class="text-muted small flex-grow-1">{{ Str::limit($product->description, 70) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span class="price">{{ $product->formatted_price }}</span>
                                    @if($product->isInStock())
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">In Stock</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Out of Stock</span>
                                    @endif
                                </div>
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-brand w-100" {{ !$product->isInStock() ? 'disabled' : '' }}>
                                        <i class="bi bi-bag-plus me-1"></i>Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $products->withQueryString()->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection