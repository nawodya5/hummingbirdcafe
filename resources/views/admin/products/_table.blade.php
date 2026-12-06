@if ($products->isEmpty())
    <x-empty-state icon="bi-cup-hot" title="No products found"
        message="Try changing the filters or add a new product.">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">Add a product</a>
    </x-empty-state>
@else
    <div class="table-responsive">
        <table class="table table-hb">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($product->image_path)
                                    <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}"
                                        class="product-thumb">
                                @else
                                    <span class="product-thumb-placeholder"><i class="bi bi-cup-hot"></i></span>
                                @endif
                                <div>
                                    <a class="fw-semibold text-reset"
                                        href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a>
                                    <div class="small text-muted">{{ $product->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td class="price">LKR {{ number_format((float) $product->price, 2) }}</td>
                        <td>
                            @if ($product->is_available)
                                <span class="status-badge status-available">Available</span>
                            @else
                                <span class="status-badge status-unavailable">Unavailable</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $product->updated_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.products.edit', $product) }}"
                                    aria-label="Edit {{ $product->name }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-light btn-sm" type="button"
                                    data-toggle-url="{{ route('admin.products.availability', $product) }}"
                                    aria-label="{{ $product->is_available ? 'Mark unavailable' : 'Mark available' }}"
                                    title="{{ $product->is_available ? 'Mark unavailable' : 'Mark available' }}">
                                    <i class="bi {{ $product->is_available ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                </button>
                                <button class="btn btn-light btn-sm text-danger" type="button" data-confirm-delete
                                    data-delete-url="{{ route('admin.products.destroy', $product) }}"
                                    data-refresh-target="#productTable"
                                    data-confirm-message="Delete the product '{{ $product->name }}'? This cannot be undone."
                                    aria-label="Delete {{ $product->name }}" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-3 border-top">
        {{ $products->links() }}
    </div>
@endif
