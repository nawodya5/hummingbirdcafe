@extends('layouts.admin')

@section('title', 'Products · HummingBirdCafe Admin')
@section('page_title', 'Products')

@section('content')
    <x-page-header title="Products" subtitle="Manage menu items, prices and availability.">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New product
        </a>
    </x-page-header>

    <div class="card">
        <div class="card-header">
            <form id="productFilterForm" action="{{ route('admin.products.index') }}" method="GET" data-filter-form
                data-target="#productTable" class="filter-toolbar">
                <div class="flex-grow-1">
                    <label class="form-label" for="productSearch">Search</label>
                    <input type="search" class="form-control" id="productSearch" name="search" value="{{ $search }}"
                        placeholder="Search products">
                </div>
                <div>
                    <label class="form-label" for="productCategory">Category</label>
                    <select class="form-select" id="productCategory" name="category_id">
                        <option value="">All categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="productAvailability">Availability</label>
                    <select class="form-select" id="productAvailability" name="availability">
                        <option value="">Any status</option>
                        <option value="available" @selected($availability === 'available')>Available</option>
                        <option value="unavailable" @selected($availability === 'unavailable')>Unavailable</option>
                    </select>
                </div>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
                @if ($search !== '' || $categoryId > 0 || $availability !== '')
                    <a class="btn btn-light" href="{{ route('admin.products.index') }}">Clear</a>
                @endif
            </form>
        </div>

        <div id="productTable" class="ajax-target" data-refresh-url="{{ route('admin.products.index') }}"
            data-filter-form="#productFilterForm">
            @include('admin.products._table', ['products' => $products])
        </div>
    </div>
@endsection
