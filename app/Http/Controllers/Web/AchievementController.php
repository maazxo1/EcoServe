<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Services\AchievementService;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    protected $achievementService;
    
    public function __construct(AchievementService $achievementService)
    {
        $this->middleware('auth');
        $this->achievementService = $achievementService;
    }

    /**
     * Display all achievements with progression
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get all achievements grouped by category
        $allAchievements = Achievement::orderBy('category')
            ->orderBy('criteria_value', 'asc')
            ->get();
        
        // Separate earned and locked achievements
        $earnedAchievementIds = $user->achievements()->pluck('achievements.id')->toArray();
        
        $earnedAchievements = $allAchievements->filter(function($achievement) use ($earnedAchievementIds) {
            return in_array($achievement->id, $earnedAchievementIds);
        })->map(function($achievement) use ($user) {
            // Add unlock time
            $pivot = $user->achievements()->where('achievements.id', $achievement->id)->first();
            if ($pivot) {
                $achievement->time_since = $this->getTimeSince($pivot->pivot->earned_at);
                $achievement->points_earned = $pivot->pivot->points_earned ?? $achievement->points;
            }
            return $achievement;
        });
        
        $lockedAchievements = $allAchievements->filter(function($achievement) use ($earnedAchievementIds) {
            return !in_array($achievement->id, $earnedAchievementIds);
        })->map(function($achievement) use ($user) {
            // Add progress information
            $progress = $this->achievementService->getAchievementProgress($user, $achievement);
            $achievement->progress_current = $progress['current'];
            $achievement->progress_required = $progress['required'];
            $achievement->progress_percentage = $progress['percentage'];
            return $achievement;
        });
        
        // Calculate stats
        $stats = [
            'total' => $allAchievements->count(),
            'earned' => $earnedAchievements->count(),
            'bronze' => $earnedAchievements->where('badge_type', 'bronze')->count(),
            'silver' => $earnedAchievements->where('badge_type', 'silver')->count(),
            'gold' => $earnedAchievements->where('badge_type', 'gold')->count(),
            'platinum' => $earnedAchievements->where('badge_type', 'platinum')->count(),
        ];
        
        // Get total points
        $totalPoints = $this->achievementService->getUserPoints($user->id);
        
        // Group achievements by category for better organization
        $categories = [
            'streak' => '🔥 Streak Master',
            'activities' => '📊 Activity Logger',
            'environment' => '🌍 Planet Saver',
            'competitive' => '🥇 Leaderboard Legends',
            'transport' => '🚴 Transport Hero',
            'diet' => '🥗 Diet Champion',
            'waste' => '♻️ Recycling Pro',
            'energy' => '⚡ Energy Saver',
            'water' => '💧 Water Guardian',
            'special' => '🌟 Special Achievements'
        ];
        
        return view('achievements.index', compact(
            'earnedAchievements',
            'lockedAchievements',
            'stats',
            'totalPoints',
            'categories'
        ));
    }
    
    /**
     * Get time since achievement was earned
     */
    private function getTimeSince($earnedAt)
    {
        if (!$earnedAt) return 'Unknown';
        
        $now = now();
        $earned = \Carbon\Carbon::parse($earnedAt);
        
        $diff = $earned->diff($now);
        
        if ($diff->y > 0) {
            return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
        } elseif ($diff->m > 0) {
            return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
        } elseif ($diff->d > 0) {
            return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
        } elseif ($diff->h > 0) {
            return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
        } elseif ($diff->i > 0) {
            return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
        } else {
            return 'Just now';
        }
    }
    
    /**
     * Check achievements for current user (manual trigger)
     */
    public function checkAchievements()
    {
        $newlyUnlocked = $this->achievementService->checkAndUnlockAchievements(auth()->id());
        
        if (count($newlyUnlocked) > 0) {
            $message = 'Congratulations! You unlocked ' . count($newlyUnlocked) . ' new achievement(s)!';
            return redirect()->route('achievements.index')
                ->with('success', $message)
                ->with('newly_unlocked', $newlyUnlocked);
        }
        
        return redirect()->route('achievements.index')
            ->with('info', 'No new achievements unlocked yet. Keep going!');
    }
}