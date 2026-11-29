<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    private array $memberships = [
        [
            'id' => 1,
            'name' => 'Стандартний абонемент',
            'price' => 1200,
            'duration_days' => 30,
            'description' => 'Доступ до тренажерного залу',
        ],
        [
            'id' => 2,
            'name' => 'Преміум абонемент',
            'price' => 2500,
            'duration_days' => 60,
            'description' => 'Доступ до всіх зон фітнес-центру',
        ],
    ];

    public function index(): JsonResponse
    {
        return response()->json($this->memberships);
    }

    public function create(): JsonResponse
    {
        return response()->json([
            'message' => 'Форма створення абонемента',
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $membership = array_merge(
            ['id' => count($this->memberships) + 1],
            $validated
        );

        return response()->json([
            'message' => 'Абонемент успішно створено',
            'data' => $membership,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $membership = collect($this->memberships)
            ->firstWhere('id', (int) $id);

        if (! $membership) {
            return response()->json([
                'message' => 'Абонемент не знайдено',
            ], 404);
        }

        return response()->json($membership);
    }

    public function edit(string $id): JsonResponse
    {
        return response()->json([
            'message' => 'Редагування абонемента',
            'id' => $id,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        return response()->json([
            'message' => 'Оновлення абонемента',
            'id' => $id,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        return response()->json([
            'message' => 'Видалення абонемента',
            'id' => $id,
        ]);
    }
}
