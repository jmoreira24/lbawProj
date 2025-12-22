@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
<div class="container-fluid admin-container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Order Management</h2>
    </div>

    <div class="card mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="statusFilter" class="form-label">Status</label>
                    <select class="form-select" id="statusFilter" name="status">
                        <option value="">All statuses</option>
                        @foreach($statuses as $statusOption)
                            <option value="{{ $statusOption }}" {{ $statusFilter === $statusOption ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $statusOption)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 text-md-end">
                    <button type="submit" class="btn btn-primary">Apply Filter</button>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">Order ID</th>
                            <th>Customer</th>
                            <th class="text-center">Date</th>
                            <th class="text-center">Items</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="text-center">#{{ $order->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $order->customer?->name ?? 'Unknown' }}</div>
                                    <div class="text-muted">{{ $order->customer?->email ?? 'No email' }}</div>
                                </td>
                                <td class="text-center">
                                    {{ is_object($order->creation_date) ? $order->creation_date->format('d M Y') : $order->creation_date }}
                                </td>
                                <td class="text-center">{{ $order->orderItems->count() }}</td>
                                <td class="text-center">€{{ number_format($order->total_price, 2) }}</td>
                                <td class="text-center">
                                    <span class="text-center">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button"
                                            class="btn btn-sm btn-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#orderModal{{ $order->id }}">
                                        View
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center mt-4">
                <nav aria-label="Page navigation" class="mt-3">
                    {{ $orders->withQueryString()->links() }}
                </nav>
            </div>
        @else
            <div class="card-body">
                <div class="alert alert-info mb-0">No orders found for the selected filter.</div>
            </div>
        @endif
    </div>
</div>

@foreach($orders as $order)
    <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Order #{{ $order->id }} Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <strong>Customer:</strong> {{ $order->customer?->name ?? 'Unknown' }}
                    </div>
                    <div class="mb-3">
                        <strong>Status:</strong>
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </div>
                    <form method="POST"
                          action="{{ route('admin.orders.updateStatus', $order->id) }}"
                          class="d-flex justify-content-start gap-2 align-items-end">
                        @csrf
                        <div>
                            <label for="statusSelect{{ $order->id }}" class="form-label mb-1">Update Status</label>
                            <select id="statusSelect{{ $order->id }}" name="status" class="form-select form-select-sm w-auto">
                                @foreach($statuses as $statusOption)
                                    <option value="{{ $statusOption }}"
                                        {{ $order->status === $statusOption ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $statusOption)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>
                    </form>

                    <h6 class="mt-4 fw-bold">Order Items</h6>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">Unit Price</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product?->name ?? 'Unknown product' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-center">€{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-center">€{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Order Total:</th>
                                <th class="text-center">€{{ number_format($order->total_price, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
