@extends('layouts.customer')

@section('title', 'HummingBirdCafe Sri Lanka')

@section('content')
    <div class="container py-4 py-lg-5">
        <section class="hero p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <p class="hero-eyebrow mb-2">HummingBirdCafe &middot; Sri Lanka</p>
                    <h1 class="mb-3">Good coffee,<br>warm moments.</h1>
                    <p class="lead mb-4">
                        Explore our food and drink menu, prepared fresh at the cafe. Reserve a table and we will have it
                        ready for you.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('menu.index') }}" class="btn btn-primary btn-lg">
                            Explore the menu <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('bookings.create') }}" class="btn btn-light btn-lg">
                            <i class="bi bi-calendar2-check me-1"></i>Book a table
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center text-lg-end">
                    <div class="hero-badge">
                        <i class="bi bi-cup-hot-fill" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </section>

        @if ($categories->isNotEmpty())
            <section class="mt-5">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                    <div>
                        <p class="section-title mb-1">Browse</p>
                        <h2 class="h3 mb-0">Menu categories</h2>
                    </div>
                    <a href="{{ route('menu.index') }}" class="btn btn-light btn-sm">View full menu</a>
                </div>
                <div class="row g-3">
                    @foreach ($categories as $category)
                        <div class="col-6 col-lg-3">
                            <a class="category-tile" href="{{ route('menu.index', ['category' => $category->slug]) }}">
                                <span class="tile-icon"><i class="bi bi-cup-hot" aria-hidden="true"></i></span>
                                <div>
                                    <h3>{{ $category->name }}</h3>
                                    <p>
                                        {{ $category->products_count }}
                                        {{ $category->products_count === 1 ? 'available item' : 'available items' }}
                                    </p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($featuredProducts->isNotEmpty())
            <section class="mt-5">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                    <div>
                        <p class="section-title mb-1">Freshly made</p>
                        <h2 class="h3 mb-0">From the menu</h2>
                    </div>
                    <a href="{{ route('menu.index') }}" class="btn btn-light btn-sm">See everything</a>
                </div>
                <div class="row g-4">
                    @foreach ($featuredProducts as $product)
                        @include('customer.menu._card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-5">
            <div class="card">
                <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <p class="section-title mb-1">Visit us</p>
                        <h2 class="h4 mb-1">HummingBirdCafe Sri Lanka</h2>
                        <p class="text-muted mb-0">Browse the menu online, then order and pay at the cafe counter.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('menu.index') }}" class="btn btn-primary">
                            <i class="bi bi-journal-text me-1"></i>Browse the menu
                        </a>
                        <a href="{{ route('bookings.create') }}" class="btn btn-light">
                            Book a table
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
