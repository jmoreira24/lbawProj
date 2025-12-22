@forelse ($products as $product)
    <div class="col-lg-2">
        <div class="card">
            <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->name }}">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="text-truncate">{{ $product->description }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <strong class="text-primary">€{{ number_format($product->price, 2) }}</strong>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary">View</a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="alert alert-info">
            No products available.
        </div>
    </div>
@endforelse
