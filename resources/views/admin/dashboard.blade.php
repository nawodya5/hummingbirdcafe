@extends('layouts.admin')

@section('title', 'Dashboard · HummingBirdCafe Admin')
@section('page_title', 'Dashboard')

@section('content')
    <x-page-header title="Dashboard" subtitle="Bookings, floors and the menu catalogue at a glance.">
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New product
        </a>
    </x-page-header>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-tags"></i></span>
                    <div>
                        <div class="stat-value">{{ $categoryCount }}</div>
                        <div class="stat-label">Menu categories</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-toggle-on"></i></span>
                    <div>
                        <div class="stat-value">{{ $activeCategoryCount }}</div>
                        <div class="stat-label">Active categories</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-cup-hot"></i></span>
                    <div>
                        <div class="stat-value">{{ $productCount }}</div>
                        <div class="stat-label">Products</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon"><i class="bi bi-check2-circle"></i></span>
                    <div>
                        <div class="stat-value">{{ $availableProductCount }}</div>
                        <div class="stat-label">Available products</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <h2 class="h6 mb-0">Today's bookings</h2>
                @if ($pendingBookingCount > 0)
                    <span class="status-badge status-warning">{{ $pendingBookingCount }} awaiting confirmation</span>
                @endif
            </div>
            <a href="{{ route('admin.bookings.index', ['date' => now(config('cafe.timezone'))->toDateString()]) }}"
                class="btn btn-outline-primary btn-sm">View all</a>
        </div>

        @if ($todaysBookings->isEmpty())
            <x-empty-state icon="bi-calendar2-check" title="No bookings today"
                message="When customers reserve a table it will appear here." />
        @else
            <div class="table-responsive">
                <table class="table table-hb align-middle">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Reference</th>
                            <th>Customer</th>
                            <th>Table</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($todaysBookings as $booking)
                            <tr>
                                <td class="fw-semibold">{{ $booking->starts_at->format('g:i a') }}</td>
                                <td>
                                    <a class="fw-semibold text-reset" href="{{ route('admin.bookings.show', $booking) }}">
                                        {{ $booking->reference }}
                                    </a>
                                </td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->cafeTable->code }} · {{ $booking->cafeTable->floor->name }}</td>
                                <td>{{ $booking->guests }}</td>
                                <td>
                                    <span class="status-badge status-{{ $booking->statusVariant() }}">{{ $booking->statusLabel() }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0">Recently added products</h2>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary btn-sm">View all</a>
                </div>

                @if ($recentProducts->isEmpty())
                    <x-empty-state icon="bi-cup-hot" title="No products yet"
                        message="Add your first product to start building the menu.">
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentProducts as $product)
                                    <tr>
                                        <td>
                                            <a class="fw-semibold text-reset"
                                                href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a>
                                            <div class="small text-muted">{{ $product->slug }}</div>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <h2 class="h6 mb-0">Quick actions</h2>
                </div>
                <div class="card-body d-grid gap-2">
                    <a class="quick-link" href="{{ route('admin.products.create') }}">
                        <i class="bi bi-plus-circle"></i>Add a product
                        <i class="bi bi-chevron-right ms-auto"></i>
                    </a>
                    <a class="quick-link" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags"></i>Manage categories
                        <i class="bi bi-chevron-right ms-auto"></i>
                    </a>
                    <a class="quick-link" href="{{ route('menu.index') }}">
                        <i class="bi bi-eye"></i>Preview the customer menu
                        <i class="bi bi-chevron-right ms-auto"></i>
                    </a>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-body">
                    <p class="section-title mb-2">Coming next</p>
                    <p class="small text-muted mb-0">
                        Orders, inventory, equipment, loyalty and notifications will appear here as each milestone is
                        implemented.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
