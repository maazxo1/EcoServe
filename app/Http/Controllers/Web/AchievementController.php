<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;
use App\Models\UserStat;
use App\Models\DailyActivity;
use App\Models\Leaderboard;
use Carbon\Carbon;

class AchievementController extends Controller
{
    /**
     * Display all achievements
     */
    public function index(Request $request)
    {
        // Check and unlock new achievements
        $this->checkAndUnlockAchievements(auth()->id());

        // Get user's earned achievements
        $earnedAchievements = Achievement::where('user_id', auth()->id())
            ->orderBy('earned_at', 'desc')
            ->get();

        // Get all possible achievements
        $allAchievements = $this->getAllPossibleAchievements();

        // Separate earned from locked
        $earnedBadgeNames = $earnedAchievements->pluck('badge_name')->toArray();
        $lockedAchievements = array_filter($allAchievements, function($achievement) use ($earnedBadgeNames) {
            return !in_array($achievement['name'], $earnedBadgeNames);
        });

        // Count by type
        $stats = [
            'total' => count($allAchievements),
            'earned' => $earnedAchievements->count(),
            'bronze' => $earnedAchievements->where('badge_type', 'bronze')->count(),
            'silver' => $earnedAchievements->where('badge_type', 'silver')->count(),
            'gold' => $earnedAchievements->where('badge_type', 'gold')->count(),
            'platinum' => $earnedAchievements->where('badge_type', 'platinum')->count(),
        ];

        return view('achievements.index', compact('earnedAchievements', 'lockedAchievements', 'stats'));
    }

    /**
     * Check and unlock achievements for a user
     */
    private function checkAndUnlockAchievements($userId)
    {
        $userStats = UserStat::where('user_id', $userId)->first();
        if (!$userStats) return;

        $achievements = $this->getAllPossibleAchievements();

        foreach ($achievements as $achievement) {
            // Check if already earned
            $alreadyEarned = Achievement::where('user_id', $userId)
                ->where('badge_name', $achievement['name'])
                ->exists();

            if ($alreadyEarned) continue;

            // Check if criteria met
            if ($this->checkCriteria($userId, $achievement['criteria'], $userStats)) {
                Achievement::create([
                    'user_id' => $userId,
                    'badge_name' => $achievement['name'],
                    'badge_description' => $achievement['description'],
                    'badge_icon' => $achievement['icon'],
                    'badge_type' => $achievement['type'],
                    'earned_at' => now(),
                ]);
            }
        }
    }

    /**
     * Check if user meets achievement criteria
     */
    private function checkCriteria($userId, $criteria, $userStats)
    {
        switch ($criteria['type']) {
            case 'activities_count':
                return $userStats->total_days_tracked >= $criteria['value'];

            case 'streak':
                return $userStats->current_streak >= $criteria['value'];

            case 'recycling_count':
                $count = DailyActivity::where('user_id', $userId)
                    ->where('recycling_done', 1)
                    ->count();
                return $count >= $criteria['value'];

            case 'eco_travel_days':
                $count = DailyActivity::where('user_id', $userId)
                    ->whereIn('travel_mode', ['bike', 'walk'])
                    ->count();
                return $count >= $criteria['value'];

            case 'plant_based_days':
                $count = DailyActivity::where('user_id', $userId)
                    ->whereIn('diet_type', ['vegan', 'vegetarian'])
                    ->count();
                return $count >= $criteria['value'];

            case 'monthly_average':
                $monthlyAvg = DailyActivity::where('user_id', $userId)
                    ->whereYear('activity_date', now()->year)
                    ->whereMonth('activity_date', now()->month)
                    ->avg('carbon_footprint');
                return $monthlyAvg <= $criteria['value'];

            case 'total_co2_saved':
                // CO2 saved = baseline (50kg/day) - actual
                $totalActivities = DailyActivity::where('user_id', $userId)->sum('carbon_footprint');
                $daysCounted = $userStats->total_days_tracked;
                $baseline = $daysCounted * 50; // Average person emits ~50kg/day
                $saved = $baseline - $totalActivities;
                return $saved >= $criteria['value'];

            case 'top_rank':
                $leaderboard = Leaderboard::where('user_id', $userId)->first();
                return $leaderboard && $leaderboard->current_rank <= $criteria['value'];

            default:
                return false;
        }
    }

    /**
     * Get all possible achievements
     */
    private function getAllPossibleAchievements()
    {
        return [
            // Bronze Badges
            ['name' => 'First Step', 'description' => 'Log your first activity', 'icon' => '🌱', 'type' => 'bronze', 'criteria' => ['type' => 'activities_count', 'value' => 1]],
            ['name' => 'Week Warrior', 'description' => 'Maintain a 7-day streak', 'icon' => '📅', 'type' => 'bronze', 'criteria' => ['type' => 'streak', 'value' => 7]],
            ['name' => 'Recycler', 'description' => 'Recycle 5 times', 'icon' => '♻️', 'type' => 'bronze', 'criteria' => ['type' => 'recycling_count', 'value' => 5]],
            
            // Silver Badges
            ['name' => 'Eco Commuter', 'description' => 'Use bike or walk for 30 days', 'icon' => '🚴', 'type' => 'silver', 'criteria' => ['type' => 'eco_travel_days', 'value' => 30]],
            ['name' => 'Plant-Based Pro', 'description' => '15 days of vegan/vegetarian diet', 'icon' => '🥗', 'type' => 'silver', 'criteria' => ['type' => 'plant_based_days', 'value' => 15]],
            ['name' => 'Month Master', 'description' => 'Maintain a 30-day streak', 'icon' => '📆', 'type' => 'silver', 'criteria' => ['type' => 'streak', 'value' => 30]],
            
            // Gold Badges
            ['name' => 'Carbon Neutral', 'description' => 'Monthly average under 5kg CO2', 'icon' => '🏆', 'type' => 'gold', 'criteria' => ['type' => 'monthly_average', 'value' => 5.0]],
            ['name' => 'Leaderboard King', 'description' => 'Reach top 10 rank', 'icon' => '👑', 'type' => 'gold', 'criteria' => ['type' => 'top_rank', 'value' => 10]],
            ['name' => 'Planet Hero', 'description' => 'Save 500 kg CO2 total', 'icon' => '🌍', 'type' => 'gold', 'criteria' => ['type' => 'total_co2_saved', 'value' => 500]],
            ['name' => 'Century Club', 'description' => 'Log 100 activities', 'icon' => '💯', 'type' => 'gold', 'criteria' => ['type' => 'activities_count', 'value' => 100]],
            
            // Platinum Badges
            ['name' => 'Eco Legend', 'description' => 'Maintain a 100-day streak', 'icon' => '⭐', 'type' => 'platinum', 'criteria' => ['type' => 'streak', 'value' => 100]],
            ['name' => 'Climate Champion', 'description' => 'Save 1000 kg CO2 total', 'icon' => '🏅', 'type' => 'platinum', 'criteria' => ['type' => 'total_co2_saved', 'value' => 1000]],
        ];
    }
}