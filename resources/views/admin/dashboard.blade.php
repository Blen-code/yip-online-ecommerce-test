@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- Stats Cards --}}
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:52px;height:52px;background:#d4edda;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-currency-dollar text-success fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Revenue</div>
                    <div class="fw-bold fs-5">₦{{ number_format($stats['total_revenue'], 0) }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:52px;height:52px;background:#cfe2ff;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-receipt text-primary fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Orders</div>
                    <div class="fw-bold fs-5">{{ $stats['total_orders'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:52px;height:52px;background:#fff3cd;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-box-seam text-warning fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Products</div>
                    <div class="fw-bold fs-5">{{ $stats['total_products'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div style="width:52px;height:52px;background:#f8d7da;border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-people text-danger fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small">Customers</div>
                    <div class="fw-bold fs-5">{{ $stats['total_users'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Orders --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">Order</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recent_orders as $order)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none fw-bold">
                                        #{{ $order->id }}
                                    </a>
                                </td>
                                <td>{{ $order->user->name ?? '—' }}</td>
                                <td class="text-success fw-semibold">{{ $order->formatted_total }}</td>
                                <td><span class="badge bg-{{ $order->status_badge }}">{{ ucfirst($order->status) }}</span></td>
                                <td class="text-muted small">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Stock Alert --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                    <h5 class="fw-bold mb-0">⚠️ Low Stock</h5>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-dark">Manage</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse($low_stock as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="small fw-semibold">{{ $product->name }}</span>
                        <span class="badge bg-{{ $product->stock == 0 ? 'danger' : 'warning text-dark' }}">
                            {{ $product->stock }} left
                        </span>
                    </li>
                    @empty
                    <li class="list-group-item text-muted small text-center py-4">All products well-stocked ✅</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mt-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Quick Actions</h6>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.create') }}" class="btn btn-brand">
                        <i class="bi bi-plus-circle me-1"></i>Add Product
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="btn btn-outline-warning">
                        <i class="bi bi-clock me-1"></i>Pending Orders ({{ $stats['pending_orders'] }})
                    </a>
                    <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" class="btn btn-outline-success">
                        <i class="bi bi-check-circle me-1"></i>Paid Orders ({{ $stats['paid_orders'] }})
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection