<?php

use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\Floor;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
    $this->floor = Floor::factory()->create(['name' => 'Ground Floor']);
    $this->table = CafeTable::factory()->for($this->floor)->seats(4)->create(['code' => 'A1']);
    $this->startsAt = now(config('cafe.timezone'))->addDay()->setTime(10, 0);
});

function makeBooking(object $context, array $overrides = []): Booking
{
    return Booking::factory()->for($context->table)->create(array_merge([
        'starts_at' => $context->startsAt,
        'ends_at' => $context->startsAt->copy()->addMinutes(90),
        'booking_date' => $context->startsAt->toDateString(),
        'guests' => 2,
        'status' => Booking::STATUS_PENDING,
    ], $overrides));
}

it('lists bookings and filters over ajax', function () {
    $pending = makeBooking($this);
    $confirmed = makeBooking($this, ['status' => Booking::STATUS_CONFIRMED]);

    $this->actingAs($this->admin)
        ->get(route('admin.bookings.index', ['date' => $this->startsAt->toDateString()]))
        ->assertOk()
        ->assertSee($pending->reference)
        ->assertSee($confirmed->reference);

    $this->actingAs($this->admin)
        ->get(route('admin.bookings.index', ['date' => $this->startsAt->toDateString(), 'status' => 'confirmed']), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertSee($confirmed->reference)
        ->assertDontSee($pending->reference);
});

it('confirms a pending booking', function () {
    $booking = makeBooking($this);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
        ->assertOk()
        ->assertJson(['success' => true]);

    expect($booking->refresh()->status)->toBe(Booking::STATUS_CONFIRMED);
});

it('rejects an invalid status transition', function () {
    $booking = makeBooking($this, ['status' => Booking::STATUS_COMPLETED]);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
        ->assertStatus(422);

    expect($booking->refresh()->status)->toBe(Booking::STATUS_COMPLETED);
});

it('refuses to confirm a booking that overlaps another active booking', function () {
    $booking = makeBooking($this);
    makeBooking($this, ['status' => Booking::STATUS_CONFIRMED]);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.status', $booking), ['status' => 'confirmed'])
        ->assertStatus(409);

    expect($booking->refresh()->status)->toBe(Booking::STATUS_PENDING);
});

it('shows today\'s bookings on the admin dashboard', function () {
    $booking = Booking::factory()->for($this->table)->confirmed()->create([
        'starts_at' => now(config('cafe.timezone'))->setTime(11, 0),
        'ends_at' => now(config('cafe.timezone'))->setTime(12, 30),
        'booking_date' => now(config('cafe.timezone'))->toDateString(),
    ]);

    $this->actingAs($this->admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee("Today's bookings", false)
        ->assertSee($booking->reference);
});

it('renders the booking detail page for administrators', function () {
    $booking = makeBooking($this);

    $this->actingAs($this->admin)
        ->get(route('admin.bookings.show', $booking))
        ->assertOk()
        ->assertSee($booking->reference)
        ->assertSee('A1');
});

it('returns the booking detail partial over ajax', function () {
    $booking = makeBooking($this);

    $this->actingAs($this->admin)
        ->get(route('admin.bookings.show', $booking), ['X-Requested-With' => 'XMLHttpRequest'])
        ->assertOk()
        ->assertSee('id="bookingDetail"', false)
        ->assertDontSee('<!DOCTYPE html>', false);
});

it('cancels a booking with a reason', function () {
    $booking = makeBooking($this, ['status' => Booking::STATUS_CONFIRMED]);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.status', $booking), [
            'status' => 'cancelled',
            'reason' => 'Cafe closure',
        ])
        ->assertOk();

    expect($booking->refresh())
        ->status->toBe(Booking::STATUS_CANCELLED)
        ->cancelled_reason->toBe('Cafe closure');
});

it('moves a booking to another table', function () {
    $booking = makeBooking($this);
    $other = CafeTable::factory()->for($this->floor)->seats(4)->create(['code' => 'A2']);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.table', $booking), ['cafe_table_id' => $other->id])
        ->assertOk();

    expect($booking->refresh()->cafe_table_id)->toBe($other->id);
});

it('refuses to move a booking onto a table that is already booked', function () {
    $booking = makeBooking($this);
    $other = CafeTable::factory()->for($this->floor)->seats(4)->create(['code' => 'A2']);

    makeBooking($this, ['cafe_table_id' => $other->id, 'status' => Booking::STATUS_CONFIRMED]);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.table', $booking), ['cafe_table_id' => $other->id])
        ->assertStatus(409);

    expect($booking->refresh()->cafe_table_id)->not->toBe($other->id);
});

it('refuses to move a booking to a table that is too small', function () {
    $booking = makeBooking($this, ['guests' => 5]);
    $small = CafeTable::factory()->for($this->floor)->seats(2)->create(['code' => 'A3']);

    $this->actingAs($this->admin)
        ->patchJson(route('admin.bookings.table', $booking), ['cafe_table_id' => $small->id])
        ->assertStatus(422);
});

it('blocks non administrators from the booking admin pages', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get(route('admin.bookings.index'))
        ->assertForbidden();
});
