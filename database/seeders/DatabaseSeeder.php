<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Booking;
use App\Models\Client;
use App\Models\ClientMembership;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Trainer;
use App\Models\TrainingSession;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Створення тренерів
        $trainers = Trainer::factory(3)->create();

        // Створення клієнтів
        $clients = Client::factory(10)->create();

        // Створення абонементів
        $memberships = Membership::factory(4)->create();

        // Створення тренувань для кожного тренера
        $sessions = collect();

        foreach ($trainers as $trainer) {
            $sessions = $sessions->merge(
                TrainingSession::factory(3)->create([
                    'trainer_id' => $trainer->id,
                ])
            );
        }

        // Створення бронювань та відвідувань
        foreach ($clients as $client) {
            $clientSessions = $sessions->random(
                fake()->numberBetween(1, 3)
            );

            foreach ($clientSessions as $session) {
                $booking = Booking::factory()->create([
                    'client_id' => $client->id,
                    'session_id' => $session->id,
                ]);

                Attendance::factory()->create([
                    'booking_id' => $booking->id,
                ]);
            }
        }

        // Призначення абонементів клієнтам та створення платежів
        foreach ($clients as $client) {
            $clientMembership = ClientMembership::factory()->create([
                'client_id' => $client->id,
                'membership_id' => $memberships->random()->id,
            ]);

            Payment::factory()->create([
                'client_membership_id' => $clientMembership->id,
            ]);
        }

        // Створення звітів
        Report::factory(5)->create();
    }
}
