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
            <ul class="list-group list-group-flush" id="categoryList">
                <li class="list-group-item {{ request('category') ? '' : 'active' }}">
                    <a href="#" class="text-decoration-none text-black category-link" data-category="">All</a>
                </li>
                @foreach($categories as $category)
                    <li class="list-group-item {{ request('category') == $category->id ? 'active' : '' }}">
                        <a href="#" class="text-decoration-none text-black category-link" data-category="{{ $category->id }}">{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
    <div class="col-md-10">
        <div class="row g-3" id="productsContainer">
            @include('partials.products-grid', ['products' => $products])
        </div>
        <div class="mt-4" id="paginationContainer">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
