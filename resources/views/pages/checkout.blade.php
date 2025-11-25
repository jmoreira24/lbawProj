@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cart.css') }}">
@endpush

@section('content')
<div class="container my-4">
    <h4 class="fw-bold">Order Summary</h4>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cartItems) === 0)
        <div class="alert alert-info">Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a></div>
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
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td class="cart-image-cell">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="img-fluid rounded">
                                @else
                                    <div class="bg-light rounded text-center no-image">No</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $item->name }}</strong>
                            </td>
                            <td class="text-center">€{{ number_format($item->price, 2) }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">€{{ number_format($item->quantity * $item->price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Total:</th>
                        <th class="text-center">€{{ number_format($totalPrice, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <form action="{{ route('checkout.place') }}" method="POST" class="mt-4">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="">Select a payment method</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="debit_card">Debit Card</option>
                            <option value="paypal">PayPal</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="billing_address" class="form-label">Billing Address</label>
                <input type="text" class="form-control" id="billing_address" name="billing_address" placeholder="Enter your billing address" required>
            </div>

            <div class="mb-3">
                <label for="shipping_address" class="form-label">Shipping Address</label>
                <input type="text" class="form-control" id="shipping_address" name="shipping_address" placeholder="Enter your shipping address" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">Back to Cart</a>
                <button type="submit" class="btn btn-success">Place Order</button>
            </div>
        </form>
    @endif
</div>
@endsection
