@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid admin-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Admin Dashboard</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Add New Product
            </a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary">
                <i class="bi bi-tags me-1"></i> Add New Category
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Customers</div>
                    <div class="fs-3 fw-bold">{{ $totalCustomers }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Products</div>
                    <div class="fs-3 fw-bold">{{ $totalProducts }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Categories</div>
                    <div class="fs-3 fw-bold">{{ $totalCategories }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Orders This Month</div>
                    <div class="fs-3 fw-bold">{{ $ordersThisMonth }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Latest Orders</span>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th>Customer</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td class="text-center">#{{ $order->id }}</td>
                                            <td>{{ $order->customer?->name ?? 'N/A' }}</td>
                                            <td class="text-center">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                                            <td class="text-center">€{{ number_format($order->total_price, 2) }}</td>
                                            <td class="text-center">{{ $order->creation_date?->format('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-3 text-muted">No orders yet.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Low Stock</span>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-primary">View Products</a>
                </div>
                <div class="card-body p-0">
                    @if($lowStockProducts->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($lowStockProducts as $product)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ $product->name }}</span>
                                    <span class="text-muted">{{ $product->stock }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="p-3 text-muted">All products have healthy stock.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Latest Reviews</span>
                </div>
                <div class="card-body p-0">
                    @if($recentReviews->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($recentReviews as $review)
                                <li class="list-group-item">
                                    <div class="fw-semibold">
                                        {{ $review->customer?->name ?? 'Unknown' }}
                                        <span class="text-muted">· {{ $review->rating }}/5</span>
                                    </div>
                                    <div class="text-muted small">{{ $review->product?->name ?? 'Product' }}</div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="p-3 text-muted">No reviews yet.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
