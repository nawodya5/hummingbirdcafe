<div data-result-count="{{ $products->total() }}">
    @if ($products->isEmpty())
        <x-empty-state icon="bi-cup-hot" title="No menu items found"
            message="Try a different search or choose another category." />
    @else
        <div class="row g-4">
            @foreach ($products as $product)
                @include('customer.menu._card', ['product' => $product])
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @endif
</div>
