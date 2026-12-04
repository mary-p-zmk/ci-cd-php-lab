<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMembershipRequest;
use App\Http\Requests\UpdateMembershipRequest;
use App\Models\Membership;
use App\Services\MembershipService;
use Illuminate\Http\JsonResponse;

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

    public function store(
        StoreMembershipRequest $request,
        MembershipService $service
    ): JsonResponse {
        $membership = $service->create($request->validated());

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

    public function show(Membership $membership): JsonResponse
    {
        return response()->json([
            'id' => $membership->id,
            'name' => $membership->name,
            'price' => $membership->price,
            'duration_days' => $membership->duration,
            'description' => $membership->description,
        ]);
    }

    public function edit(Membership $membership): JsonResponse
    {
        return response()->json([
            'message' => 'Редагування абонемента',
            'data' => $membership,
        ]);
    }

    public function update(
        UpdateMembershipRequest $request,
        Membership $membership,
        MembershipService $service
    ): JsonResponse {
        $membership = $service->update(
            $membership,
            $request->validated()
        );

        return response()->json([
            'message' => 'Абонемент успішно оновлено',
            'data' => $membership,
        ]);
    }

    public function destroy(
        Membership $membership,
        MembershipService $service
    ): JsonResponse {
        if (! $service->delete($membership)) {
            return response()->json([
                'message' => 'Неможливо видалити абонемент, призначений клієнтам',
            ], 422);
        }

        return response()->json([
            'message' => 'Абонемент успішно видалено',
        ]);
    }
}
