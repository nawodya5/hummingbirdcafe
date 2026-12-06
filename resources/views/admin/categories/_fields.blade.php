@php($prefix = $prefix ?? 'category')

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="{{ $prefix }}Name">Name</label>
        <input type="text" class="form-control" id="{{ $prefix }}Name" name="name"
            value="{{ old('name', $category->name ?? '') }}" maxlength="100" required>
        <div class="invalid-feedback" data-error-for="name"></div>
    </div>

    <div class="col-md-3">
        <label class="form-label" for="{{ $prefix }}SortOrder">Sort order</label>
        <input type="number" class="form-control" id="{{ $prefix }}SortOrder" name="sort_order"
            value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" max="9999" step="1">
        <div class="invalid-feedback" data-error-for="sort_order"></div>
    </div>

    <div class="col-md-3 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="{{ $prefix }}IsActive"
                name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))>
            <label class="form-check-label" for="{{ $prefix }}IsActive">Active</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label" for="{{ $prefix }}Description">Description</label>
        <textarea class="form-control" id="{{ $prefix }}Description" name="description" rows="2" maxlength="1000"
            placeholder="Optional short description">{{ old('description', $category->description ?? '') }}</textarea>
        <div class="invalid-feedback" data-error-for="description"></div>
    </div>
</div>
