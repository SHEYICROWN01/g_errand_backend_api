<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        $customer = User::where('role', 'customer')->inRandomOrder()->first() ?? User::factory()->create(['role' => 'customer']);
        $rider = User::where('role', 'rider')->inRandomOrder()->first();

        $status = $this->faker->randomElement(['pending', 'processing', 'completed', 'cancelled']);

        return [
            'tracking_id' => 'GE-' . now()->format('ymd') . '-' . strtoupper(Str::random(6)),
            'user_id' => $customer->id,
            'rider_id' => ($rider && $status !== 'pending') ? $rider->id : null,
            'status' => $status,
            'total_amount' => $this->faker->randomFloat(2, 1500, 20000),
            'pickup_address' => $this->faker->streetAddress(),
            'delivery_address' => $this->faker->streetAddress(),
            'item_description' => $this->faker->sentence(3),
            'quantity' => $this->faker->numberBetween(1, 5),
            'recipient_name' => $this->faker->name(),
            'recipient_phone' => $this->faker->phoneNumber(),
            'payment_by' => $this->faker->randomElement(['sender', 'recipient']),
            'payment_method' => $this->faker->randomElement(['Card', 'Cash']),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'completed_at' => $status === 'completed' ? now() : null,
            'assigned_at' => $status !== 'pending' ? now() : null,
        ];
    }
}
