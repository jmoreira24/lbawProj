@extends('layouts.admin')

@section('title', 'Review Moderation')

@section('content')
<div class="container-fluid">
    <h3 class="fw-bold mb-3">Review Moderation</h3>

    <div class="card">
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-12">
                    <input 
                        type="text" 
                        id="reviewSearchInput"
                        class="form-control" 
                        placeholder="Search by customer name"
                        value="{{ request('search') }}"
                    >
                </div>
            </div>
        </div>

        @if($reviews->count() > 0)
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="text-center">Product</th>
                        <th class="text-center">Customer</th>
                        <th class="text-center">Rating</th>
                        <th class="text-center">Content</th>
                        <th class="text-center">Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="reviewsTableBody">
                    @foreach($reviews as $review)
                        <tr>
                            <td class="text-center">{{ $review->product->name }}</td>
                            <td class="text-center">{{ $review->customer->name }}</td>
                            <td class="text-center">
                                <span class="badge" style="background-color: #e8e8e8; color: #666 !important; font-weight: bold;">
                                    @for($i = 0; $i < $review->rating; $i++)★@endfor
                                    <strong>{{ $review->rating }}/5</strong>
                                </span>
                            </td>
                            <td class="text-center">{{ Str::limit($review->content, 50) }}</td>
                            <td class="text-center">{{ $review->creation_date->format('d M Y') }}</td>

                            <td class="text-center">
                                <div class="action-buttons-group">
                                    <button 
                                        type="button" 
                                        class="btn btn-sm btn-primary view-review-btn" 
                                        data-review-id="{{ $review->id }}"
                                        data-review-content="{{ $review->content }}"
                                        data-review-rating="{{ $review->rating }}"
                                        data-customer-name="{{ $review->customer->name }}"
                                        data-product-name="{{ $review->product->name }}"
                                        data-creation-date="{{ $review->creation_date->format('d M Y H:i') }}"
                                    >
                                        View
                                    </button>
                                    <form 
                                        action="{{ route('admin.reviews.delete', $review->id) }}" 
                                        method="POST" 
                                        class="inline-form delete-review-form"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="btn btn-sm btn-danger delete-review-btn" 
                                            data-review-id="{{ $review->id }}"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="card-footer d-flex justify-content-between align-items-center mt-4">
                <nav aria-label="Page navigation" class="mt-3">
                    {{ $reviews->links() }}
                </nav>
            </div>
        @else
            <div class="card-body">
                <div class="alert alert-info mb-0">No reviews found.</div>
            </div>
        @endif
    </div>
</div>
@endsection

