<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    protected $model = Room::class;

    public function definition(): array
    {
        return [
            'room_number' => $this->faker->unique()->numberBetween(100, 999),
            'room_type' => $this->faker->randomElement(['Single', 'Double', 'Suite', 'Family']),
            'price_per_night' => $this->faker->randomFloat(2, 40000, 250000),
            'capacity' => $this->faker->numberBetween(1, 6),
            'status' => $this->faker->randomElement(['available', 'occupied', 'maintenance']),
            'description' => $this->faker->optional()->sentence(),
        ];
    }
}
