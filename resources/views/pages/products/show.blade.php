@extends('layouts.app')

@section('title', $product->name)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endpush

@section('content')
<div class="container my-4">
    <div class="row">
        <div class="col-md-6">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded">
            @else
                <div class="bg-light rounded p-5 text-center">No image</div>
            @endif
        </div>
        <div class="col-md-6">
            <h1>{{ $product->name }}</h1>
            @if($product->category)
                <p class="text-muted">Category: {{ $product->category->name }}</p>
            @endif
            <h3 class="text-primary">€{{ number_format($product->price, 2) }}</h3>
            <p>{{ $product->description }}</p>

            <div class="mt-4">
                <form method="post" action="#">
                    @csrf
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input id="quantity" name="quantity" type="number" value="1" min="1" class="form-control" style="max-width:120px;">
                    </div>
                    <button class="btn btn-primary">Add to cart</button>
                    <a href="{{ route('products.index') }}" class="btn btn-link">Back to products</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
