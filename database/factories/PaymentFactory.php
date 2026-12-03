<?php

namespace Database\Factories;

use App\Models\ClientMembership;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'client_membership_id' => ClientMembership::factory(),
            'amount' => fake()->randomFloat(2, 500, 5000),
            'payment_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'payment_method' => fake()->randomElement([
                'cash',
                'card',
                'bank_transfer',
            ]),
            'status' => fake()->randomElement([
                'pending',
                'completed',
                'failed',
            ]),
        ];
    }
}
