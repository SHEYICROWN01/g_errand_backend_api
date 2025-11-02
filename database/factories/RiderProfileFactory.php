<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RiderProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'rider_id' => 'GR-' . strtoupper(Str::random(6)),
            'vehicle_type' => $this->faker->randomElement(['Motorcycle', 'Bicycle', 'Car']),
            'plate_number' => $this->faker->unique()->bothify('???-###??'),
            'license_number' => $this->faker->unique()->bothify('LIC-########'),
            'nin' => $this->faker->optional()->numerify('###########'),
            'bvn' => $this->faker->optional()->numerify('###########'),
        ];
    }
}
