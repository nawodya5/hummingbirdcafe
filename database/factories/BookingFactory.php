<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $timezone = config('cafe.timezone');
        $startsAt = Carbon::instance(fake()->dateTimeBetween('+1 day', '+20 days'))->setTimezone($timezone)->startOfHour();
        $endsAt = $startsAt->copy()->addMinutes((int) config('cafe.booking.duration_minutes'));

        return [
            'reference' => Booking::generateReference(),
            'user_id' => User::factory(),
            'cafe_table_id' => CafeTable::factory(),
            'booking_date' => $startsAt->toDateString(),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'guests' => fake()->numberBetween(1, 4),
            'status' => Booking::STATUS_PENDING,
            'notes' => null,
            'client_token' => (string) Str::uuid(),
            'cancelled_at' => null,
            'cancelled_reason' => null,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Booking::STATUS_CONFIRMED,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now(config('cafe.timezone')),
            'cancelled_reason' => 'Cancelled by customer',
        ]);
    }
}
