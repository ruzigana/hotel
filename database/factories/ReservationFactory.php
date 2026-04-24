<?php

namespace Database\Factories;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        $checkIn = Carbon::instance($this->faker->dateTimeBetween('-3 months', '+1 month'));
        $numNights = $this->faker->numberBetween(1, 10);
        $checkOut = (clone $checkIn)->addDays($numNights);

        $room = Room::inRandomOrder()->first();
        $pricePerNight = $room ? $room->price_per_night : 100;

        return [
            'guest_id' => Guest::inRandomOrder()->first()?->id ?? Guest::factory(),
            'room_id' => $room?->id ?? Room::factory(),
            'check_in_date' => $checkIn->format('Y-m-d'),
            'check_out_date' => $checkOut->format('Y-m-d'),
            'num_nights' => $numNights,
            'total_amount' => $numNights * $pricePerNight,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
            'special_requests' => $this->faker->optional()->sentence(),
        ];
    }
}
