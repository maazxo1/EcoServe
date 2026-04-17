<?php

namespace App\Services;

use App\Models\User;
use App\Models\Achievement;
use App\Models\UserStat;
use App\Models\DailyActivity;
use App\Models\Leaderboard;
use Carbon\Carbon;

class AchievementService
{
    /**
     * Check and unlock all achievements for a user
     * Call this after every activity create/update/delete
     */
    public function checkAndUnlockAchievements($userId)
    {
        $user = User::find($userId);
        if (!$user) return [];
        
        $newlyUnlocked = [];
        
        // Get all achievements
        $achievements = Achievement::all();
        
        foreach ($achievements as $achievement) {
            // Skip if already unlocked
            if ($user->achievements()->where('achievement_id', $achievement->id)->exists()) {
                continue;
            }
            
            // Check if criteria is met
            if ($this->checkAchievementCriteria($user, $achievement)) {
                // Unlock achievement
                $user->achievements()->attach($achievement->id, [
                    'earned_at' => now(),
                    'points_earned' => $achievement->points ?? 10
                ]);
                
                $newlyUnlocked[] = $achievement;
            }
        }
        
        return $newlyUnlocked;
    }
    
    /**
     * Check if user meets achievement criteria
     */
    private function checkAchievementCriteria($user, $achievement)
    {
        $userStat = $user->userStat;
        if (!$userStat) return false;
        
        $criteria = $achievement->criteria_type;
        $value = $achievement->criteria_value;
        
        switch ($criteria) {
            // STREAK ACHIEVEMENTS
            case 'streak_days':
                return $userStat->current_streak >= $value;
            
            // ACTIVITY COUNT ACHIEVEMENTS
            case 'total_activities':
                return $userStat->days_tracked >= $value;
            
            // TOTAL CO2 REDUCTION
            case 'total_co2_saved':
                return $userStat->total_footprint <= $value;
            
            // TREES SAVED
            case 'trees_saved':
                $leaderboard = Leaderboard::where('user_id', $user->id)->first();
                $co2Saved = $leaderboard ? $leaderboard->total_co2_saved : 0;
                $treesSaved = $co2Saved / 21; // 21kg CO2 = 1 tree
                return $treesSaved >= $value;
            
            // LEADERBOARD RANK
            case 'leaderboard_rank':
                $leaderboard = Leaderboard::where('user_id', $user->id)->first();
                return $leaderboard && $leaderboard->rank <= $value;

            // REACH RANK 1
            case 'reach_rank_1':
                $leaderboard = Leaderboard::where('user_id', $user->id)->first();
                return $leaderboard && $leaderboard->rank == 1;

            // ECO-FRIENDLY TRANSPORT (bike/walk)
            case 'eco_transport_count':
                $ecoCount = DailyActivity::where('user_id', $user->id)
                    ->whereIn('transport_mode', ['walk', 'bike'])
                    ->count();
                return $ecoCount >= $value;

            // VEGAN/VEGETARIAN MEALS
            case 'vegan_meals':
                $veganCount = DailyActivity::where('user_id', $user->id)
                    ->where('meals_type', 'vegan')
                    ->sum('meals_count');
                return $veganCount >= $value;

            case 'vegetarian_meals':
                $vegCount = DailyActivity::where('user_id', $user->id)
                    ->whereIn('meals_type', ['vegan', 'vegetarian'])
                    ->sum('meals_count');
                return $vegCount >= $value;

            // RECYCLING COUNT
            case 'recycling_count':
                $recycleCount = DailyActivity::where('user_id', $user->id)
                    ->where('recycled_kg', '>', 0)
                    ->count();
                return $recycleCount >= $value;

            // LOW ELECTRICITY DAY
            case 'low_electricity_days':
                $lowElecDays = DailyActivity::where('user_id', $user->id)
                    ->where('electricity_kwh', '<=', $value)
                    ->count();
                return $lowElecDays >= 1;

            // LOW WATER DAY
            case 'low_water_days':
                $lowWaterDays = DailyActivity::where('user_id', $user->id)
                    ->where('water_liters', '<=', $value)
                    ->count();
                return $lowWaterDays >= 1;

            // PERFECT ECO DAY
            case 'perfect_eco_day':
                $perfectDays = DailyActivity::where('user_id', $user->id)
                    ->whereIn('transport_mode', ['walk', 'bike'])
                    ->where('meals_type', 'vegan')
                    ->where('recycled_kg', '>', 0)
                    ->where('total_co2', '<', 5)
                    ->count();
                return $perfectDays >= $value;

            // FIRST ACTIVITY
            case 'first_activity':
                return $userStat->days_tracked >= 1;

            // WEEKEND WARRIOR
            case 'weekend_activities':
                $weekendCount = DailyActivity::where('user_id', $user->id)
                    ->whereRaw('DAYOFWEEK(date) IN (1, 7)') // Sunday = 1, Saturday = 7
                    ->count();
                return $weekendCount >= $value;

            // MONTH COMPLETION
            case 'full_month':
                $monthActivities = DailyActivity::where('user_id', $user->id)
                    ->whereYear('date', Carbon::now()->year)
                    ->whereMonth('date', Carbon::now()->month)
                    ->distinct('date')
                    ->count();
                return $monthActivities >= $value;
            
            default:
                return false;
        }
    }
    
    /**
     * Get achievement progress for a user
     */
    public function getAchievementProgress($user, $achievement)
    {
        $userStat = $user->userStat;
        if (!$userStat) {
            return ['current' => 0, 'required' => $achievement->criteria_value, 'percentage' => 0];
        }
        
        $criteria = $achievement->criteria_type;
        $required = $achievement->criteria_value;
        $current = 0;
        
        switch ($criteria) {
            case 'streak_days':
                $current = $userStat->current_streak;
                break;
            
            case 'total_activities':
                $current = $userStat->days_tracked;
                break;
            
            case 'trees_saved':
                $leaderboard = Leaderboard::where('user_id', $user->id)->first();
                $co2Saved = $leaderboard ? $leaderboard->total_co2_saved : 0;
                $current = floor($co2Saved / 21);
                break;
            
            case 'eco_transport_count':
                $current = DailyActivity::where('user_id', $user->id)
                    ->whereIn('transport_mode', ['walk', 'bike'])
                    ->count();
                break;

            case 'vegan_meals':
                $current = DailyActivity::where('user_id', $user->id)
                    ->where('meals_type', 'vegan')
                    ->sum('meals_count');
                break;

            case 'recycling_count':
                $current = DailyActivity::where('user_id', $user->id)
                    ->where('recycled_kg', '>', 0)
                    ->count();
                break;

            case 'leaderboard_rank':
                $leaderboard = Leaderboard::where('user_id', $user->id)->first();
                $current = $leaderboard ? $leaderboard->rank : 999;
                $required = $achievement->criteria_value;
                break;
            
            default:
                $current = 0;
        }
        
        $percentage = $required > 0 ? min(100, ($current / $required) * 100) : 0;
        
        return [
            'current' => $current,
            'required' => $required,
            'percentage' => round($percentage, 1)
        ];
    }
    
    /**
     * Get user's total achievement points
     */
    public function getUserPoints($userId)
    {
        $user = User::find($userId);
        if (!$user) return 0;
        
        return $user->achievements()->sum('achievement_user.points_earned') ?? 0;
    }
    
    /**
     * Get achievement rarity (percentage of users who have it)
     */
    public function getAchievementRarity($achievementId)
    {
        $totalUsers = User::count();
        if ($totalUsers == 0) return 100;
        
        $usersWithAchievement = Achievement::find($achievementId)
            ->users()
            ->count();
        
        $percentage = ($usersWithAchievement / $totalUsers) * 100;
        
        if ($percentage < 5) return 'Legendary';
        if ($percentage < 15) return 'Epic';
        if ($percentage < 40) return 'Rare';
        return 'Common';
    }
}