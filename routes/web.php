<?php

use App\Http\Controllers\MembershipController;
use App\Http\Controllers\TrainingSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Система управління фітнес-центром',
        'status' => 'active',
    ]);
})->name('home');

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'application' => 'Fitness Center',
    ]);
})->name('health');

Route::prefix('memberships')->name('memberships.')->group(function () {
    Route::get('/', [MembershipController::class, 'index'])
        ->name('index');

    Route::post('/', [MembershipController::class, 'store'])
        ->middleware('fitness.client')
        ->name('store');

    Route::get('/{id}', [MembershipController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::get('/training-sessions', [TrainingSessionController::class, 'index'])
    ->name('training-sessions.index');
