@extends('layouts.customer')

@section('title', 'Menu · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="menu-hero">
            <div>
                <p class="section-title mb-1">HummingBirdCafe</p>
                <h1>Our menu</h1>
                <p>Freshly prepared food and drinks, priced in Sri Lankan rupees.</p>
            </div>
            <span class="menu-count" id="menuResultCount">{{ $products->total() }} items</span>
        </div>

        <form id="menuFilterForm" action="{{ route('menu.index') }}" method="GET" class="menu-panel">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <div class="menu-search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label class="visually-hidden" for="menuSearch">Search the menu</label>
                    <input type="search" class="form-control" id="menuSearch" name="search" value="{{ $search }}"
                        placeholder="Search drinks, food and more">
                </div>
                <button class="btn btn-primary" type="submit">Search</button>
            </div>

            <input type="hidden" name="category" id="menuCategory" value="{{ $categorySlug }}">

            <div class="menu-chips" role="group" aria-label="Filter by category">
                <button class="menu-chip {{ $categorySlug === '' ? 'active' : '' }}" type="button" data-menu-category="">
                    <span class="chip-icon"><i class="bi bi-grid" aria-hidden="true"></i></span>All
                </button>
                @foreach ($categories as $category)
                    @php
                        $slug = $category->slug;
                        $icon = match (true) {
                            str_contains($slug, 'coffee') => 'bi-cup-hot',
                            str_contains($slug, 'tea'), str_contains($slug, 'cooler') => 'bi-cup-straw',
                            str_contains($slug, 'breakfast') => 'bi-egg-fried',
                            str_contains($slug, 'sandwich'), str_contains($slug, 'wrap') => 'bi-basket',
                            str_contains($slug, 'dessert') => 'bi-cake2',
                            default => 'bi-grid',
                        };
                    @endphp
                    <button class="menu-chip {{ $categorySlug === $slug ? 'active' : '' }}" type="button"
                        data-menu-category="{{ $slug }}" aria-pressed="{{ $categorySlug === $slug ? 'true' : 'false' }}">
                        <span class="chip-icon"><i class="bi {{ $icon }}" aria-hidden="true"></i></span>
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <div id="menuFilterError" class="alert alert-danger d-none mt-3 mb-0" role="alert"></div>
        </form>

        <div id="menuResults" class="ajax-target" aria-live="polite">
            @include('customer.menu._products', ['products' => $products])
        </div>
    </div>
@endsection
