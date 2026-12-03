<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Client;
use App\Models\Trainer;
use App\Models\TrainingSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrainingSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_training_session_list_returns_successful_response(): void
    {
        TrainingSession::factory()->count(3)->create();

        $response = $this->getJson('/training-sessions');

        $response->assertStatus(200)
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'trainer',
                        'duration_minutes',
                        'available_places',
                    ],
                ],
            ]);
    }

    public function test_available_places_exclude_confirmed_and_pending_bookings(): void
    {
        $trainer = Trainer::factory()->create();

        $session = TrainingSession::factory()->create([
            'trainer_id' => $trainer->id,
            'max_participants' => 10,
        ]);

        $clients = Client::factory()->count(3)->create();

        Booking::factory()->create([
            'client_id' => $clients[0]->id,
            'session_id' => $session->id,
            'status' => 'confirmed',
        ]);

        Booking::factory()->create([
            'client_id' => $clients[1]->id,
            'session_id' => $session->id,
            'status' => 'pending',
        ]);

        Booking::factory()->create([
            'client_id' => $clients[2]->id,
            'session_id' => $session->id,
            'status' => 'cancelled',
        ]);

        $response = $this->getJson('/training-sessions');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.available_places', 8);
    }
}
