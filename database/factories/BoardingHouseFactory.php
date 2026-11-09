<?php

namespace Database\Factories;

use App\Models\BoardingHouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BoardingHouse>
 */
class BoardingHouseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' Boarding House',
            'address' => fake()->address(),
            'contact_number' => fake()->numerify('09#########'),
            'description' => fake()->paragraph(),
        ];
    }
}