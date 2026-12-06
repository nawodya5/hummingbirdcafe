@extends('layouts.customer')

@section('title', 'Booking '.$booking->reference.' · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if ($created)
                    <div class="alert alert-success d-flex gap-3 align-items-start" role="status">
                        <i class="bi bi-check-circle-fill fs-4" aria-hidden="true"></i>
                        <div>
                            <strong>Your table is booked.</strong>
                            <div>We look forward to seeing you. Keep your booking reference handy.</div>
                        </div>
                    </div>
                @endif

                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-4">
                    <div>
                        <div class="section-title mb-1">Booking</div>
                        <h1 class="mb-1">{{ $booking->reference }}</h1>
                        <span class="status-badge status-{{ $booking->statusVariant() }}" id="customerBookingStatus">{{ $booking->statusLabel() }}</span>
                    </div>
                    <a class="btn btn-light btn-sm" href="{{ route('bookings.index') }}">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>My bookings
                    </a>
                </div>

                <div class="card mb-4">
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="summary-label">Date</div>
                                <div class="summary-value">{{ $booking->starts_at->format('l, d M Y') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Time</div>
                                <div class="summary-value">{{ $booking->starts_at->format('g:i a') }} – {{ $booking->ends_at->format('g:i a') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Table</div>
                                <div class="summary-value">{{ $booking->cafeTable->code }} · {{ $booking->cafeTable->floor->name }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Guests</div>
                                <div class="summary-value">{{ $booking->guests }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Booked by</div>
                                <div class="summary-value">{{ $booking->user->name }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Phone</div>
                                <div class="summary-value">{{ $booking->user->phone ?: 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                    <div class="alert alert-danger" role="status">
                        <strong>This booking was cancelled.</strong>
                        @if ($booking->cancelled_reason)
                            <div class="small mt-1">{{ $booking->cancelled_reason }}</div>
                        @endif
                    </div>
                @endif

                <div class="d-flex flex-column flex-sm-row gap-2">
                    <a class="btn btn-primary" href="{{ route('menu.index') }}">Browse the menu</a>
                    <a class="btn btn-light" href="{{ route('bookings.create') }}">Book another table</a>
                    <div class="ms-sm-auto" id="bookingCancelWrapper">
                        <button class="btn btn-outline-danger" type="button" id="customerCancelBooking"
                            data-cancel-url="{{ route('bookings.cancel', $booking) }}"
                            data-confirm="Cancel booking {{ $booking->reference }}? This cannot be undone."
                            @disabled(! $booking->isCancellable())>
                            Cancel booking
                        </button>
                    </div>
                </div>

                <p class="small text-muted mt-3 mb-0 d-none" id="customerBookingMessage"></p>

                @if (! $booking->isCancellable() && in_array($booking->status, [\App\Models\Booking::STATUS_PENDING, \App\Models\Booking::STATUS_CONFIRMED], true))
                    <p class="small text-muted mt-3 mb-0">
                        Online cancellation is closed within {{ config('cafe.booking.cancellation_window_hours') }} hours of the booking. Please call the cafe.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
