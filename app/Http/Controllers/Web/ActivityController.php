<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyActivity;
use App\Models\UserStat;
use App\Services\CarbonCalculationService;
use App\Services\LeaderboardService;
use App\Services\AchievementService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ActivityController extends Controller
{
    protected $carbonService;
    protected $leaderboardService;
    protected $achievementService;
    
    public function __construct(
        CarbonCalculationService $carbonService, 
        LeaderboardService $leaderboardService,
        AchievementService $achievementService
    ) {
        $this->middleware('auth');
        $this->carbonService = $carbonService;
        $this->leaderboardService = $leaderboardService;
        $this->achievementService = $achievementService;
    }

    /**
     * Display a listing of activities
     */
    public function index()
    {
        $activities = DailyActivity::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->paginate(10);

        $totalFootprint = DailyActivity::where('user_id', auth()->id())
            ->sum('total_co2');

        return view('activities.index', compact('activities', 'totalFootprint'));
    }

    /**
     * Show the form for creating a new activity
     */
    public function create()
    {
        return view('activities.create');
    }

    /**
     * Store a newly created activity
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'transport_mode' => 'required|in:walk,bike,public_transport,motorcycle,car',
            'distance_km' => 'required|numeric|min:0|max:1000',
            'electricity_kwh' => 'required|numeric|min:0|max:500',
            'meals_type' => 'required|in:vegan,vegetarian,pescatarian,meat_based',
            'meals_count' => 'required|integer|min:1|max:10',
            'waste_kg' => 'required|numeric|min:0|max:100',
            'recycled_kg' => 'nullable|numeric|min:0|max:100',
            'water_liters' => 'required|numeric|min:0|max:1000',
        ]);

        // Calculate carbon footprint
        $carbonFootprint = $this->carbonService->calculateTotalFootprint(
            $validated['transport_mode'],
            $validated['distance_km'],
            $validated['electricity_kwh'],
            $validated['meals_type'],
            $validated['meals_count'],
            $validated['waste_kg'],
            $validated['recycled_kg'] ?? 0,
            $validated['water_liters']
        );

        // Create activity
        $activity = DailyActivity::create([
            'user_id' => auth()->id(),
            'date' => $validated['date'],
            'transport_mode' => $validated['transport_mode'],
            'distance_km' => $validated['distance_km'],
            'electricity_kwh' => $validated['electricity_kwh'],
            'meals_type' => $validated['meals_type'],
            'meals_count' => $validated['meals_count'],
            'waste_kg' => $validated['waste_kg'],
            'recycled_kg' => $validated['recycled_kg'] ?? 0,
            'water_liters' => $validated['water_liters'],
            'total_co2' => $carbonFootprint,
        ]);
        
        // Update user stats
        $this->updateUserStats(auth()->id());
        
        // AUTO-UPDATE LEADERBOARD
        $this->leaderboardService->updateUserLeaderboard(auth()->id());
        
        // AUTO-CHECK ACHIEVEMENTS
        $newAchievements = $this->achievementService->checkAndUnlockAchievements(auth()->id());
        
        // Show unlock notification if any
        if (count($newAchievements) > 0) {
            session()->flash('achievement_unlocked', $newAchievements);
            
            // Also show success message with achievement count
            return redirect()->route('activities.index')
                ->with('success', 'Activity logged successfully! 🎉 You unlocked ' . count($newAchievements) . ' new achievement(s)!');
        }
        
        return redirect()->route('activities.index')
            ->with('success', 'Activity logged successfully!');
    }

    /**
     * Show the form for editing an activity
     */
    public function edit($id)
    {
        $activity = DailyActivity::where('user_id', auth()->id())
            ->findOrFail($id);
        
        return view('activities.edit', compact('activity'));
    }

    /**
     * Update the specified activity
     */
    public function update(Request $request, $id)
    {
        $activity = DailyActivity::where('user_id', auth()->id())
            ->findOrFail($id);
        
        $validated = $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'transport_mode' => 'required|in:walk,bike,public_transport,motorcycle,car',
            'distance_km' => 'required|numeric|min:0|max:1000',
            'electricity_kwh' => 'required|numeric|min:0|max:500',
            'meals_type' => 'required|in:vegan,vegetarian,pescatarian,meat_based',
            'meals_count' => 'required|integer|min:1|max:10',
            'waste_kg' => 'required|numeric|min:0|max:100',
            'recycled_kg' => 'nullable|numeric|min:0|max:100',
            'water_liters' => 'required|numeric|min:0|max:1000',
        ]);

        // Recalculate carbon footprint
        $carbonFootprint = $this->carbonService->calculateTotalFootprint(
            $validated['transport_mode'],
            $validated['distance_km'],
            $validated['electricity_kwh'],
            $validated['meals_type'],
            $validated['meals_count'],
            $validated['waste_kg'],
            $validated['recycled_kg'] ?? 0,
            $validated['water_liters']
        );

        // Update activity
        $activity->update([
            'date' => $validated['date'],
            'transport_mode' => $validated['transport_mode'],
            'distance_km' => $validated['distance_km'],
            'electricity_kwh' => $validated['electricity_kwh'],
            'meals_type' => $validated['meals_type'],
            'meals_count' => $validated['meals_count'],
            'waste_kg' => $validated['waste_kg'],
            'recycled_kg' => $validated['recycled_kg'] ?? 0,
            'water_liters' => $validated['water_liters'],
            'total_co2' => $carbonFootprint,
        ]);
        
        // Update user stats
        $this->updateUserStats(auth()->id());
        
        // AUTO-UPDATE LEADERBOARD
        $this->leaderboardService->updateUserLeaderboard(auth()->id());
        
        // AUTO-CHECK ACHIEVEMENTS
        $newAchievements = $this->achievementService->checkAndUnlockAchievements(auth()->id());
        
        if (count($newAchievements) > 0) {
            session()->flash('achievement_unlocked', $newAchievements);
            
            return redirect()->route('activities.index')
                ->with('success', 'Activity updated successfully! 🎉 You unlocked ' . count($newAchievements) . ' new achievement(s)!');
        }
        
        return redirect()->route('activities.index')
            ->with('success', 'Activity updated successfully!');
    }

    /**
     * Remove the specified activity
     */
    public function destroy($id)
    {
        $activity = DailyActivity::where('user_id', auth()->id())
            ->findOrFail($id);
        
        $activity->delete();
        
        // Update user stats
        $this->updateUserStats(auth()->id());
        
        // AUTO-UPDATE LEADERBOARD
        $this->leaderboardService->updateUserLeaderboard(auth()->id());
        
        // Note: Deleting activities won't unlock achievements, but might affect progress
        // Optionally check achievements here too if you want
        $newAchievements = $this->achievementService->checkAndUnlockAchievements(auth()->id());
        
        if (count($newAchievements) > 0) {
            session()->flash('achievement_unlocked', $newAchievements);
        }
        
        return redirect()->route('activities.index')
            ->with('success', 'Activity deleted successfully!');
    }
    
    /**
     * Update user statistics
     */
    private function updateUserStats($userId)
    {
        $userStat = UserStat::firstOrCreate(['user_id' => $userId]);

        // Count days tracked
        $daysTracked = DailyActivity::where('user_id', $userId)
            ->distinct('date')
            ->count('date');

        // Calculate total footprint
        $totalFootprint = DailyActivity::where('user_id', $userId)
            ->sum('total_co2');

        // Calculate current streak
        $currentStreak = $this->calculateStreak($userId);

        // Update stats
        $userStat->update([
            'days_tracked' => $daysTracked,
            'total_footprint' => $totalFootprint,
            'current_streak' => $currentStreak,
            'updated_at' => now()
        ]);
    }

    /**
     * Calculate current streak
     */
    private function calculateStreak($userId)
    {
        $activities = DailyActivity::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->pluck('date')
            ->map(function($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->unique()
            ->values();

        if ($activities->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $today = Carbon::today()->format('Y-m-d');
        $yesterday = Carbon::yesterday()->format('Y-m-d');

        // Check if user logged today or yesterday
        if ($activities->first() !== $today && $activities->first() !== $yesterday) {
            return 0;
        }

        // Count consecutive days
        $currentDate = Carbon::parse($activities->first());
        foreach ($activities as $activityDate) {
            $date = Carbon::parse($activityDate);

            if ($date->format('Y-m-d') === $currentDate->format('Y-m-d')) {
                $streak++;
                $currentDate->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }
}