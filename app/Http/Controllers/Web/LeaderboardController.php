<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Leaderboard;
use App\Services\LeaderboardService;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    protected $leaderboardService;
    
    public function __construct(LeaderboardService $leaderboardService)
    {
        $this->middleware('auth');
        $this->leaderboardService = $leaderboardService;
    }

    /**
     * Display the leaderboard
     */
    public function index()
    {
        // Get Top 50 users from leaderboard (ordered by rank)
        $topLeaderboard = $this->getLeaderboardData();

        // Get Current User's Leaderboard Entry
        $userLeaderboard = Leaderboard::where('user_id', auth()->id())->first();

        // If user doesn't have leaderboard entry, create one
        if (!$userLeaderboard) {
            $this->leaderboardService->updateUserLeaderboard(auth()->id());
            $userLeaderboard = Leaderboard::where('user_id', auth()->id())->first();
        }

        return view('leaderboard.index', compact(
            'topLeaderboard',
            'userLeaderboard'
        ));
    }

    /**
     * Get leaderboard data with proper relationships and stats
     */
    private function getLeaderboardData()
    {
        // Get leaderboard entries ordered by rank (ascending - lower rank is better)
        $leaderboard = Leaderboard::with('user')
            ->orderBy('rank', 'asc')
            ->limit(50)
            ->get();
        
        // Enhance each entry with additional user data
        foreach ($leaderboard as $entry) {
            // Get user stats safely
            try {
                if (method_exists($entry->user, 'userStat')) {
                    $userStat = $entry->user->userStat;
                    
                    if ($userStat) {
                        $entry->user->days_tracked = $userStat->days_tracked;
                        $entry->user->current_streak = $userStat->current_streak;
                    } else {
                        // No stats found, use defaults
                        $entry->user->days_tracked = 0;
                        $entry->user->current_streak = 0;
                        
                        // Create empty userStat relation for blade
                        $entry->user->setRelation('userStat', (object)[
                            'days_tracked' => 0,
                            'current_streak' => 0,
                            'total_footprint' => 0
                        ]);
                    }
                } else {
                    // Relationship doesn't exist
                    $entry->user->days_tracked = 0;
                    $entry->user->current_streak = 0;
                    
                    $entry->user->setRelation('userStat', (object)[
                        'days_tracked' => 0,
                        'current_streak' => 0,
                        'total_footprint' => 0
                    ]);
                }
            } catch (\Exception $e) {
                // Error accessing stats, use defaults
                $entry->user->days_tracked = 0;
                $entry->user->current_streak = 0;
                
                $entry->user->setRelation('userStat', (object)[
                    'days_tracked' => 0,
                    'current_streak' => 0,
                    'total_footprint' => 0
                ]);
            }
            
            // Get achievements count safely
            try {
                if (method_exists($entry->user, 'achievements')) {
                    $entry->user->achievements_count = $entry->user->achievements()->count();
                } else {
                    $entry->user->achievements_count = 0;
                }
            } catch (\Exception $e) {
                $entry->user->achievements_count = 0;
            }
        }
        
        return $leaderboard;
    }
    
    /**
     * Manually refresh all leaderboard data (admin function)
     * You can call this via a route if needed
     */
    public function refresh()
    {
        try {
            $this->leaderboardService->updateAllLeaderboards();
            
            return redirect()->route('leaderboard')
                ->with('success', 'Leaderboard refreshed successfully!');
        } catch (\Exception $e) {
            return redirect()->route('leaderboard')
                ->with('error', 'Failed to refresh leaderboard: ' . $e->getMessage());
        }
    }
}