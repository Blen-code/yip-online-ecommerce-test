@extends('layouts.app')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">Order #{{ $order->id }}</h1>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back to Orders
        </a>
    </div>

    <div class="row gy-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Items</h5>
                    @foreach($order->items as $item)
                    <div class="d-flex align-items-center gap-3 py-3 border-bottom">
                        <img src="{{ $item->product ? $item->product->image_url : 'https://placehold.co/60x60/f7f7f5/999?text=img' }}"
                             width="60" height="60" style="object-fit:cover;border-radius:8px;"
                             onerror="this.src='https://placehold.co/60x60/f7f7f5/999?text=img'">
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ $item->product_name }}</div>
                            <div class="text-muted small">₦{{ number_format($item->unit_price, 2) }} × {{ $item->quantity }}</div>
                        </div>
                        <div class="fw-bold text-success">₦{{ number_format($item->subtotal, 2) }}</div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-between fw-bold fs-5 mt-3 pt-2">
                        <span>Total</span>
                        <span class="text-success">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Order Info</h5>
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted small">Status</dt>
                        <dd class="col-7"><span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></dd>
                        <dt class="col-5 text-muted small">Payment</dt>
                        <dd class="col-7"><span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($order->payment_status) }}</span></dd>
                        <dt class="col-5 text-muted small">Reference</dt>
                        <dd class="col-7 small">{{ $order->payment_reference ?? '—' }}</dd>
                        <dt class="col-5 text-muted small">Date</dt>
                        <dd class="col-7 small">{{ $order->created_at->format('d M Y, H:i') }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 mt-3">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Shipping To</h5>
                    <p class="mb-1"><strong>{{ $order->shipping_name }}</strong></p>
                    <p class="mb-1 text-muted small">{{ $order->shipping_email }}</p>
                    <p class="mb-1 text-muted small">{{ $order->shipping_phone }}</p>
                    <p class="mb-0 text-muted small">{{ $order->shipping_address }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection