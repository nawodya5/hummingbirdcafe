<?php

namespace Database\Factories;

use App\Models\Floor;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class FloorFactory extends Factory
{
    protected $model = Floor::class;

    public function definition(): array
    {
        return [
            'name' => 'Level '.fake()->unique()->numberBetween(1, 5).' '.Str::title(fake()->word()),
            'description' => fake()->sentence(8),
            'image_path' => null,
            'image_width' => null,
            'image_height' => null,
            'layout_version' => 1,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
