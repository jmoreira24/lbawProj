@extends('layouts.app')

@section('title', 'Purchase History')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')
<div class="container my-4 wide-container">
    <h4 class="fw-bold mb-4">Purchase History</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($orders) === 0)
        <div class="alert alert-info">You haven't placed any orders yet. <a href="{{ route('products.index') }}">Start shopping</a></div>
    @else
        <div class="table-responsive" style="border-radius: 0.375rem; overflow: hidden;">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">Order ID</th>
                        <th class="text-center">Order Date</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Items</th>
                        <th class="text-center">Total</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="text-center">#{{ $order->id }}</td>
                            <td class="text-center">{{ is_object($order->creation_date) ? $order->creation_date->format('d M Y') : $order->creation_date }}</td>
                            <td class="text-center">
                                <span class="badge 
                                    @if($order->status === 'processing') bg-warning
                                    @elseif($order->status === 'ready_for_shipment') bg-info
                                    @elseif($order->status === 'shipped') bg-primary
                                    @elseif($order->status === 'delivered') bg-success
                                    @elseif($order->status === 'cancelled') bg-danger
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="text-center">{{ $order->orderItems->count() }} item(s)</td>
                            <td class="text-center">€{{ number_format($order->total_price, 2) }}</td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#orderModal{{ $order->id }}">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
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
                                <strong>Order Date:</strong> {{ is_object($order->creation_date) ? $order->creation_date->format('d M Y') : $order->creation_date }}
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <span class="badge 
                                    @if($order->status === 'processing') bg-warning
                                    @elseif($order->status === 'ready_for_shipment') bg-info
                                    @elseif($order->status === 'shipped') bg-primary
                                    @elseif($order->status === 'delivered') bg-success
                                    @elseif($order->status === 'cancelled') bg-danger
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </div>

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
                                            <td>{{ $item->product->name }}</td>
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

        <div class="table-responsive">
            <div class="table-container">
                <div class="table-cell"></div>
                <div class="table-cell"></div>
                <div class="table-cell"></div>
                <div class="table-cell"></div>
                <div class="table-cell"></div>
                <div class="table-cell">
                    <a href="{{ route('products.index') }}" class="btn btn-success btn-sm">Continue Shopping</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
