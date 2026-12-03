<?php

namespace Database\Factories;

use App\Models\Trainer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrainerFactory extends Factory
{
    protected $model = Trainer::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'role' => 'trainer',
            ]),
            'specialization' => fake()->randomElement([
                'Йога',
                'Фітнес',
                'Силові тренування',
                'Пілатес',
                'Функціональний тренінг',
            ]),
            'experience' => fake()->numberBetween(1, 20),
            'bio' => fake()->sentence(),
            'rating' => fake()->randomFloat(2, 3, 5),
        ];
    }
}
