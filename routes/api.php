<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AIController;
use App\Http\Controllers\Api\V1\AvailabilityController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\V1\ResourceController;
use App\Http\Controllers\Api\V1\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware(['api'])->group(function () {
    Route::apiResource('reservations', ReservationController::class);
    Route::apiResource('resources', ResourceController::class);
    Route::apiResource('services', ServiceController::class);

    Route::get('availability/resource/{id}', [AvailabilityController::class, 'checkResource'])->name('availability.checkResource');
    Route::get('availability/resource/{id}/slots', [AvailabilityController::class, 'getSlots'])->name('availability.getSlots');
    Route::get('availability/location/{id}', [AvailabilityController::class, 'checkLocation'])->name('availability.checkLocation');

    Route::prefix('ai')->middleware(['auth:sanctum'])->group(function () {
        Route::post('reservations/create', [AIController::class, 'createReservation']);
        Route::get('availability/query', [AIController::class, 'queryAvailability']);
        Route::post('reservations/recurring', [AIController::class, 'createRecurring']);
        Route::post('waitlist/add', [AIController::class, 'addToWaitlist']);
    });
});
