<?php

use App\Http\Controllers\MembershipController;
use App\Http\Controllers\MembershipViewController;
use App\Http\Controllers\TrainingSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'application' => 'Fitness Center',
    ]);
})->name('health');

// JSON routes
Route::prefix('memberships')->name('memberships.')->group(function () {
    Route::get('/', [MembershipController::class, 'index'])
        ->name('index');

    Route::post('/', [MembershipController::class, 'store'])
        ->middleware('fitness.client')
        ->name('store');

    Route::get('/{membership}', [MembershipController::class, 'show'])
        ->whereNumber('membership')
        ->name('show');
});

Route::get('/training-sessions', [TrainingSessionController::class, 'index'])
    ->name('training-sessions.index');

// Blade views
Route::prefix('membership-management')
    ->name('memberships.web.')
    ->controller(MembershipViewController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');

        Route::get('/{membership}/edit', 'edit')
            ->whereNumber('membership')
            ->name('edit');

        Route::put('/{membership}', 'update')
            ->whereNumber('membership')
            ->name('update');

        Route::delete('/{membership}', 'destroy')
            ->whereNumber('membership')
            ->name('destroy');
    });
