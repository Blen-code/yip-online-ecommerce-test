@extends('layouts.app')
@section('title', 'Order Confirmed')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="card border-0 shadow-sm rounded-4 p-5">
                <div class="mb-4">
                    <div style="width:80px;height:80px;background:#d4edda;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                        <i class="bi bi-check-lg text-success" style="font-size:2.5rem;"></i>
                    </div>
                </div>
                <h2 class="fw-bold" style="font-family:'Syne',sans-serif;">Order Confirmed! 🎉</h2>
                <p class="text-muted mt-2">Thank you for your purchase. Your order has been received and is being processed.</p>

                <div class="card bg-light border-0 rounded-3 p-3 mt-4 text-start">
                    <div class="row g-2">
                        <div class="col-6">
                            <small class="text-muted d-block">Order ID</small>
                            <strong>#{{ $order->id }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Total Paid</small>
                            <strong class="text-success">{{ $order->formatted_total }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Payment Ref</small>
                            <strong class="text-muted small">{{ $order->payment_reference }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-3 text-start">
                    <h6 class="fw-bold">Items Ordered</h6>
                    @foreach($order->items as $item)
                    <div class="d-flex justify-content-between py-1 border-bottom small">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>₦{{ number_format($item->subtotal, 2) }}</span>
                    </div>
                    @endforeach
                </div>

                <div class="d-flex gap-3 justify-content-center mt-5 flex-wrap">
                    <a href="{{ route('orders.index') }}" class="btn btn-brand btn-lg">
                        <i class="bi bi-receipt me-1"></i>My Orders
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg">
                        <i class="bi bi-grid me-1"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection