@extends('layouts.app')

@section('title', 'Products')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endpush

@section('content')
<div class="container my-4">
    <div class="row">
        <aside class="col-md-3 mb-4 mb-md-0">
            <div class="card">
                <div class="card-header">Categories</div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item {{ request('category') ? '' : 'active' }}">
                        <a href="{{ route('products.index') }}" class="text-decoration-none">All</a>
                    </li>
                    @foreach($categories as $category)
                        <li class="list-group-item {{ request('category') == $category->id ? 'active' : '' }}">
                            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="text-decoration-none">{{ $category->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Products</h2>
            </div>
            <div class="row g-3">
                @forelse ($products as $product)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->name }}">
                            @else
                                <div class="product-img placeholder bg-light d-flex align-items-center justify-content-center">
                                    <span class="text-muted">No image</span>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                @if($product->category)
                                    <p class="text-muted small mb-1">{{ $product->category->name }}</p>
                                @endif
                                <p class="card-text text-truncate">{{ $product->description }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <strong class="text-primary">€{{ number_format($product->price, 2) }}</strong>
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">No products available.</div>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
