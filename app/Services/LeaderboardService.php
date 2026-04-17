<?php

namespace App\Services;

use App\Models\Leaderboard;
use App\Models\DailyActivity;
use Carbon\Carbon;

class LeaderboardService
{
    /**
     * Update all leaderboard entries and recalculate ranks
     */
    public function updateAllLeaderboards()
    {
        $users = DailyActivity::select('user_id')->distinct()->get();
        
        foreach ($users as $user) {
            $this->updateUserLeaderboard($user->user_id);
        }
        
        // Recalculate all ranks after updating scores
        $this->updateRanks();
    }
    
    /**
     * Update leaderboard for a specific user
     */
    public function updateUserLeaderboard($userId)
    {
        $leaderboard = Leaderboard::firstOrCreate(['user_id' => $userId]);

        // Calculate total CO2 (lower is better)
        $totalCO2 = DailyActivity::where('user_id', $userId)->sum('total_co2');

        // Calculate average CO2 saved (compared to baseline of 50kg/day)
        $activityCount = DailyActivity::where('user_id', $userId)->count();
        $co2Saved = $activityCount > 0 ? max(0, (50 * $activityCount) - $totalCO2) : 0;

        // Get user stats
        $userStat = \App\Models\UserStat::where('user_id', $userId)->first();
        $streakDays = $userStat->current_streak ?? 0;
        $achievementsCount = \App\Models\User::find($userId)->achievements()->count();

        // Calculate total points (achievements + streak bonus)
        $totalPoints = ($achievementsCount * 10) + ($streakDays * 5);

        // Update leaderboard
        $leaderboard->update([
            'total_co2_saved' => $co2Saved,
            'total_points' => $totalPoints,
            'streak_days' => $streakDays,
            'achievements_count' => $achievementsCount,
            'last_updated' => now()
        ]);

        // Recalculate ranks for all users
        $this->updateRanks();

        return $leaderboard->fresh();
    }
    
    /**
     * Update ranks for all users based on total points (HIGHER = BETTER)
     * This runs automatically after every score update
     */
    private function updateRanks()
    {
        // Order by total points descending, then by CO2 saved descending
        $leaderboard = Leaderboard::orderBy('total_points', 'desc')
            ->orderBy('total_co2_saved', 'desc')
            ->get();

        $rank = 1;
        foreach ($leaderboard as $entry) {
            $entry->update([
                'rank' => $rank
            ]);
            $rank++;
        }
    }
    
    /**
     * Get top users from leaderboard
     */
    public function getTopUsers($limit = 10)
    {
        return Leaderboard::with('user')
            ->orderBy('rank', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get user's current rank
     */
    public function getUserRank($userId)
    {
        $leaderboard = Leaderboard::where('user_id', $userId)->first();

        if (!$leaderboard) {
            return null;
        }

        return $leaderboard->rank;
    }
}