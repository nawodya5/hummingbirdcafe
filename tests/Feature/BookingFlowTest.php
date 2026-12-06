<?php

use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\Floor;
use App\Models\User;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->floor = Floor::factory()->create(['name' => 'Ground Floor']);
    $this->smallTable = CafeTable::factory()->for($this->floor)->seats(2)->create(['code' => 'A1']);
    $this->largeTable = CafeTable::factory()->for($this->floor)->seats(6)->create(['code' => 'A2']);
    $this->date = now(config('cafe.timezone'))->addDay()->toDateString();
    $this->time = '10:00';
});

function draftSearch(string $date, array $overrides = []): array
{
    return array_merge([
        'date' => $date,
        'time' => '10:00',
        'guests' => 2,
    ], $overrides);
}

it('renders the booking search page with time slots', function () {
    $this->get(route('bookings.create'))
        ->assertOk()
        ->assertViewHas('slots', fn ($slots) => $slots->isNotEmpty());
});

it('returns time slots as json', function () {
    $this->getJson(route('bookings.slots', ['date' => $this->date]))
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['slots' => [['value', 'label']]]);
});

it('marks tables reserved and too small on the table picker', function () {
    Booking::factory()->for($this->smallTable)->create([
        'starts_at' => $this->date.' 10:00:00',
        'ends_at' => $this->date.' 11:30:00',
        'booking_date' => $this->date,
    ]);

    $response = $this->get(route('bookings.tables', draftSearch($this->date)));

    $response->assertOk();

    $tables = collect($response->viewData('floors'))
        ->flatMap(fn ($floor) => $floor['tables'])
        ->keyBy('code');

    expect($tables['A1']['state'])->toBe('reserved');
    expect($tables['A2']['state'])->toBe('available');
});

it('marks tables as too small when the party exceeds capacity', function () {
    $response = $this->get(route('bookings.tables', draftSearch($this->date, ['guests' => 5])));

    $tables = collect($response->viewData('floors'))
        ->flatMap(fn ($floor) => $floor['tables'])
        ->keyBy('code');

    expect($tables['A1']['state'])->toBe('too_small');
    expect($tables['A2']['state'])->toBe('available');
});

it('creates a booking through the review step', function () {
    $this->actingAs($this->user)
        ->post(route('bookings.review'), draftSearch($this->date, ['cafe_table_id' => $this->smallTable->id]))
        ->assertRedirect(route('bookings.review.show'));

    $this->actingAs($this->user)
        ->get(route('bookings.review.show'))
        ->assertOk()
        ->assertSee('A1');

    $response = $this->actingAs($this->user)->post(route('bookings.store'));

    $booking = Booking::firstWhere('user_id', $this->user->id);

    expect($booking)->not->toBeNull();
    expect($booking->status)->toBe(Booking::STATUS_PENDING);
    expect($booking->starts_at->format('Y-m-d H:i'))->toBe($this->date.' 10:00');

    $response->assertRedirect(route('bookings.show', ['booking' => $booking->reference, 'created' => 1]));
});

it('prevents two customers from booking the same table slot', function () {
    $other = User::factory()->create();

    $this->actingAs($this->user)
        ->post(route('bookings.review'), draftSearch($this->date, ['cafe_table_id' => $this->largeTable->id]));

    $this->actingAs($this->user)->post(route('bookings.store'))->assertRedirect();

    $this->actingAs($other)
        ->post(route('bookings.review'), draftSearch($this->date, ['cafe_table_id' => $this->largeTable->id]))
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->actingAs($other)
        ->withSession(['booking_draft' => [
            'date' => $this->date,
            'time' => $this->time,
            'guests' => 2,
            'cafe_table_id' => $this->largeTable->id,
            'client_token' => (string) Str::uuid(),
            'created_at' => now()->timestamp,
        ]])
        ->post(route('bookings.store'))
        ->assertSessionHasErrors('cafe_table_id');

    expect(Booking::count())->toBe(1);
});

it('rejects a review for a table that is too small', function () {
    $this->actingAs($this->user)
        ->post(route('bookings.review'), [
            'date' => $this->date,
            'time' => $this->time,
            'guests' => 6,
            'cafe_table_id' => $this->smallTable->id,
        ])
        ->assertRedirectContains(route('bookings.create'))
        ->assertSessionHas('error');
});

it('only shows the signed in customer their own bookings', function () {
    $mine = Booking::factory()->for($this->user)->for($this->smallTable)->create([
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(2)->addMinutes(90),
        'booking_date' => now()->addDays(2)->toDateString(),
    ]);

    $theirs = Booking::factory()->for(User::factory())->for($this->largeTable)->create([
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(3)->addMinutes(90),
        'booking_date' => now()->addDays(3)->toDateString(),
    ]);

    $this->actingAs($this->user)
        ->get(route('bookings.index'))
        ->assertOk()
        ->assertSee($mine->reference)
        ->assertDontSee($theirs->reference);

    $this->actingAs($this->user)
        ->get(route('bookings.show', $theirs))
        ->assertNotFound();
});

it('lets a guest choose a table and prompts them to sign in', function () {
    $this->post(route('bookings.review'), draftSearch($this->date, ['cafe_table_id' => $this->smallTable->id]))
        ->assertRedirect(route('bookings.review.show'));

    $this->get(route('bookings.review.show'))
        ->assertOk()
        ->assertSee('Sign in to confirm')
        ->assertDontSee('Confirm booking</button>', false);

    $this->post(route('bookings.store'))->assertRedirect(route('login'));

    expect(Booking::count())->toBe(0);
});

it('returns a signed in customer to their draft after login', function () {
    $this->post(route('bookings.review'), draftSearch($this->date, ['cafe_table_id' => $this->smallTable->id]));

    $this->post(route('login'), [
        'email' => $this->user->email,
        'password' => 'password',
    ])->assertRedirect(route('bookings.review.show'));
});

it('allows a customer to cancel a booking outside the cancellation window', function () {
    $booking = Booking::factory()->for($this->user)->for($this->smallTable)->create([
        'status' => Booking::STATUS_CONFIRMED,
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(3)->addMinutes(90),
        'booking_date' => now()->addDays(3)->toDateString(),
    ]);

    $this->actingAs($this->user)
        ->patch(route('bookings.cancel', $booking))
        ->assertRedirect();

    expect($booking->refresh()->status)->toBe(Booking::STATUS_CANCELLED);
    expect($booking->cancelled_at)->not->toBeNull();
});

it('cancels a booking over ajax and returns the new status', function () {
    $booking = Booking::factory()->for($this->user)->for($this->smallTable)->create([
        'status' => Booking::STATUS_CONFIRMED,
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(2)->addMinutes(90),
        'booking_date' => now()->addDays(2)->toDateString(),
    ]);

    $this->actingAs($this->user)
        ->patchJson(route('bookings.cancel', $booking))
        ->assertOk()
        ->assertJson([
            'success' => true,
            'data' => ['status' => 'cancelled', 'status_label' => 'Cancelled'],
        ]);

    expect($booking->refresh()->status)->toBe(Booking::STATUS_CANCELLED);
});

it('blocks cancellation inside the cancellation window', function () {
    $booking = Booking::factory()->for($this->user)->for($this->smallTable)->create([
        'status' => Booking::STATUS_CONFIRMED,
        'starts_at' => now()->addMinutes(30),
        'ends_at' => now()->addMinutes(120),
        'booking_date' => now()->toDateString(),
    ]);

    $this->actingAs($this->user)
        ->patch(route('bookings.cancel', $booking))
        ->assertSessionHas('error');

    expect($booking->refresh()->status)->toBe(Booking::STATUS_CONFIRMED);
});
