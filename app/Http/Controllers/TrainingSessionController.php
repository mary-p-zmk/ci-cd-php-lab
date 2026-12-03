<?php

namespace App\Http\Controllers;

use App\Models\TrainingSession;
use Illuminate\Http\JsonResponse;

class TrainingSessionController extends Controller
{
    public function index(): JsonResponse
    {
        $sessions = TrainingSession::with('trainer.user')
            ->withCount([
                'bookings as booked_places' => function ($query) {
                    $query->whereIn('status', ['pending', 'confirmed']);
                },
            ])
            ->get()
            ->map(fn ($session) => [
                'id' => $session->id,
                'name' => $session->title,
                'trainer' => $session->trainer->user->name,
                'duration_minutes' => $session->duration,
                'available_places' => max(
                    0,
                    $session->max_participants - $session->booked_places
                ),
            ]);

        return response()->json([
            'message' => 'Розклад тренувань фітнес-центру',
            'data' => $sessions,
        ]);
    }
}
