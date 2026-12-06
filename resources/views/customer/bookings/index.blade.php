@extends('layouts.customer')

@section('title', 'My bookings · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="page-header">
            <div>
                <div class="section-title mb-1">Your visits</div>
                <h1 class="mb-1">My bookings</h1>
                <p>Upcoming and past reservations.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('bookings.create') }}">
                <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>Book a table
            </a>
        </div>

        <h2 class="h5 mb-3">Upcoming</h2>
        @if ($upcoming->isEmpty())
            <div class="card mb-5">
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-calendar2" aria-hidden="true"></i></div>
                    <h3 class="h6">No upcoming bookings</h3>
                    <p class="mb-3">Reserve a table and we will have it ready for you.</p>
                    <a class="btn btn-primary btn-sm" href="{{ route('bookings.create') }}">Book a table</a>
                </div>
            </div>
        @else
            <div class="row g-3 mb-5">
                @foreach ($upcoming as $booking)
                    <div class="col-md-6">
                        <div class="card h-100" data-booking-card>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="summary-label">Reference</div>
                                        <div class="fw-semibold">{{ $booking->reference }}</div>
                                    </div>
                                    <span class="status-badge status-{{ $booking->statusVariant() }}" data-booking-status-badge>{{ $booking->statusLabel() }}</span>
                                </div>
                                <div class="summary-value mb-1">{{ $booking->starts_at->format('D, d M Y · g:i a') }}</div>
                                <div class="small text-muted">
                                    {{ $booking->guests }} {{ \Illuminate\Support\Str::plural('guest', $booking->guests) }} ·
                                    Table {{ $booking->cafeTable->code }} · {{ $booking->cafeTable->floor->name }}
                                </div>
                                @if ($booking->isCancellable())
                                    <div class="mt-3 position-relative z-2 d-flex justify-content-end">
                                        <button class="btn btn-outline-danger btn-sm" type="button" data-customer-cancel
                                            data-cancel-url="{{ route('bookings.cancel', $booking) }}"
                                            data-confirm="Cancel booking {{ $booking->reference }}? This cannot be undone.">
                                            Cancel
                                        </button>
                                    </div>
                                @endif
                                <a class="stretched-link" href="{{ route('bookings.show', $booking) }}"
                                    aria-label="View booking {{ $booking->reference }}"></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <h2 class="h5 mb-3">Past</h2>
        @if ($past->isEmpty())
            <div class="card">
                <div class="empty-state py-4">
                    <p class="mb-0">No past bookings yet.</p>
                </div>
            </div>
        @else
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-hb">
                        <caption class="visually-hidden">Past bookings</caption>
                        <thead>
                            <tr>
                                <th scope="col">Reference</th>
                                <th scope="col">Date</th>
                                <th scope="col">Table</th>
                                <th scope="col">Guests</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($past as $booking)
                                <tr>
                                    <th scope="row"><a href="{{ route('bookings.show', $booking) }}">{{ $booking->reference }}</a></th>
                                    <td>{{ $booking->starts_at->format('d M Y, g:i a') }}</td>
                                    <td>{{ $booking->cafeTable->code }}</td>
                                    <td>{{ $booking->guests }}</td>
                                    <td><span class="status-badge status-{{ $booking->statusVariant() }}">{{ $booking->statusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
