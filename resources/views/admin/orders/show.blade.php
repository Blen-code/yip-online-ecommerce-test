@extends('layouts.admin')
@section('title', 'Order #' . $order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0">Order #{{ $order->id }}</h4>
        <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Back to Orders
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Order Items --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Items Ordered</h5>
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
                    <span>Order Total</span>
                    <span class="text-success">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Update Order Status</h5>
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="d-flex gap-2 flex-wrap">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select" style="max-width:200px;">
                        @foreach(\App\Models\Order::statuses() as $s)
                            <option value="{{ $s }}" {{ $order->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-save me-1"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Order Meta --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Order Info</h6>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Status</dt>
                    <dd class="col-7"><span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></dd>
                    <dt class="col-5 text-muted">Payment</dt>
                    <dd class="col-7"><span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($order->payment_status) }}</span></dd>
                    <dt class="col-5 text-muted">Reference</dt>
                    <dd class="col-7 text-break">{{ $order->payment_reference ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Customer</dt>
                    <dd class="col-7">{{ $order->user->name ?? '—' }}</dd>
                </dl>
            </div>
        </div>

        {{-- Shipping --}}
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Shipping Address</h6>
                <p class="mb-1 fw-semibold">{{ $order->shipping_name }}</p>
                <p class="mb-1 text-muted small">{{ $order->shipping_email }}</p>
                <p class="mb-1 text-muted small">{{ $order->shipping_phone }}</p>
                <p class="mb-0 text-muted small">{{ $order->shipping_address }}</p>
                @if($order->notes)
                <hr>
                <p class="mb-0 small"><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection