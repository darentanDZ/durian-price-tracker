<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StallController;
use App\Http\Controllers\PriceEntryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PriceAnalyticsController;
use Illuminate\Support\Facades\Route;

// Main dashboard (public)
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Stalls routes
Route::resource('stalls', StallController::class);

// Price entries routes
Route::resource('prices', PriceEntryController::class)->except(['edit', 'update', 'destroy']);

// Review routes
Route::resource('reviews', ReviewController::class)->except(['edit', 'update', 'destroy']);
Route::post('/reviews/{review}/helpful', [ReviewController::class, 'markHelpful'])->name('reviews.helpful')->middleware('auth');

// Analytics routes
Route::get('/analytics/weekly', [PriceAnalyticsController::class, 'weekly'])->name('analytics.weekly');
Route::get('/analytics/by-location', [PriceAnalyticsController::class, 'byLocation'])->name('analytics.by-location');
Route::get('/analytics/compare-varieties', [PriceAnalyticsController::class, 'compareVarieties'])->name('analytics.compare-varieties');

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
