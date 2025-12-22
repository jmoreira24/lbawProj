@extends('layouts.app')

@section('title', $product->name)

@push('styles')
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
                        
                        <div id="stock-display" class="mb-3">
                            @if($product->stock > 0)
                                <p class="text-success fw-bold">
                                    <span id="stock-count">{{ $product->stock }}</span> in stock
                                </p>
                            @else
                                <p class="text-danger fw-bold">Out of stock</p>
                            @endif
                        </div>

                        <p>{{ $product->description }}</p>

                        <div class="mt-4 d-flex gap-2 align-items-start flex-wrap">

                            <form id="add-to-cart-form" method="post" action="{{ route('cart.add') }}" class="d-flex gap-2 align-items-center flex-wrap">
                                @csrf
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control quantity-input" style="width: 80px;">
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button id="add-to-cart-btn" class="btn btn-primary" @if($product->stock == 0) disabled @endif>Add to cart</button>
                            </form>

                            @auth
                                <button class="btn {{ \App\Http\Controllers\WishlistController::isInWishlist($product->id) ? 'btn-danger' : 'btn-primary' }} wishlist-btn"
                                        data-product-id="{{ $product->id }}"
                                        data-in-wishlist="{{ \App\Http\Controllers\WishlistController::isInWishlist($product->id) ? 1 : 0 }}">
                                    {{ \App\Http\Controllers\WishlistController::isInWishlist($product->id) ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                                </button>
                            @endauth

                        </div>
                            <a href="{{ route('products.index') }}" class="btn btn-link my-2">Back to products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="col-md-10 mx-auto">
        <h3 class="fw-bold mb-4">Customer Reviews</h3>

        @auth
            <div class="card mb-4 p-4 bg-light">
                <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#reviewForm">Write a Review</button>
            </div>

            <div class="collapse mb-4" id="reviewForm">
                <div class="card p-4">
                    <h5 class="fw-bold mb-3">Write Your Review</h5>
                    <form id="reviewFormElement" method="POST" action="{{ route('reviews.store', $product->id) }}" data-product-id="{{ $product->id }}">
                        @csrf

                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating</label>
                            <select class="form-select @error('rating') is-invalid @enderror" id="rating" name="rating" required>
                                <option value="">Select a rating...</option>
                                <option value="5" {{ old('rating') == 5 ? 'selected' : '' }}>★★★★★ Excellent</option>
                                <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>★★★★☆ Good</option>
                                <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>★★★☆☆ Average</option>
                                <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>★★☆☆☆ Poor</option>
                                <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>★☆☆☆☆ Terrible</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Your Review</label>
                            <textarea 
                                class="form-control @error('content') is-invalid @enderror" 
                                id="content" 
                                name="content" 
                                rows="5" 
                                placeholder="Share your thoughts about this product..."
                                required
                            >{{ old('content') }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#reviewForm">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-info mb-4">
                <a href="{{ route('login') }}">Login</a> to write a review for this product.
            </div>
        @endauth

        <div id="reviewsList">
            @include('partials.reviews-list', [
                'reviews' => $product->reviews()->orderBy('creation_date', 'desc')->paginate(3)
            ])
        </div>

        <div id="reviewsPaginationContainer" class="mt-4">
            {{ $product->reviews()->orderBy('creation_date', 'desc')->paginate(3)->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productId = {{ $product->id }};
    initReviewPagination(productId);
    initReviewForm(productId);
});

function initReviewForm(productId) {
    const reviewForm = document.getElementById('reviewFormElement');
    if (reviewForm) {
        reviewForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    // Reset form and close collapse
                    reviewForm.reset();
                    const collapse = document.getElementById('reviewForm');
                    if (collapse) {
                        collapse.classList.remove('show');
                    }
                    
                    // Reload reviews starting from page 1
                    loadReviews(productId, 1);
                } else {
                    const errors = await response.json();
                    console.error('Review submission error:', errors);
                }
            } catch (error) {
                console.error('Review form error:', error);
            }
        });
    }
}

function loadReviews(productId, page = 1) {
    const url = new URL(window.location.origin + `/products/${productId}/reviews-list`);
    url.searchParams.append('page', page);
    url.searchParams.append('ajax', '1');
    
    fetch(url.toString(), {
        headers: { 'Accept': 'application/json' }
    })
    .then(response => response.json())
    .then(data => {
        const reviewsContainer = document.getElementById('reviewsList');
        reviewsContainer.innerHTML = data.reviews;
        const paginationContainer = document.getElementById('reviewsPaginationContainer');
        paginationContainer.innerHTML = data.pagination;
        attachReviewPaginationHandlers(productId);
        const cleanUrl = url.toString().replace('&ajax=1', '').replace('?ajax=1', '');
        window.history.pushState({page: page}, '', cleanUrl);
    })
    .catch(error => console.error('Reviews pagination error:', error));
}

function attachReviewPaginationHandlers(productId) {
    const paginationLinks = document.querySelectorAll('#reviewsPaginationContainer .page-link');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const url = new URL(this.href);
            const page = url.searchParams.get('page') || 1;
            loadReviews(productId, page);
        });
    });
}

function initReviewPagination(productId) {
    attachReviewPaginationHandlers(productId);
}
</script>
@endpush
    </div>
</div>

@endsection

