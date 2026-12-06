@extends('layouts.admin')

@section('title', 'Bookings · HummingBirdCafe')
@section('page_title', 'Bookings')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="mb-1">Bookings</h1>
            <p>Review, confirm and manage table reservations.</p>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form class="filter-toolbar" id="bookingFilterForm" method="GET" action="{{ route('admin.bookings.index') }}"
                data-filter-form data-target="#bookingsResults">
                <div>
                    <label class="form-label" for="bookingFilterDate">Date</label>
                    <input class="form-control" type="date" id="bookingFilterDate" name="date" value="{{ $date }}">
                </div>
                <div>
                    <label class="form-label" for="bookingFilterStatus">Status</label>
                    <select class="form-select" id="bookingFilterStatus" name="status">
                        <option value="">All statuses</option>
                        @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'arrived' => 'Arrived', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'no_show' => 'No-show'] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="bookingFilterFloor">Floor</label>
                    <select class="form-select" id="bookingFilterFloor" name="floor_id">
                        <option value="">All floors</option>
                        @foreach ($floors as $floor)
                            <option value="{{ $floor->id }}" @selected($floorId === $floor->id)>{{ $floor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-grow-1">
                    <label class="form-label" for="bookingFilterSearch">Search</label>
                    <input class="form-control" type="search" id="bookingFilterSearch" name="search"
                        value="{{ $search }}" placeholder="Reference, name, email or phone">
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a class="btn btn-light" href="{{ route('admin.bookings.index') }}">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <div id="bookingsResults" class="ajax-target" data-refresh-url="{{ route('admin.bookings.index') }}"
        data-filter-form="#bookingFilterForm" aria-live="polite">
        @include('admin.bookings._table')
    </div>
@endsection
