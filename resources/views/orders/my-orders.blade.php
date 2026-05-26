@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4" style="font-family:'Syne',sans-serif;">
        <i class="bi bi-receipt me-2"></i>My Orders
    </h1>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-receipt" style="font-size:4rem;color:#ccc;"></i>
            <h4 class="mt-3 text-muted">No orders yet</h4>
            <a href="{{ route('products.index') }}" class="btn btn-brand mt-2">Start Shopping</a>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-3">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4 py-3">Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td class="ps-4 fw-bold">#{{ $order->id }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->items()->count() }} item(s)</td>
                            <td class="fw-bold text-success">{{ $order->formatted_total }}</td>
                            <td>
                                <span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-dark">
                                    View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection