@extends('layouts.customer')

@section('title', $product->name.' · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('menu.index') }}">Menu</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="card overflow-hidden">
            <div class="row g-0">
                <div class="col-lg-6">
                    <div class="product-detail-media">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
                        @else
                            <div class="product-image-placeholder">
                                <i class="bi bi-cup-hot"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card-body p-4 p-lg-5 d-flex flex-column h-100">
                        <p class="section-title mb-2">{{ $product->category->name }}</p>
                        <h1 class="mb-2">{{ $product->name }}</h1>
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                            <span class="price fs-4">LKR {{ number_format((float) $product->price, 2) }}</span>
                            @if ($product->is_available)
                                <span class="status-badge status-available">Available now</span>
                            @else
                                <span class="status-badge status-unavailable">Currently unavailable</span>
                            @endif
                        </div>

                        <p class="text-muted mb-4">
                            {{ $product->description ?: 'No description has been added for this item yet.' }}
                        </p>

                        <div class="alert alert-warm mb-4" role="note">
                            <i class="bi bi-info-circle me-2"></i>
                            Online ordering is being prepared for a future release. Please order at the cafe counter for
                            now.
                        </div>

                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a href="{{ route('menu.index') }}" class="btn btn-light">
                                <i class="bi bi-arrow-left me-1"></i>Back to the menu
                            </a>
                            <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                                <i class="bi bi-calendar2-check me-1"></i>Book a table
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
