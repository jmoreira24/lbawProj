@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">My Wishlist</h1>

    @if($items->count() > 0)
        <div class="row">
            @foreach($items as $item)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="{{ asset('storage/' . $item->product->image) }}" class="card-img-top" alt="{{ $item->product->name }}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item->product->name }}</h5>
                            <p class="card-text text-muted">{{ $item->product->description }}</p>
                            <p class="card-text fw-bold mt-auto">{{ $item->product->price }}€</p>
                            <div class="btn-group w-100" role="group">
                                <form action="{{ route('wishlist.remove') }}" method="POST" class="w-100">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                    <button type="submit" class="btn btn-danger w-100">Remove</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            You haven't added any products to your wishlist yet.
            <a href="{{ route('products.index') }}">Continue shopping</a>
        </div>
    @endif
</div>
@endsection
