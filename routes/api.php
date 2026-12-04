<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\MembershipApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Авторизація
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Публічний перегляд абонементів
    Route::get('/memberships', [MembershipApiController::class, 'index']);
    Route::get('/memberships/{membership}', [MembershipApiController::class, 'show']);

    // Захищені маршрути
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/user', function (Request $request) {
            return $request->user();
        });

        Route::post('/memberships', [MembershipApiController::class, 'store']);
        Route::put('/memberships/{membership}', [MembershipApiController::class, 'update']);
        Route::patch('/memberships/{membership}', [MembershipApiController::class, 'update']);
        Route::delete('/memberships/{membership}', [MembershipApiController::class, 'destroy']);
    });
});
