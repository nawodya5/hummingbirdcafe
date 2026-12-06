@php($prefix = $prefix ?? 'product')

<div class="form-error-summary alert alert-danger d-none" role="alert"></div>

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label" for="{{ $prefix }}Name">Name</label>
        <input type="text" class="form-control" id="{{ $prefix }}Name" name="name"
            value="{{ old('name', $product->name ?? '') }}" maxlength="150" required>
        <div class="invalid-feedback" data-error-for="name"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="{{ $prefix }}Category">Category</label>
        <select class="form-select" id="{{ $prefix }}Category" name="product_category_id" required>
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('product_category_id', $product->product_category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}{{ $category->is_active ? '' : ' (inactive)' }}
                </option>
            @endforeach
        </select>
        <div class="invalid-feedback" data-error-for="product_category_id"></div>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="{{ $prefix }}Price">Price (LKR)</label>
        <div class="input-group">
            <span class="input-group-text">LKR</span>
            <input type="number" class="form-control" id="{{ $prefix }}Price" name="price"
                value="{{ old('price', $product->price ?? '') }}" min="0" max="9999999.99" step="0.01" required>
        </div>
        <div class="invalid-feedback d-block" data-error-for="price"></div>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input type="hidden" name="is_available" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="{{ $prefix }}IsAvailable"
                name="is_available" value="1" @checked(old('is_available', $product->is_available ?? true))>
            <label class="form-check-label" for="{{ $prefix }}IsAvailable">Available to customers</label>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="{{ $prefix }}Image">Image</label>
        <input type="file" class="form-control" id="{{ $prefix }}Image" name="image" accept="image/jpeg,image/png,image/webp"
            data-image-input data-preview="#{{ $prefix }}ImagePreview">
        <div class="invalid-feedback" data-error-for="image"></div>
        <div class="form-text">JPG, PNG or WebP. Maximum 2 MB.</div>
    </div>

    <div class="col-12">
        <label class="form-label" for="{{ $prefix }}Description">Description</label>
        <textarea class="form-control" id="{{ $prefix }}Description" name="description" rows="4" maxlength="2000"
            placeholder="Describe the item, ingredients or serving size">{{ old('description', $product->description ?? '') }}</textarea>
        <div class="invalid-feedback" data-error-for="description"></div>
    </div>

    <div class="col-12">
        <label class="form-label">Image preview</label>
        <div>
            <img id="{{ $prefix }}ImagePreview" alt="Product image preview"
                class="image-preview @if (! ($product->image_path ?? null)) d-none @endif"
                @if ($product->image_path ?? null) src="{{ asset('storage/'.$product->image_path) }}" @endif>
        </div>
    </div>
</div>
