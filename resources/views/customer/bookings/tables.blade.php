@extends('layouts.customer')

@section('title', 'Choose a table · HummingBirdCafe')

@section('content')
    <div class="container py-4 py-lg-5">
        <a class="small text-muted d-inline-flex align-items-center gap-1 mb-3" href="{{ route('bookings.create', ['date' => $date, 'time' => $time, 'guests' => $guests]) }}">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Change date, time or guests
        </a>

        <ol class="booking-steps mb-4" aria-label="Booking progress">
            <li class="is-complete"><span><i class="bi bi-check-lg" aria-hidden="true"></i></span> When</li>
            <li class="is-active"><span>2</span> Table</li>
            <li><span>3</span> Confirm</li>
        </ol>

        <div class="booking-search-summary mb-4">
            <div><span class="label">Date</span><strong>{{ \Carbon\Carbon::parse($date)->format('D, d M Y') }}</strong></div>
            <div><span class="label">Time</span><strong>{{ $startsAt->format('g:i a') }}</strong></div>
            <div><span class="label">Guests</span><strong>{{ $guests }}</strong></div>
            <div class="ms-sm-auto"><a class="btn btn-light btn-sm" href="{{ route('bookings.create', ['date' => $date, 'time' => $time, 'guests' => $guests]) }}">Change</a></div>
        </div>

        <form method="POST" action="{{ route('bookings.review') }}" id="bookingTableForm">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <input type="hidden" name="time" value="{{ $time }}">
            <input type="hidden" name="guests" value="{{ $guests }}">

            @error('cafe_table_id')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-body p-3 p-lg-4">
                            @if ($floors->count() > 1)
                                <ul class="nav nav-pills floor-tabs mb-3" role="tablist">
                                    @foreach ($floors as $floor)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $loop->first ? 'active' : '' }}" type="button"
                                                data-bs-toggle="pill" data-bs-target="#floor-pane-{{ $floor['id'] }}"
                                                role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                {{ $floor['name'] }}
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <div class="tab-content">
                                @foreach ($floors as $floor)
                                    @php
                                        $availableCount = collect($floor['tables'])->where('state', 'available')->count();
                                    @endphp
                                    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="floor-pane-{{ $floor['id'] }}"
                                        role="tabpanel" tabindex="0">
                                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-2">
                                            <h2 class="h6 mb-0">{{ $floor['name'] }}</h2>
                                            <span class="small text-muted">{{ $availableCount }} available</span>
                                        </div>

                                        <div class="floor-stage-wrap">
                                            <div class="floor-stage {{ $floor['image_url'] ? '' : 'floor-stage--empty' }}"
                                                style="--floor-ratio: {{ $floor['image_width'] ?: 16 }} / {{ $floor['image_height'] ?: 10 }};"
                                                role="group" aria-label="Floor plan for {{ $floor['name'] }}">
                                                @if ($floor['image_url'])
                                                    <img class="floor-stage__image" src="{{ $floor['image_url'] }}"
                                                        alt="Floor plan for {{ $floor['name'] }}">
                                                @else
                                                    <div class="floor-stage__empty">
                                                        <i class="bi bi-map" aria-hidden="true"></i>
                                                        <span>The floor plan is not available. Use the table list below.</span>
                                                    </div>
                                                @endif
                                                <div class="floor-stage__markers">
                                                    @foreach ($floor['tables'] as $table)
                                                        <button type="button"
                                                            class="table-marker state-{{ $table['state'] }} shape-{{ $table['shape'] }}"
                                                            style="--x: {{ $table['x_percent'] }}; --y: {{ $table['y_percent'] }};"
                                                            data-table-choice="{{ $table['state'] === 'available' ? $table['id'] : '' }}"
                                                            data-table-code="{{ $table['code'] }}"
                                                            data-table-capacity="{{ $table['capacity'] }}"
                                                            data-table-floor="{{ $floor['name'] }}"
                                                            data-table-state="{{ $table['state'] }}"
                                                            data-table-reason="{{ $table['reason'] }}"
                                                            aria-label="Table {{ $table['code'] }}, seats {{ $table['capacity'] }}, {{ $table['state'] === 'too_small' ? 'too small' : $table['state'] }}"
                                                            aria-pressed="false">
                                                            <span class="table-marker__code">{{ $table['code'] }}</span>
                                                            <span class="table-marker__cap">{{ $table['capacity'] }}</span>
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive mt-3">
                                            <table class="table table-hover align-middle mb-0 table-hb">
                                                <caption class="visually-hidden">Tables for {{ $guests }} guests on
                                                    {{ \Carbon\Carbon::parse($date)->format('d M Y') }} at {{ $startsAt->format('g:i a') }}</caption>
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Table</th>
                                                        <th scope="col">Seats</th>
                                                        <th scope="col">State</th>
                                                        <th scope="col" class="text-end">Select</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($floor['tables'] as $table)
                                                        <tr class="{{ $table['state'] === 'available' ? '' : 'text-muted' }}">
                                                            <th scope="row">{{ $table['code'] }}</th>
                                                            <td>{{ $table['capacity'] }}</td>
                                                            <td>
                                                                @if ($table['state'] === 'available')
                                                                    <span class="status-badge status-available">Available</span>
                                                                @elseif ($table['state'] === 'reserved')
                                                                    <span class="status-badge status-unavailable">Reserved</span>
                                                                @else
                                                                    <span class="status-badge status-inactive">Too small</span>
                                                                @endif
                                                                @if ($table['reason'])
                                                                    <span class="d-block small text-muted mt-1">{{ $table['reason'] }}</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-end">
                                                                @if ($table['state'] === 'available')
                                                                    <input class="form-check-input" type="radio" name="cafe_table_id"
                                                                        id="table-choice-{{ $table['id'] }}" value="{{ $table['id'] }}"
                                                                        data-table-radio="{{ $table['id'] }}"
                                                                        data-table-code="{{ $table['code'] }}"
                                                                        data-table-capacity="{{ $table['capacity'] }}"
                                                                        data-table-floor="{{ $floor['name'] }}"
                                                                        @checked(old('cafe_table_id') == $table['id'])>
                                                                    <label class="visually-hidden" for="table-choice-{{ $table['id'] }}">Select table {{ $table['code'] }}</label>
                                                                @else
                                                                    <span class="small text-muted">—</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="booking-side">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h2 class="h6">Table legend</h2>
                                <ul class="table-legend list-unstyled mb-0">
                                    <li><span class="legend-swatch state-available"></span>Available</li>
                                    <li><span class="legend-swatch state-selected"></span>Selected</li>
                                    <li><span class="legend-swatch state-too_small"></span>Too small</li>
                                    <li><span class="legend-swatch state-reserved"></span>Reserved</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <h2 class="h6">Your selection</h2>
                                <div id="selectionEmpty" class="text-muted small">
                                    Choose an available table from the map or the list.
                                </div>
                                <dl class="selection-summary d-none mb-3" id="selectionSummary">
                                    <div><dt>Table</dt><dd id="selectedTableCode">—</dd></div>
                                    <div><dt>Floor</dt><dd id="selectedTableFloor">—</dd></div>
                                    <div><dt>Seats</dt><dd id="selectedTableCapacity">—</dd></div>
                                    <div><dt>Guests</dt><dd>{{ $guests }}</dd></div>
                                </dl>
                                <div id="selectionNotice" class="alert alert-warning d-none small" role="status"></div>
                                <button class="btn btn-primary w-100" type="submit" id="bookingContinue" disabled>
                                    Continue
                                </button>
                                <p class="small text-muted mt-2 mb-0">Availability is confirmed again when you finish.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
