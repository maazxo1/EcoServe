<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Leaderboard;
use App\Models\DailyActivity;
use App\Models\User;
use Carbon\Carbon;

class LeaderboardController extends Controller
{
    /**
     * Display leaderboard page
     */
    public function index()
    {
        // Update scores before showing leaderboard
        $this->updateAllLeaderboards();

        $dailyLeaderboard = Leaderboard::with('user')
            ->orderBy('daily_score', 'asc')
            ->take(10)
            ->get();

        $weeklyLeaderboard = Leaderboard::with('user')
            ->orderBy('weekly_score', 'asc')
            ->take(10)
            ->get();

        $monthlyLeaderboard = Leaderboard::with('user')
            ->orderBy('monthly_score', 'asc')
            ->take(10)
            ->get();

        $allTimeLeaderboard = Leaderboard::with('user')
            ->orderBy('all_time_score', 'asc')
            ->take(10)
            ->get();

        $userLeaderboard = auth()->check()
            ? Leaderboard::where('user_id', auth()->id())->first()
            : null;

        return view('leaderboard.index', compact(
            'dailyLeaderboard',
            'weeklyLeaderboard',
            'monthlyLeaderboard',
            'allTimeLeaderboard',
            'userLeaderboard'
        ));
    }

    /**
     * Update leaderboard for all users
     */
    private function updateAllLeaderboards()
    {
        foreach (User::pluck('id') as $userId) {
            $this->updateUserLeaderboard($userId);
        }

        $this->updateDailyRanks();
    }

    /**
     * Update single user's scores
     */
    private function updateUserLeaderboard(int $userId)
    {
        $leaderboard = Leaderboard::firstOrCreate(
            ['user_id' => $userId],
            [
                'daily_score' => 0,
                'weekly_score' => 0,
                'monthly_score' => 0,
                'all_time_score' => 0,
                'current_rank' => 0,
                'previous_rank' => 0,
            ]
        );

        $leaderboard->update([
            'daily_score' => round(
                DailyActivity::where('user_id', $userId)
                    ->whereDate('activity_date', Carbon::today())
                    ->sum('carbon_footprint'),
                2
            ),
            'weekly_score' => round(
                DailyActivity::where('user_id', $userId)
                    ->where('activity_date', '>=', Carbon::now()->subDays(7))
                    ->sum('carbon_footprint'),
                2
            ),
            'monthly_score' => round(
                DailyActivity::where('user_id', $userId)
                    ->whereYear('activity_date', now()->year)
                    ->whereMonth('activity_date', now()->month)
                    ->sum('carbon_footprint'),
                2
            ),
            'all_time_score' => round(
                DailyActivity::where('user_id', $userId)->sum('carbon_footprint'),
                2
            ),
        ]);
    }

    /**
     * Update ranks (daily leaderboard)
     */
    private function updateDailyRanks()
    {
        $rank = 1;

        Leaderboard::orderBy('daily_score', 'asc')->each(function ($entry) use (&$rank) {
            $entry->update([
                'previous_rank' => $entry->current_rank,
                'current_rank' => $rank++,
            ]);
        });
    }
}
