@extends('layouts.app')

@section('title', 'Products')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endpush

@section('content')
<div class="container-fluid my-4">
    <!-- Search Bar -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" id="searchForm" class="d-flex gap-2 align-items-end" action="{{ route('products.search') }}" data-keyword-route="{{ route('products.search') }}" data-exact-route="{{ route('products.exact') }}" data-fulltext-route="{{ route('products.fulltext') }}">
                        <div class="flex-grow-1">
                            <label for="searchInput" class="form-label mb-1"><strong>Search Products</strong></label>
                            <input 
                                type="text" 
                                id="searchInput"
                                name="q" 
                                class="form-control" 
                                placeholder="Search products..."
                                value="{{ $search ?? '' }}"
                            >
                        </div>
                        <div>
                            <label for="searchMode" class="form-label mb-1"><strong>Search Mode</strong></label>
                            <select name="mode" id="searchMode" class="form-select">
                                <option value="keyword" {{ (isset($exact) || isset($fulltext)) ? '' : 'selected' }}>Keyword</option>
                                <option value="exact" {{ isset($exact) ? 'selected' : '' }}>Exact Match</option>
                                <option value="fulltext" {{ isset($fulltext) ? 'selected' : '' }}>Full-text</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary h-100">Search</button>
                    </form>
                    @if(isset($search) && $search)
                        <p class="text-muted small mt-2">
                            Results for "<strong>{{ $search }}</strong>"
                            @if(isset($exact))
                                (Exact Match)
                            @elseif(isset($fulltext))
                                (Full-text Search)
                            @else
                                (Keyword Search)
                            @endif
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <aside class="col-md-2 mb-4 mb-md-0">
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
            <div class="row g-3">
                @forelse ($products as $product)
                    <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                        <div class="card h-100 d-flex flex-column">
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
                                    <p class="text-muted small mb-1 product-category">{{ $product->category->name }}</p>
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
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
