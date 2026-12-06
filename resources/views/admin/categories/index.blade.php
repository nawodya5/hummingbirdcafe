@extends('layouts.admin')

@section('title', 'Categories · HummingBirdCafe Admin')
@section('page_title', 'Menu categories')

@section('content')
    <x-page-header title="Menu categories" subtitle="Group the menu and control what customers can browse.">
        <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#newCategoryForm"
            aria-expanded="false" aria-controls="newCategoryForm">
            <i class="bi bi-plus-lg me-1"></i>New category
        </button>
    </x-page-header>

    <div class="collapse mb-4" id="newCategoryForm">
        <div class="card">
            <div class="card-body">
                <h2 class="h6 mb-3">Create category</h2>
                <form action="{{ route('admin.categories.store') }}" method="POST" data-ajax-form
                    data-refresh-target="#categoryTable">
                    @csrf
                    @include('admin.categories._fields', ['prefix' => 'create', 'category' => null])
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button class="btn btn-primary" type="submit">Save category</button>
                        <button class="btn btn-light" type="button" data-bs-toggle="collapse"
                            data-bs-target="#newCategoryForm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <form id="categoryFilterForm" action="{{ route('admin.categories.index') }}" method="GET"
                data-filter-form data-target="#categoryTable" class="filter-toolbar">
                <div class="flex-grow-1">
                    <label class="form-label" for="categorySearch">Search</label>
                    <input type="search" class="form-control" id="categorySearch" name="search" value="{{ $search }}"
                        placeholder="Search categories">
                </div>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search me-1"></i>Search
                </button>
                @if ($search !== '')
                    <a class="btn btn-light" href="{{ route('admin.categories.index') }}">Clear</a>
                @endif
            </form>
        </div>

        <div id="categoryTable" class="ajax-target" data-refresh-url="{{ route('admin.categories.index') }}"
            data-filter-form="#categoryFilterForm">
            @include('admin.categories._table', ['categories' => $categories])
        </div>
    </div>

    <div class="modal fade" id="categoryEditModal" tabindex="-1" aria-labelledby="categoryEditTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="categoryEditForm" method="POST" data-ajax-form
                data-refresh-target="#categoryTable" data-reset="false">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="h5 modal-title" id="categoryEditTitle">Edit category</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @include('admin.categories._fields', ['prefix' => 'edit', 'category' => null])
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection
