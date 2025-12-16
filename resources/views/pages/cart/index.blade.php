@extends('layouts.app')

@section('title', 'Shopping Cart')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')
<div class="container my-4">
    <h4 class="fw-bold">Shopping Cart</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($items) === 0)
        <div class="alert alert-info">Your cart is empty.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th></th>
                        <th>Product</th>
                        <th class="text-center">Price</th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td class="cart-image-cell">
                                @if($item['product']->image_url)
                                    <img src="{{ $item['product']->image_url }}" alt="{{ $item['product']->name }}" class="img-fluid rounded">
                                @else
                                    <div class="bg-light rounded text-center no-image">No</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item['product']->name }}</strong>
                                <div class="text-muted small">{{ $item['product']->category?->name }}</div>
                                @if(isset($item['price_changed']) && $item['price_changed'])
                                    <div class="alert alert-warning py-1 px-2 mt-1 mb-0 small">
                                        <i class="bi bi-exclamation-triangle-fill"></i> 
                                        Price changed from <del>€{{ number_format($item['old_price'], 2) }}</del> to €{{ number_format($item['product']->price, 2) }}
                                    </div>
                                @endif
                            </td>
                            <td class="text-center">€{{ number_format($item['product']->price,2) }}</td>
                            <td class="text-center">
                                <div>
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" class="form-control d-inline-block cart-qty-input" data-product-id="{{ $item['product']->id }}" data-current-qty="{{ $item['quantity'] }}">
                                </div>
                            </td>
                            <td class="text-center line-total">€{{ number_format($item['line_total'],2) }}</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger cart-remove-btn" data-product-id="{{ $item['product']->id }}">Remove</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4"></th>
                        <th id="cart-total-amount" class="text-center">€{{ number_format($total,2) }}</th>
                        <th class="text-end">
                            <form id="cart-clear-form" method="POST" action="{{ route('cart.clear') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove All</button>
                            </form>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('products.index') }}" class="btn btn-link me-2">Continue shopping</a>
            <a href="{{ route('checkout.form') }}" class="btn btn-success">Checkout</a>
        </div>
    @endif
</div>
@endsection
