<div id="bookingDetail" class="ajax-target" data-refresh-url="{{ route('admin.bookings.show', $booking) }}">
    <div class="page-header">
        <div>
            <a class="small text-muted d-inline-flex align-items-center gap-1 mb-2" href="{{ route('admin.bookings.index') }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> All bookings
            </a>
            <h1 class="mb-1">{{ $booking->reference }}</h1>
            <p>Created {{ $booking->created_at->format('d M Y, g:i a') }}</p>
        </div>
        <span class="status-badge status-{{ $booking->statusVariant() }}">{{ $booking->statusLabel() }}</span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header"><h2 class="h6 mb-0">Booking details</h2></div>
                <div class="card-body">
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
                            <div class="summary-label">Guests</div>
                            <div class="summary-value">{{ $booking->guests }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="summary-label">Table</div>
                            <div class="summary-value">{{ $booking->cafeTable->code }} · {{ $booking->cafeTable->floor->name }}</div>
                        </div>
                        @if ($booking->notes)
                            <div class="col-12">
                                <div class="summary-label">Notes</div>
                                <div>{{ $booking->notes }}</div>
                            </div>
                        @endif
                        @if ($booking->cancelled_at)
                            <div class="col-12">
                                <div class="alert alert-danger mb-0">
                                    Cancelled {{ $booking->cancelled_at->format('d M Y, g:i a') }}
                                    @if ($booking->cancelled_reason)
                                        · {{ $booking->cancelled_reason }}
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2 class="h6 mb-0">Status timeline</h2></div>
                <div class="card-body">
                    <ol class="status-timeline">
                        <li class="is-complete">
                            <span class="dot"></span>
                            <div><strong>Booking created</strong><div class="small text-muted">{{ $booking->created_at->format('d M Y, g:i a') }}</div></div>
                        </li>
                        <li class="{{ in_array($booking->status, ['confirmed', 'arrived', 'completed'], true) ? 'is-complete' : '' }}">
                            <span class="dot"></span>
                            <div>
                                <strong>Confirmed by cafe</strong>
                                <div class="small text-muted">
                                    {{ in_array($booking->status, ['confirmed', 'arrived', 'completed'], true) ? 'Booking is confirmed' : 'Awaiting cafe confirmation' }}
                                </div>
                            </div>
                        </li>
                        <li class="{{ in_array($booking->status, ['arrived', 'completed'], true) ? 'is-complete' : '' }}">
                            <span class="dot"></span>
                            <div><strong>Guest arrived</strong><div class="small text-muted">At the booking time</div></div>
                        </li>
                        <li class="{{ $booking->status === 'completed' ? 'is-complete' : '' }}">
                            <span class="dot"></span>
                            <div><strong>Completed</strong><div class="small text-muted">Visit closed</div></div>
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><h2 class="h6 mb-0">Customer</h2></div>
                <div class="card-body">
                    <div class="fw-semibold">{{ $booking->user->name }}</div>
                    <div class="small text-muted">{{ $booking->user->email }}</div>
                    <div class="small text-muted">{{ $booking->user->phone ?: 'No phone on file' }}</div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h2 class="h6 mb-0">Actions</h2></div>
                <div class="card-body d-grid gap-2">
                    @if ($booking->status === 'pending')
                        <button class="btn btn-primary" type="button" data-booking-status
                            data-status-url="{{ route('admin.bookings.status', $booking) }}"
                            data-status="confirmed">Confirm booking</button>
                    @endif
                    @if ($booking->status === 'confirmed')
                        <button class="btn btn-success" type="button" data-booking-status
                            data-status-url="{{ route('admin.bookings.status', $booking) }}"
                            data-status="arrived">Mark arrived</button>
                    @endif
                    @if ($booking->status === 'arrived')
                        <button class="btn btn-primary" type="button" data-booking-status
                            data-status-url="{{ route('admin.bookings.status', $booking) }}"
                            data-status="completed">Complete visit</button>
                    @endif
                    @if (in_array($booking->status, ['pending', 'confirmed', 'arrived'], true))
                        <button class="btn btn-outline-danger" type="button" data-bs-toggle="modal" data-bs-target="#cancelBookingModal">
                            Cancel booking
                        </button>
                    @endif
                    @if (! in_array($booking->status, ['completed', 'cancelled', 'no_show'], true))
                        <hr>
                        <label class="form-label" for="assignTableSelect">Move to another table</label>
                        <select class="form-select" id="assignTableSelect">
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}" @selected($table->id === $booking->cafe_table_id)
                                    @disabled($table->capacity < $booking->guests)>
                                    {{ $table->code }} · {{ $table->floor->name }} · seats {{ $table->capacity }}
                                </option>
                            @endforeach
                        </select>
                        <button class="btn btn-light btn-sm" type="button" id="assignTableButton"
                            data-assign-url="{{ route('admin.bookings.table', $booking) }}">Move booking</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cancelBookingModal" tabindex="-1" aria-labelledby="cancelBookingTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h5 modal-title" id="cancelBookingTitle">Cancel this booking?</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>This releases table {{ $booking->cafeTable->code }} for the selected time.</p>
                    <label class="form-label" for="cancelReason">Reason</label>
                    <select class="form-select" id="cancelReason">
                        <option value="Customer request">Customer request</option>
                        <option value="Cafe closure">Cafe closure</option>
                        <option value="Duplicate booking">Duplicate booking</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Keep booking</button>
                    <button type="button" class="btn btn-danger" id="confirmCancelBooking"
                        data-status-url="{{ route('admin.bookings.status', $booking) }}">Cancel booking</button>
                </div>
            </div>
        </div>
    </div>
</div>
