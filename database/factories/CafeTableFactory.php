<?php

namespace Database\Factories;

use App\Models\CafeTable;
use App\Models\Floor;
use Illuminate\Database\Eloquent\Factories\Factory;

class CafeTableFactory extends Factory
{
    protected $model = CafeTable::class;

    public function definition(): array
    {
        return [
            'floor_id' => Floor::factory(),
            'code' => 'T'.fake()->unique()->numberBetween(1, 400),
            'capacity' => fake()->randomElement([2, 2, 4, 4, 6, 8]),
            'shape' => fake()->randomElement(['round', 'round', 'square']),
            'x_percent' => fake()->randomFloat(2, 10, 90),
            'y_percent' => fake()->randomFloat(2, 10, 90),
            'is_active' => true,
        ];
    }

    public function seats(int $capacity): static
    {
        return $this->state(fn (array $attributes) => [
            'capacity' => $capacity,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
