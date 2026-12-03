<?php

namespace Database\Factories;

use App\Models\Trainer;
use App\Models\TrainingSession;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrainingSessionFactory extends Factory
{
    protected $model = TrainingSession::class;

    public function definition(): array
    {
        return [
            'trainer_id' => Trainer::factory(),
            'title' => fake()->randomElement([
                'Йога для початківців',
                'Силове тренування',
                'Функціональний тренінг',
                'Пілатес',
                'Кардіотренування',
            ]),
            'description' => fake()->sentence(),
            'date_time' => fake()->dateTimeBetween('now', '+2 months'),
            'duration' => fake()->randomElement([30, 45, 60, 90]),
            'max_participants' => fake()->numberBetween(5, 20),
            'price' => fake()->randomFloat(2, 100, 800),
        ];
    }
}
