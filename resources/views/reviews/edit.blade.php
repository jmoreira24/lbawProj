@extends('layouts.app')

@section('title', 'Edit Review - ' . $product->name)

@section('content')
<div class="container my-5">
    <div class="col-md-10 mx-auto">
        <div class="mb-4">
            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary">← Back to Product</a>
        </div>

        <h3 class="fw-bold mb-4">Edit Your Review: {{ $product->name }}</h3>

        <!-- Edit Form (Similar to Create) -->
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Update Your Review</h5>
            <form id="reviewFormElement" method="POST" action="{{ route('reviews.update', $review->id) }}" data-review-id="{{ $review->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="rating" class="form-label">Rating</label>
                    <select class="form-select @error('rating') is-invalid @enderror" id="rating" name="rating" required>
                        <option value="">Select a rating...</option>
                        <option value="5" {{ old('rating', $review->rating) == 5 ? 'selected' : '' }}>★★★★★ Excellent</option>
                        <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>★★★★☆ Good</option>
                        <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>★★★☆☆ Average</option>
                        <option value="2" {{ old('rating', $review->rating) == 2 ? 'selected' : '' }}>★★☆☆☆ Poor</option>
                        <option value="1" {{ old('rating', $review->rating) == 1 ? 'selected' : '' }}>★☆☆☆☆ Terrible</option>
                    </select>
                    @error('rating')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                    >{{ old('content', $review->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Review</button>
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
