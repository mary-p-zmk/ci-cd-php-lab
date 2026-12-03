<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'type' => fake()->randomElement([
                'Фінансовий звіт',
                'Звіт про відвідування',
                'Звіт про абонементи',
            ]),
            'generated_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'content' => fake()->paragraph(),
        ];
    }
}
