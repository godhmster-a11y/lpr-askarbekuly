<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => response()->json([
    'message' => 'pong',
    'time'    => now()->toIso8601String(),
    'student' => config('lab.slug'),
]));

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::name('api.')->group(function () {
    Route::get('/doctors-stats', StatsController::class)->name('doctors.stats');

    Route::apiResource('doctors', DoctorController::class)->only(['index', 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('doctors', DoctorController::class)->only(['store', 'update', 'destroy']);
    });
});
