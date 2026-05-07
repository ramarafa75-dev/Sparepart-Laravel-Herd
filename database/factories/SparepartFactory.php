<?php

namespace Database\Factories;

use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sparepart>
 */
class SparepartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'  => fake()->word(),
            'merk'  => fake()->sentence(),
            'price' => fake()->numberBetween(100000, 1500000),
            'stock' => fake()->numberBetween(1, 100),
        ];
    }
}
