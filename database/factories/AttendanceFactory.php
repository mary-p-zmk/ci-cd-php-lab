<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'attended' => fake()->boolean(80),
            'check_in_time' => fake()->optional()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
