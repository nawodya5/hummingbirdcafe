@if ($bookings->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-calendar2-x" aria-hidden="true"></i></div>
            <h2 class="h6">No bookings match these filters</h2>
            <p class="mb-0">Try another date or clear the filters.</p>
        </div>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-hb">
                <caption class="visually-hidden">Bookings</caption>
                <thead>
                    <tr>
                        <th scope="col">Reference</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Date &amp; time</th>
                        <th scope="col">Guests</th>
                        <th scope="col">Table</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr id="booking-row-{{ $booking->id }}">
                            <th scope="row">
                                <a class="fw-semibold" href="{{ route('admin.bookings.show', $booking) }}">{{ $booking->reference }}</a>
                            </th>
                            <td>
                                <div>{{ $booking->user->name }}</div>
                                <div class="small text-muted d-none d-lg-block">{{ $booking->user->phone ?: $booking->user->email }}</div>
                            </td>
                            <td>
                                <div>{{ $booking->starts_at->format('d M Y') }}</div>
                                <div class="small text-muted">{{ $booking->starts_at->format('g:i a') }} – {{ $booking->ends_at->format('g:i a') }}</div>
                            </td>
                            <td>{{ $booking->guests }}</td>
                            <td>
                                <div>{{ $booking->cafeTable->code }}</div>
                                <div class="small text-muted">{{ $booking->cafeTable->floor->name }}</div>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $booking->statusVariant() }}">{{ $booking->statusLabel() }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-light btn-sm" href="{{ route('admin.bookings.show', $booking) }}">View</a>
                                    @if ($booking->status === 'pending')
                                        <button class="btn btn-success btn-sm" type="button" data-booking-status
                                            data-status-url="{{ route('admin.bookings.status', $booking) }}"
                                            data-status="confirmed">Confirm</button>
                                    @endif
                                    @if (in_array($booking->status, ['pending', 'confirmed'], true))
                                        <button class="btn btn-outline-danger btn-sm" type="button" data-booking-status
                                            data-status-url="{{ route('admin.bookings.status', $booking) }}"
                                            data-status="cancelled" data-confirm="Cancel booking {{ $booking->reference }}?">Cancel</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $bookings->links() }}
    </div>
@endif
