<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $reservation = Reservation::inRandomOrder()->first();
        $amount = $this->faker->randomFloat(2, 20, $reservation?->total_amount ?? 500);

        return [
            'reservation_id' => $reservation?->id ?? Reservation::factory(),
            'amount_paid' => $amount,
            'payment_method' => $this->faker->randomElement(['cash', 'card', 'mobile_money', 'bank_transfer']),
            'payment_date' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d H:i:s'),
            'reference_number' => $this->faker->boolean(70) ? $this->faker->unique()->bothify('REF-#####') : null,
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
