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
        
        // Get previous rank before update
        $previousRank = $leaderboard->current_rank ?? 0;
        
        // Calculate scores
        $dailyScore = $this->calculateDailyScore($userId);
        $weeklyScore = $this->calculateWeeklyScore($userId);
        $monthlyScore = $this->calculateMonthlyScore($userId);
        $allTimeScore = $this->calculateAllTimeScore($userId);
        
        // Update scores
        $leaderboard->update([
            'daily_score' => $dailyScore,
            'weekly_score' => $weeklyScore,
            'monthly_score' => $monthlyScore,
            'all_time_score' => $allTimeScore,
            'previous_rank' => $previousRank,
            'updated_at' => now()
        ]);
        
        // Recalculate ranks for all users
        $this->updateRanks();
        
        return $leaderboard->fresh();
    }
    
    /**
     * Calculate daily carbon footprint (today only)
     */
    private function calculateDailyScore($userId)
    {
        return DailyActivity::where('user_id', $userId)
            ->whereDate('activity_date', Carbon::today())
            ->sum('carbon_footprint');
    }
    
    /**
     * Calculate weekly carbon footprint (last 7 days)
     */
    private function calculateWeeklyScore($userId)
    {
        return DailyActivity::where('user_id', $userId)
            ->whereBetween('activity_date', [
                Carbon::now()->subDays(7),
                Carbon::now()
            ])
            ->sum('carbon_footprint');
    }
    
    /**
     * Calculate monthly carbon footprint (current month)
     */
    private function calculateMonthlyScore($userId)
    {
        return DailyActivity::where('user_id', $userId)
            ->whereMonth('activity_date', Carbon::now()->month)
            ->whereYear('activity_date', Carbon::now()->year)
            ->sum('carbon_footprint');
    }
    
    /**
     * Calculate all-time carbon footprint
     */
    private function calculateAllTimeScore($userId)
    {
        return DailyActivity::where('user_id', $userId)
            ->sum('carbon_footprint');
    }
    
    /**
     * Update ranks for all users based on scores (LOWER = BETTER)
     * This runs automatically after every score update
     */
    private function updateRanks()
    {
        // Update daily ranks (ascending - lower CO2 is better)
        $dailyLeaderboard = Leaderboard::orderBy('daily_score', 'asc')->get();
        $rank = 1;
        foreach ($dailyLeaderboard as $entry) {
            $entry->update([
                'current_rank' => $rank
            ]);
            $rank++;
        }
        
        // Note: We're using current_rank for all periods
        // If you want separate ranks per period, add weekly_rank, monthly_rank columns
    }
    
    /**
     * Get top users for a specific period
     */
    public function getTopUsers($period = 'daily', $limit = 10)
    {
        $scoreColumn = $period . '_score';
        
        return Leaderboard::with('user')
            ->orderBy($scoreColumn, 'asc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Get user's rank for a specific period
     */
    public function getUserRank($userId, $period = 'daily')
    {
        $scoreColumn = $period . '_score';
        
        $leaderboard = Leaderboard::where('user_id', $userId)->first();
        
        if (!$leaderboard) {
            return null;
        }
        
        // Count how many users have lower scores (better rank)
        $rank = Leaderboard::where($scoreColumn, '<', $leaderboard->$scoreColumn)->count() + 1;
        
        return $rank;
    }
}