@if ($categories->isEmpty())
    <x-empty-state icon="bi-tags" title="No categories yet"
        message="Create your first category to start organising the menu." />
@else
    <div class="table-responsive">
        <table class="table table-hb">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Products</th>
                    <th>Order</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $category->name }}</div>
                            <div class="small text-muted">{{ $category->slug }}</div>
                        </td>
                        <td>{{ $category->products_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td>
                            @if ($category->is_active)
                                <span class="status-badge status-available">Active</span>
                            @else
                                <span class="status-badge status-inactive">Inactive</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button class="btn btn-light btn-sm" type="button" data-edit-category
                                    data-name="{{ $category->name }}"
                                    data-description="{{ $category->description }}"
                                    data-sort-order="{{ $category->sort_order }}"
                                    data-is-active="{{ $category->is_active ? 1 : 0 }}"
                                    data-update-url="{{ route('admin.categories.update', $category) }}"
                                    aria-label="Edit {{ $category->name }}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-light btn-sm" type="button"
                                    data-toggle-url="{{ route('admin.categories.toggle', $category) }}"
                                    aria-label="{{ $category->is_active ? 'Deactivate' : 'Activate' }} {{ $category->name }}"
                                    title="{{ $category->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="bi {{ $category->is_active ? 'bi-pause-circle' : 'bi-play-circle' }}"></i>
                                </button>
                                <button class="btn btn-light btn-sm text-danger" type="button" data-confirm-delete
                                    data-delete-url="{{ route('admin.categories.destroy', $category) }}"
                                    data-refresh-target="#categoryTable"
                                    data-confirm-message="Delete the category '{{ $category->name }}'? Categories that still contain products cannot be deleted."
                                    aria-label="Delete {{ $category->name }}" title="Delete">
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
        {{ $categories->links() }}
    </div>
@endif
