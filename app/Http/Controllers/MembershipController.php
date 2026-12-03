<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index(): JsonResponse
    {
        $memberships = Membership::withCount('clients')->get();

        return response()->json($memberships->map(fn ($membership) => [
            'id' => $membership->id,
            'name' => $membership->name,
            'price' => $membership->price,
            'duration_days' => $membership->duration,
            'description' => $membership->description,
            'clients_count' => $membership->clients_count,
        ]));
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

        $membership = Membership::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'duration' => $validated['duration_days'],
            'description' => $validated['description'],
        ]);

        return response()->json([
            'message' => 'Абонемент успішно створено',
            'data' => [
                'id' => $membership->id,
                'name' => $membership->name,
                'price' => $membership->price,
                'duration_days' => $membership->duration,
                'description' => $membership->description,
            ],
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $membership = Membership::find($id);

        if (! $membership) {
            return response()->json([
                'message' => 'Абонемент не знайдено',
            ], 404);
        }

        return response()->json([
            'id' => $membership->id,
            'name' => $membership->name,
            'price' => $membership->price,
            'duration_days' => $membership->duration,
            'description' => $membership->description,
        ]);
    }

    public function edit(string $id): JsonResponse
    {
        $membership = Membership::find($id);

        if (! $membership) {
            return response()->json([
                'message' => 'Абонемент не знайдено',
            ], 404);
        }

        return response()->json([
            'message' => 'Редагування абонемента',
            'data' => $membership,
        ]);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $membership = Membership::find($id);

        if (! $membership) {
            return response()->json([
                'message' => 'Абонемент не знайдено',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'duration_days' => ['sometimes', 'required', 'integer', 'min:1'],
            'description' => ['sometimes', 'required', 'string', 'max:500'],
        ]);

        if (isset($validated['duration_days'])) {
            $validated['duration'] = $validated['duration_days'];
            unset($validated['duration_days']);
        }

        $membership->update($validated);

        return response()->json([
            'message' => 'Абонемент успішно оновлено',
            'data' => $membership,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $membership = Membership::find($id);

        if (! $membership) {
            return response()->json([
                'message' => 'Абонемент не знайдено',
            ], 404);
        }

        $membership->delete();

        return response()->json([
            'message' => 'Абонемент успішно видалено',
        ]);
    }
}
