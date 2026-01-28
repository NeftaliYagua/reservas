<?php

declare(strict_types=1);

use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureSystemInstalled;
use App\Http\Middleware\EnsureSystemNotInstalled;
use App\Livewire\SetupWizard;
use Illuminate\Support\Facades\Route;

Route::get('/setup', SetupWizard::class)
    ->middleware([EnsureSystemNotInstalled::class])
    ->name('setup');

Route::get('/sudo/setup', SetupWizard::class)
    ->middleware(['auth', \App\Http\Middleware\EnsureSuperuserRole::class])
    ->name('sudo.setup');

Route::middleware(EnsureSystemInstalled::class)->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::prefix('client')->middleware(['auth', 'verified'])->name('client.')->group(function () {
        Route::get('/dashboard', \App\Livewire\Client\Dashboard::class)->name('dashboard');
        Route::get('/reservations', \App\Livewire\Client\Reservations\Index::class)->name('reservations.index');
        Route::get('/reservations/create', \App\Livewire\Client\Reservations\Create::class)->name('reservations.create');
        Route::get('/reservations/{id}', \App\Livewire\Client\Reservations\Show::class)->name('reservations.show');
        Route::get('/availability', \App\Livewire\Client\Availability\Calendar::class)->name('availability.calendar');
    });

    require __DIR__.'/auth.php';
});
