<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Client;
use App\Models\TrainingSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'session_id' => TrainingSession::factory(),
            'booking_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'status' => fake()->randomElement([
                'pending',
                'confirmed',
                'cancelled',
            ]),
        ];
    }
}
