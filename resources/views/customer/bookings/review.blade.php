@extends('layouts.customer')

@section('title', 'Confirm your booking · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <ol class="booking-steps mb-4" aria-label="Booking progress">
                    <li class="is-complete"><span><i class="bi bi-check-lg" aria-hidden="true"></i></span> When</li>
                    <li class="is-complete"><span><i class="bi bi-check-lg" aria-hidden="true"></i></span> Table</li>
                    <li class="is-active"><span>3</span> Confirm</li>
                </ol>

                <div class="text-center mb-4">
                    <div class="section-title mb-2">Almost there</div>
                    <h1 class="mb-2">Review your booking</h1>
                    <p class="text-muted mb-0">Check the details below before confirming.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>We could not confirm this booking.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card mb-4">
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="summary-label">Date</div>
                                <div class="summary-value">{{ $startsAt->format('l, d M Y') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Time</div>
                                <div class="summary-value">{{ $startsAt->format('g:i a') }} – {{ $endsAt->format('g:i a') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Table</div>
                                <div class="summary-value">{{ $table->code }} · {{ $table->floor->name }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Guests</div>
                                <div class="summary-value">{{ $draft['guests'] }} {{ \Illuminate\Support\Str::plural('guest', $draft['guests']) }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Seats at table</div>
                                <div class="summary-value">{{ $table->capacity }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="summary-label">Booked for</div>
                                <div class="summary-value">{{ auth()->user()?->name ?? 'Guest' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warm" role="note">
                    <h2 class="h6"><i class="bi bi-info-circle me-1" aria-hidden="true"></i> Before you confirm</h2>
                    <ul class="mb-0 small">
                        <li>Please arrive within 15 minutes of your booking time.</li>
                        <li>You can cancel online up to {{ config('cafe.booking.cancellation_window_hours') }} hours before your booking.</li>
                        <li>Your table is confirmed only after you press “Confirm booking”.</li>
                    </ul>
                </div>

                @auth
                    <form method="POST" action="{{ route('bookings.store') }}" class="d-flex flex-column flex-sm-row gap-2 justify-content-sm-end mt-4"
                        data-confirm-submit="Confirm this table booking?">
                        @csrf
                        <a class="btn btn-light order-sm-1"
                            href="{{ route('bookings.tables', ['date' => $draft['date'], 'time' => $draft['time'], 'guests' => $draft['guests']]) }}">
                            Back to tables
                        </a>
                        <button class="btn btn-primary btn-lg order-sm-2" type="submit">Confirm booking</button>
                    </form>
                @else
                    <div class="card mt-4">
                        <div class="card-body">
                            <h2 class="h6">Sign in to confirm</h2>
                            <p class="small text-muted">Your table choice is saved for this visit. Sign in or create an account to finish the booking.</p>
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <a class="btn btn-primary" href="{{ route('login') }}">Sign in</a>
                                <a class="btn btn-light" href="{{ route('register') }}">Create account</a>
                                <a class="btn btn-link ms-sm-auto"
                                    href="{{ route('bookings.tables', ['date' => $draft['date'], 'time' => $draft['time'], 'guests' => $draft['guests']]) }}">
                                    Back to tables
                                </a>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </div>
@endsection
