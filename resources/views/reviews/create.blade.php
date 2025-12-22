@extends('layouts.app')

@section('title', 'Write Review - ' . $product->name)

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-4">Review: {{ $product->name }}</h2>

            <form method="POST" action="{{ route('reviews.store', $product->id) }}" class="card p-4">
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
                    >{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
