@extends('layouts.customer')

@section('title', 'Book a table · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-4">
                    <div class="section-title mb-2">Reserve your table</div>
                    <h1 class="mb-2">Book a table</h1>
                    <p class="text-muted mb-0">Choose when you are coming and how many guests are joining.</p>
                </div>

                <ol class="booking-steps mb-4" aria-label="Booking progress">
                    <li class="is-active"><span>1</span> When</li>
                    <li><span>2</span> Table</li>
                    <li><span>3</span> Confirm</li>
                </ol>

                <div class="card">
                    <div class="card-body p-4 p-lg-5">
                        <form method="GET" action="{{ route('bookings.tables') }}" id="bookingSearchForm"
                            data-slots-url="{{ route('bookings.slots') }}">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label" for="bookingDate">Date</label>
                                    <input class="form-control @error('date') is-invalid @enderror" type="date"
                                        id="bookingDate" name="date" value="{{ old('date', $date) }}"
                                        min="{{ now(config('cafe.timezone'))->toDateString() }}" max="{{ $maxDate }}" required>
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="arrivalTime">Arrival time</label>
                                    <select class="form-select @error('time') is-invalid @enderror" id="arrivalTime"
                                        name="time" required>
                                        <option value="">Choose a time</option>
                                        @foreach ($slots as $slot)
                                            <option value="{{ $slot['value'] }}"
                                                @selected(old('time', $time) === $slot['value'])>{{ $slot['label'] }}</option>
                                        @endforeach
                                    </select>
                                    <div class="form-text" id="slotHelp">Times are shown in Sri Lanka time.</div>
                                    @error('time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="guestCount">Guests</label>
                                    <div class="guest-picker">
                                        <button class="btn btn-light" type="button" data-guest-step="-1"
                                            aria-label="Fewer guests">−</button>
                                        <input class="form-control text-center" type="number" id="guestCount"
                                            name="guests" value="{{ old('guests', $guests) }}" min="1"
                                            max="{{ $maxGuests }}" inputmode="numeric" required>
                                        <button class="btn btn-light" type="button" data-guest-step="1"
                                            aria-label="More guests">+</button>
                                    </div>
                                    <div class="form-text">Tables are assigned by capacity. For more than
                                        {{ $maxGuests }} guests, please contact the cafe.</div>
                                    @error('guests')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <div class="alert alert-warm mb-0" role="note">
                                        <i class="bi bi-clock me-2" aria-hidden="true"></i>
                                        Bookings are held for {{ config('cafe.booking.duration_minutes') }} minutes. Free
                                        cancellation up to {{ config('cafe.booking.cancellation_window_hours') }} hours before.
                                    </div>
                                </div>

                                <div class="col-12 d-grid d-sm-flex justify-content-sm-end">
                                    <button class="btn btn-primary btn-lg" type="submit">
                                        Check availability <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
