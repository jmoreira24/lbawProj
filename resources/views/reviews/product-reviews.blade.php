@extends('layouts.app')

@section('title', 'Reviews - ' . $product->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8">
            <h2 class="fw-bold mb-4">Reviews for {{ $product->name }}</h2>

            @auth
                <div class="card mb-4 p-4 bg-light">
                    <p class="mb-0">
                        <a href="{{ route('reviews.create', $product->id) }}" class="btn btn-primary">Write a Review</a>
                    </p>
                </div>
            @else
                <div class="alert alert-info mb-4">
                    <a href="{{ route('login') }}">Login</a> to write a review for this product.
                </div>
            @endauth

            @forelse($reviews as $review)
                <div class="card mb-3 p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h5 class="fw-bold mb-1">{{ $review->customer->name }}</h5>
                            <div class="mb-2">
                                @for($i = 0; $i < $review->rating; $i++)
                                    ★
                                @endfor
                                @for($i = $review->rating; $i < 5; $i++)
                                    ☆
                                @endfor
                                <span class="text-muted ms-2">({{ $review->rating }}/5)</span>
                            </div>
                            <small class="text-muted">{{ $review->creation_date->format('d M Y') }}</small>
                        </div>
                        
                        @auth
                            @if(Auth::user()->id === $review->customer_id)
                                <div class="btn-group" role="group">
                                    <a href="{{ route('reviews.edit', $review->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('reviews.delete', $review->id) }}" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                    
                    <p class="mb-0">{{ $review->content }}</p>
                </div>
            @empty
                <div class="alert alert-info">
                    No reviews yet. Be the first to review this product!
                </div>
            @endforelse

            @if($reviews->hasPages())
                <nav aria-label="Page navigation" class="mt-4">
                    {{ $reviews->links() }}
                </nav>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">{{ $product->name }}</h5>
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" class="img-fluid rounded mb-3" alt="{{ $product->name }}">
                @endif
                <p class="text-muted mb-2">{{ $product->description }}</p>
                <p class="text-primary fw-bold mb-3">€{{ number_format($product->price, 2) }}</p>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-primary w-100">View Product</a>
            </div>
        </div>
    </div>
</div>
@endsection
