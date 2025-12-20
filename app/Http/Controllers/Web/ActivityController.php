<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyActivity;
use App\Models\UserStat;
use Carbon\Carbon;

class ActivityController extends Controller
{
    /**
     * Display a listing of activities
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $activities = DailyActivity::where('user_id', $user->id)
            ->orderBy('activity_date', 'desc')
            ->paginate(15);

        $totalFootprint = DailyActivity::where('user_id', $user->id)
            ->sum('carbon_footprint');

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
            'activity_date' => 'required|date|before_or_equal:today',
            'travel_mode' => 'required|in:car,bike,walk,public_transport,motorcycle',
            'travel_distance' => 'required|numeric|min:0|max:1000',
            'electricity_usage' => 'required|numeric|min:0|max:500',
            'diet_type' => 'required|in:vegan,vegetarian,pescatarian,meat_based',
            'meals_count' => 'required|integer|min:1|max:10',
            'waste_generated' => 'required|numeric|min:0|max:100',
            'water_usage' => 'required|numeric|min:0|max:1000',
            'recycling_done' => 'required|boolean',
        ]);

        // Calculate CO2 footprint
        $carbonFootprint = $this->calculateCarbonFootprint($validated);

        DailyActivity::create([
            'user_id' => $request->user()->id,
            'activity_date' => $validated['activity_date'],
            'travel_mode' => $validated['travel_mode'],
            'travel_distance' => $validated['travel_distance'],
            'electricity_usage' => $validated['electricity_usage'],
            'diet_type' => $validated['diet_type'],
            'meals_count' => $validated['meals_count'],
            'waste_generated' => $validated['waste_generated'],
            'water_usage' => $validated['water_usage'],
            'recycling_done' => $validated['recycling_done'],
            'carbon_footprint' => $carbonFootprint,
        ]);

        // Update user stats
        $this->updateUserStats($request->user()->id);

        return redirect()->route('activities.index')
            ->with('success', 'Activity logged successfully! 🌱');
    }

    /**
     * Show the form for editing an activity
     */
    public function edit($id)
    {
        $activity = DailyActivity::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('activities.edit', compact('activity'));
    }

    /**
     * Update the specified activity
     */
    public function update(Request $request, $id)
    {
        $activity = DailyActivity::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'activity_date' => 'required|date|before_or_equal:today',
            'travel_mode' => 'required|in:car,bike,walk,public_transport,motorcycle',
            'travel_distance' => 'required|numeric|min:0|max:1000',
            'electricity_usage' => 'required|numeric|min:0|max:500',
            'diet_type' => 'required|in:vegan,vegetarian,pescatarian,meat_based',
            'meals_count' => 'required|integer|min:1|max:10',
            'waste_generated' => 'required|numeric|min:0|max:100',
            'water_usage' => 'required|numeric|min:0|max:1000',
            'recycling_done' => 'required|boolean',
        ]);

        // Recalculate CO2
        $carbonFootprint = $this->calculateCarbonFootprint($validated);

        $activity->update([
            'activity_date' => $validated['activity_date'],
            'travel_mode' => $validated['travel_mode'],
            'travel_distance' => $validated['travel_distance'],
            'electricity_usage' => $validated['electricity_usage'],
            'diet_type' => $validated['diet_type'],
            'meals_count' => $validated['meals_count'],
            'waste_generated' => $validated['waste_generated'],
            'water_usage' => $validated['water_usage'],
            'recycling_done' => $validated['recycling_done'],
            'carbon_footprint' => $carbonFootprint,
        ]);

        // Update user stats
        $this->updateUserStats($request->user()->id);

        return redirect()->route('activities.index')
            ->with('success', 'Activity updated successfully!');
    }

    /**
     * Remove the specified activity
     */
    public function destroy($id)
    {
        $activity = DailyActivity::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $activity->delete();

        // Update user stats
        $this->updateUserStats(auth()->id());

        return redirect()->route('activities.index')
            ->with('success', 'Activity deleted successfully!');
    }

    /**
     * Calculate carbon footprint based on activity data
     */
    private function calculateCarbonFootprint($data)
    {
        $co2 = 0;

        // Travel emissions (kg CO2 per km)
        $travelEmissions = [
            'car' => 0.21,
            'motorcycle' => 0.15,
            'public_transport' => 0.05,
            'bike' => 0,
            'walk' => 0,
        ];
        $co2 += ($data['travel_distance'] ?? 0) * ($travelEmissions[$data['travel_mode']] ?? 0);

        // Electricity emissions (0.5 kg CO2 per kWh)
        $co2 += ($data['electricity_usage'] ?? 0) * 0.5;

        // Diet emissions (kg CO2 per meal)
        $dietEmissions = [
            'vegan' => 1.5,
            'vegetarian' => 2.5,
            'pescatarian' => 3.0,
            'meat_based' => 5.0,
        ];
        $co2 += ($data['meals_count'] ?? 0) * ($dietEmissions[$data['diet_type']] ?? 0);

        // Waste emissions (0.5 kg CO2 per kg waste, reduced if recycling)
        $wasteEmission = ($data['waste_generated'] ?? 0) * 0.5;
        if ($data['recycling_done']) {
            $wasteEmission *= 0.5; // 50% reduction with recycling
        }
        $co2 += $wasteEmission;

        // Water usage (0.001 kg CO2 per liter)
        $co2 += ($data['water_usage'] ?? 0) * 0.001;

        return round($co2, 2);
    }

    /**
     * Update user statistics
     */
    private function updateUserStats($userId)
    {
        $userStat = UserStat::firstOrCreate(
            ['user_id' => $userId],
            [
                'total_days_tracked' => 0,
                'best_streak' => 0,
                'current_streak' => 0,
                'total_co2_saved' => 0,
                'trees_equivalent' => 0,
            ]
        );

        // Calculate total days tracked
        $totalDays = DailyActivity::where('user_id', $userId)
            ->distinct('activity_date')
            ->count('activity_date');

        $userStat->total_days_tracked = $totalDays;

        // Calculate streak
        $streak = $this->calculateStreak($userId);
        $userStat->current_streak = $streak;
        $userStat->best_streak = max($userStat->best_streak, $streak);

        // Calculate total CO2 (comparison to average)
        $userTotal = DailyActivity::where('user_id', $userId)->sum('carbon_footprint');
        $averageDaily = 50; // Average person's daily CO2 in kg
        $expectedTotal = $totalDays * $averageDaily;
        $co2Saved = max(0, $expectedTotal - $userTotal);
        
        $userStat->total_co2_saved = round($co2Saved, 2);
        $userStat->trees_equivalent = round($co2Saved / 20, 2);

        $userStat->save();
    }

    /**
     * Calculate current streak
     */
    private function calculateStreak($userId)
    {
        $activities = DailyActivity::where('user_id', $userId)
            ->orderBy('activity_date', 'desc')
            ->pluck('activity_date')
            ->map(function($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->unique()
            ->values();

        if ($activities->isEmpty()) {
            return 0;
        }

        $streak = 0;
        $currentDate = Carbon::today();

        foreach ($activities as $activityDate) {
            $date = Carbon::parse($activityDate);
            
            if ($date->isSameDay($currentDate) || $date->isSameDay($currentDate->copy()->subDay())) {
                $streak++;
                $currentDate = $date->copy()->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }
}