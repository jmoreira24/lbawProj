@extends('layouts.app')

@section('title', $product->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
    <link rel="stylesheet" href="{{ asset('css/product-detail.css') }}">
@endpush

@section('content')
<div class="container my-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="product-detail-card">
                <div class="row">
                    <div class="col-md-6">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded">
                        @else
                            <div class="bg-light rounded p-5 text-center no-image">No image</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h1>{{ $product->name }}</h1>
                        @if($product->category)
                            <p class="text-muted">Category: {{ $product->category->name }}</p>
                        @endif
                        <h3 class="text-primary">€{{ number_format($product->price, 2) }}</h3>
                        <p>{{ $product->description }}</p>

                        <div class="mb -3">
                            <button
                                class="btn btn-link p-0 small"
                                type="button"
                                data-bs-toggle="collapse"
                                databs-target="#productHelp"
                                aria-expanded="false"
                                aria-controls="productHelp"
                            >
                                Need help with this product?
                            </button>
                            <div class="collapse show small text-muted mt-1" id="productHelp">
                                <ul class="mb-0">
                                    <li>Use the <strong>Quantity</strong> field to specify how many units you want to add to your cart.</li>
                                    <li>you can only add up to <strong>{{ $product->stock }}</strong> units of this product to your cart, according to the current stock.</li>
                                    <li> If you enter an invalid quantity, an error message will be displayed.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mt-4">
                            <form id="add-to-cart-form" method="post" action="{{ route('cart.add') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input 
                                        id="quantity" 
                                        name="quantity" 
                                        type="number" 
                                        value="1" 
                                        min="1" 
                                        max="{{ $product->stock }}" 
                                        class="form-control quantity-input"
                                        placeholder="Enter the quantity you would like to add"
                                    >

                                    @if($product->stock == 0)
                                        <small class="text-danger">Out of stock</small>
                                    @else
                                        <small class="text-muted">{{ $product->stock }} in stock</small>
                                    @endif
                                </div>
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button id="add-to-cart-btn" class="btn btn-primary" @if($product->stock == 0) disabled @endif>Add to cart</button>
                                <a href="{{ route('products.index') }}" class="btn btn-link">Back to products</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
