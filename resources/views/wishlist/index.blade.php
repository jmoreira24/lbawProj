@extends('layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">My Wishlist</h1>

    @if($items->count() > 0)
        <div class="row">
            @foreach($items as $item)
                <div class="col-md-3 mb-4">
                    <div class="card h-100 d-flex flex-column">
                        <img src="{{ asset('storage/' . $item->product->image) }}" class="card-img-top" alt="{{ $item->product->name }}" style="height: 250px; object-fit: cover;">
                        <div class="card-body d-flex flex-column flex-grow-1">
                            <h5 class="card-title">{{ $item->product->name }}</h5>
                            <p class="card-text text-muted flex-grow-1">{{ $item->product->description }}</p>
                            <p class="card-text fw-bold mb-3">{{ $item->product->price }}€</p>
                            <form action="{{ route('wishlist.remove') }}" method="POST" class="w-100">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                                <button type="submit" class="btn btn-danger w-100">Remove</button>
                            </form>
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
