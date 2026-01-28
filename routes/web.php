<?php

declare(strict_types=1);

use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureSystemInstalled;
use App\Http\Middleware\EnsureSystemNotInstalled;
use App\Livewire\SetupWizard;
use Illuminate\Support\Facades\Route;

Route::get('/setup', SetupWizard::class)
    ->middleware(EnsureSystemNotInstalled::class)
    ->name('setup');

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

    require __DIR__.'/auth.php';
});
