<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class TrainingSessionController extends Controller
{
    public function index(): JsonResponse
    {
        $sessions = [
            [
                'id' => 1,
                'name' => 'Йога',
                'trainer' => 'Олена Коваль',
                'duration_minutes' => 60,
                'available_places' => 8,
            ],
            [
                'id' => 2,
                'name' => 'Силове тренування',
                'trainer' => 'Андрій Мельник',
                'duration_minutes' => 45,
                'available_places' => 5,
            ],
            [
                'id' => 3,
                'name' => 'Функціональний тренінг',
                'trainer' => 'Марія Бондар',
                'duration_minutes' => 50,
                'available_places' => 10,
            ],
        ];

        return response()->json([
            'message' => 'Розклад тренувань фітнес-центру',
            'data' => $sessions,
        ]);
    }
}
