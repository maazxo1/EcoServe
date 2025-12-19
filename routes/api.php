<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ActivityController;
use App\Http\Controllers\API\LeaderboardController;
use App\Http\Controllers\API\SuggestionController;
use App\Http\Controllers\API\AchievementController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    
    // User Info
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Activities API
    Route::prefix('activities')->group(function () {
        Route::get('/', [ActivityController::class, 'index']);
        Route::post('/', [ActivityController::class, 'store']);
        Route::get('/{activity}', [ActivityController::class, 'show']);
        Route::put('/{activity}', [ActivityController::class, 'update']);
        Route::delete('/{activity}', [ActivityController::class, 'destroy']);
        Route::get('/stats/weekly', [ActivityController::class, 'weeklyStats']);
        Route::get('/stats/monthly', [ActivityController::class, 'monthlyStats']);
    });
    
    // Leaderboard API
    Route::prefix('leaderboard')->group(function () {
        Route::get('/daily', [LeaderboardController::class, 'daily']);
        Route::get('/weekly', [LeaderboardController::class, 'weekly']);
        Route::get('/monthly', [LeaderboardController::class, 'monthly']);
        Route::get('/user-rank', [LeaderboardController::class, 'userRank']);
    });
    
    // Suggestions API
    Route::prefix('suggestions')->group(function () {
        Route::get('/', [SuggestionController::class, 'index']);
        Route::post('/{suggestion}/complete', [SuggestionController::class, 'complete']);
        Route::post('/generate', [SuggestionController::class, 'generate']);
    });
    
    // Achievements API
    Route::prefix('achievements')->group(function () {
        Route::get('/', [AchievementController::class, 'index']);
        Route::get('/available', [AchievementController::class, 'available']);
    });
});
