@extends('layouts.app')

@section('title', 'Products')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endpush

@section('content')
<div class="container-fluid my-4 row">
    <aside class="col-md-2">
        <div class="card">
            <div class="card-header"><strong>Categories</strong></div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item {{ request('category') ? '' : 'active' }}">
                    <a href="{{ route('products.index') }}" class="text-decoration-none text-black">All</a>
                </li>
                @foreach($categories as $category)
                    <li class="list-group-item {{ request('category') == $category->id ? 'active' : '' }}">
                        <a href="{{ route('products.index', ['category' => $category->id]) }}" class="text-decoration-none text-black">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
    <div class="col-md-10">
        <div class="row g-3" id="productsContainer">
            @forelse ($products as $product)
                <div class="col-lg-2">
                    <div class="card">
                        <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="text-truncate">{{ $product->description }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-primary">€{{ number_format($product->price, 2) }}</strong>
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">
                        @if(isset($search) && $search)
                            No products found for "{{ $search }}"
                        @else
                            No products available.
                        @endif
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4" id="paginationContainer">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
