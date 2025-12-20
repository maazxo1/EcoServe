<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\ActivityController;
use App\Http\Controllers\Web\LeaderboardController;
use App\Http\Controllers\Web\SuggestionController;
use App\Http\Controllers\Web\AchievementController;
use App\Http\Controllers\Web\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected Routes
Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Activities
    Route::prefix('activities')->group(function () {
        Route::get('/', [ActivityController::class, 'index'])->name('activities.index');
        Route::get('/create', [ActivityController::class, 'create'])->name('activities.create');
        Route::post('/', [ActivityController::class, 'store'])->name('activities.store');
        Route::get('/{id}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
        Route::put('/{id}', [ActivityController::class, 'update'])->name('activities.update');
        Route::delete('/{id}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    });
    
    // Leaderboard
    Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');
    // In routes/web.php
Route::post('/leaderboard/refresh', [LeaderboardController::class, 'refresh'])
    ->name('leaderboard.refresh');
    
    // Suggestions
    
Route::get('/suggestions', [SuggestionController::class, 'index'])->name('suggestions');
Route::post('/suggestions/{id}/complete', [SuggestionController::class, 'complete'])->name('suggestions.complete');
Route::post('/suggestions/generate', [SuggestionController::class, 'generate'])->name('suggestions.generate');
    
    // Achievements
    Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements');
    
    // Profile
// Profile Routes
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
});