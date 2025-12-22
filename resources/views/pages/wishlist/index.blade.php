@extends('layouts.app')

@section('title', 'Wishlist')

@section('content')
<div class="container my-4">
    <h4 class="fw-bold">My Wishlist</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($items->isEmpty())
        <div class="alert alert-info">Your wishlist is empty.</div>
    @else
        <div class="row">
            @foreach($items as $item)
                @php $product = $item; @endphp


                <div class="col-md-3 mb-4">
                    <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none text-dark">
                        <div class="card">

                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}">
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">€{{ number_format($product->price, 2) }}</p>
                            </div>

                        </div>
                    </a>

                    <form method="POST" action="{{ route('wishlist.remove') }}" class="mt-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">Remove</button>
                    </form>

                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
