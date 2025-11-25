@extends('layouts.app')

@section('content')
<h1>Checkout</h1>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form action="{{ route('checkout.place') }}" method="POST">
    @csrf
    <label>Payment Method</label>
    <input type="text" name="payment_method" required>

    <label>Billing Address</label>
    <input type="text" name="billing_address" required>

    <label>Shipping Address</label>
    <input type="text" name="shipping_address" required>

    <h2>Cart Summary</h2>
    <ul>
        @foreach($cartItems as $item)
            <li>{{ $item->product->name }} x {{ $item->quantity }} = {{ $item->price * $item->quantity }}</li>
        @endforeach
    </ul>

    <button type="submit">Place Order</button>
</form>
@endsection
