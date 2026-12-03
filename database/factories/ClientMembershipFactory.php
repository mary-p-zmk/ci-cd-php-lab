<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\ClientMembership;
use App\Models\Membership;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientMembershipFactory extends Factory
{
    protected $model = ClientMembership::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'client_id' => Client::factory(),
            'membership_id' => Membership::factory(),
            'start_date' => $startDate,
            'end_date' => (clone $startDate)->modify('+30 days'),
            'status' => fake()->randomElement([
                'active',
                'expired',
                'cancelled',
            ]),
        ];
    }
}
