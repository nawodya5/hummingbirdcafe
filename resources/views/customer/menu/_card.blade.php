<div class="col-sm-6 col-lg-4 col-xl-3">
    <article class="card product-card">
        <a href="{{ route('menu.show', $product) }}" class="d-block" aria-label="View {{ $product->name }}">
            @if ($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}" class="product-image">
            @else
                <div class="product-image-placeholder"><i class="bi bi-cup-hot"></i></div>
            @endif
        </a>
        <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                <span class="product-category">{{ $product->category->name }}</span>
                <span class="price">LKR {{ number_format((float) $product->price, 2) }}</span>
            </div>
            <a href="{{ route('menu.show', $product) }}" class="text-reset">
                <h3 class="mb-1">{{ $product->name }}</h3>
            </a>
            @if ($product->description)
                <p class="small text-muted flex-grow-1 mb-0">{{ str()->limit($product->description, 84) }}</p>
            @endif
            <div class="mt-3 d-flex justify-content-between align-items-center">
                @if ($product->is_available)
                    <span class="status-badge status-available">Available</span>
                @else
                    <span class="status-badge status-unavailable">Unavailable</span>
                @endif
                <a href="{{ route('menu.show', $product) }}" class="btn btn-light btn-sm">Details</a>
            </div>
        </div>
    </article>
</div>
