<?php

namespace Database\Factories;

use App\Models\Membership;
use Illuminate\Database\Eloquent\Factories\Factory;

class MembershipFactory extends Factory
{
    protected $model = Membership::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Базовий',
                'Стандартний',
                'Преміум',
                'Безлімітний',
            ]),
            'duration' => fake()->randomElement([30, 90, 180, 365]),
            'price' => fake()->randomFloat(2, 500, 5000),
            'description' => fake()->sentence(),
        ];
    }
}
