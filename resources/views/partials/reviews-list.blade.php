@forelse($product->reviews()->orderBy('creation_date', 'desc')->paginate(5) as $review)
    <div class="card mb-3 p-4 review-item">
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
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#editReview{{ $review->id }}">Edit</button>
                        <form method="POST" action="{{ route('reviews.delete', $review->id) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>
        
        <p class="mb-0">{{ $review->content }}</p>

        <!-- Edit Review Form (Collapsible) -->
        @auth
            @if(Auth::user()->id === $review->customer_id)
                <div class="collapse mt-3" id="editReview{{ $review->id }}">
                    <div class="card p-4 bg-light">
                        <h6 class="fw-bold mb-3">Edit Your Review</h6>
                        <form class="review-edit-form" method="POST" action="{{ route('reviews.update', $review->id) }}" data-review-id="{{ $review->id }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="rating{{ $review->id }}" class="form-label">Rating</label>
                                <select class="form-select" id="rating{{ $review->id }}" name="rating" required>
                                    <option value="5" {{ $review->rating == 5 ? 'selected' : '' }}>★★★★★ Excellent</option>
                                    <option value="4" {{ $review->rating == 4 ? 'selected' : '' }}>★★★★☆ Good</option>
                                    <option value="3" {{ $review->rating == 3 ? 'selected' : '' }}>★★★☆☆ Average</option>
                                    <option value="2" {{ $review->rating == 2 ? 'selected' : '' }}>★★☆☆☆ Poor</option>
                                    <option value="1" {{ $review->rating == 1 ? 'selected' : '' }}>★☆☆☆☆ Terrible</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="content{{ $review->id }}" class="form-label">Your Review</label>
                                <textarea 
                                    class="form-control" 
                                    id="content{{ $review->id }}" 
                                    name="content" 
                                    rows="3" 
                                    required
                                >{{ $review->content }}</textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm">Update Review</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#editReview{{ $review->id }}">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endauth
    </div>
@empty
    <div class="alert alert-info">
        No reviews yet. Be the first to review this product!
    </div>
@endforelse
