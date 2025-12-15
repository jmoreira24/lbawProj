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

                        <div class="mt-4 d-flex gap-2 align-items-start flex-wrap">

                            {{-- Add to cart --}}
                            <form id="add-to-cart-form" method="post" action="{{ route('cart.add') }}" class="d-flex gap-2 align-items-center flex-wrap">
                                @csrf
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control quantity-input" style="width: 80px;">
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button id="add-to-cart-btn" class="btn btn-primary" @if($product->stock == 0) disabled @endif>Add to cart</button>
                            </form>

                            {{-- Add / Remove from Wishlist --}}
                            <button class="btn {{ \App\Http\Controllers\WishlistController::isInWishlist($product->id) ? 'btn-danger' : 'btn-outline-primary' }} wishlist-btn"
                                    data-product-id="{{ $product->id }}"
                                    data-in-wishlist="{{ \App\Http\Controllers\WishlistController::isInWishlist($product->id) ? 1 : 0 }}">
                                {{ \App\Http\Controllers\WishlistController::isInWishlist($product->id) ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                            </button>


                            {{-- Back to products --}}
                            <a href="{{ route('products.index') }}" class="btn btn-link">Back to products</a>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

