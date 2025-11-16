<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StallController;
use App\Http\Controllers\PriceEntryController;
use Illuminate\Support\Facades\Route;

// Main dashboard (public)
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Stalls routes
Route::resource('stalls', StallController::class);

// Price entries routes
Route::resource('prices', PriceEntryController::class)->except(['edit', 'update', 'destroy']);

// User dashboard (authenticated)
Route::get('/my-dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
