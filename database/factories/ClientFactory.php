<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'role' => 'client',
            ]),
            'phone' => fake()->numerify('+380#########'),
            'birth_date' => fake()->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
            'membership_status' => fake()->randomElement([
                'active',
                'inactive',
            ]),
        ];
    }
}
