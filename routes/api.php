<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ActivityController;
use App\Http\Controllers\API\LeaderboardController;
use App\Http\Controllers\API\SuggestionController;
use App\Http\Controllers\API\AchievementController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    
    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/me', [AuthController::class, 'me']);

    // Activities
    Route::apiResource('activities', ActivityController::class);
    Route::get('/activities-stats', [ActivityController::class, 'statistics']);

    // Leaderboard
    Route::prefix('leaderboard')->group(function () {
        Route::get('/daily', [LeaderboardController::class, 'daily']);
        Route::get('/weekly', [LeaderboardController::class, 'weekly']);
        Route::get('/monthly', [LeaderboardController::class, 'monthly']);
        Route::get('/all-time', [LeaderboardController::class, 'allTime']);
        Route::post('/update', [LeaderboardController::class, 'update']);
    });

    // AI Suggestions
    Route::prefix('suggestions')->group(function () {
        Route::get('/', [SuggestionController::class, 'index']);
        Route::get('/{id}', [SuggestionController::class, 'show']);
        Route::post('/{id}/complete', [SuggestionController::class, 'markComplete']);
        Route::post('/generate', [SuggestionController::class, 'generate']);
    });

    // Achievements
    Route::prefix('achievements')->group(function () {
        Route::get('/', [AchievementController::class, 'index']);
        Route::get('/available', [AchievementController::class, 'available']);
        Route::post('/check', [AchievementController::class, 'checkAndUnlock']);
    });

    // Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/stats', [DashboardController::class, 'stats']);
        Route::get('/charts', [DashboardController::class, 'charts']);
        Route::get('/overview', [DashboardController::class, 'overview']);
    });

    // Profile
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'show']);
        Route::put('/', [ProfileController::class, 'update']);
        Route::post('/avatar', [ProfileController::class, 'uploadAvatar']);
        Route::delete('/avatar', [ProfileController::class, 'deleteAvatar']);
    });
});