<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyActivity;
use Carbon\Carbon;

class ActivityController extends Controller
{
    /**
     * Display a listing of activities
     */
    public function index(Request $request)
    {
        $activities = DailyActivity::where('user_id', $request->user()->id)
            ->orderBy('date', 'desc')
            ->paginate(15);

        return view('activities.index', compact('activities'));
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
            'date' => 'required|date',
            'activity_type' => 'required|in:transportation,electricity,diet,waste,water',
            'transportation_mode' => 'nullable|string',
            'distance_km' => 'nullable|numeric|min:0',
            'electricity_kwh' => 'nullable|numeric|min:0',
            'diet_type' => 'nullable|string',
            'meals_count' => 'nullable|integer|min:0',
            'waste_kg' => 'nullable|numeric|min:0',
            'water_liters' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        // Calculate CO2 (simplified - implement proper calculation service)
        $co2 = $this->calculateCO2($validated);

        $activity = DailyActivity::create([
            'user_id' => $request->user()->id,
            'date' => $validated['date'],
            'activity_type' => $validated['activity_type'],
            'transportation_mode' => $validated['transportation_mode'] ?? null,
            'distance_km' => $validated['distance_km'] ?? 0,
            'electricity_kwh' => $validated['electricity_kwh'] ?? 0,
            'diet_type' => $validated['diet_type'] ?? null,
            'meals_count' => $validated['meals_count'] ?? 0,
            'waste_kg' => $validated['waste_kg'] ?? 0,
            'water_liters' => $validated['water_liters'] ?? 0,
            'co2_generated' => $co2,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('activities.index')
            ->with('success', 'Activity added successfully!');
    }

    /**
     * Show the form for editing an activity
     */
    public function edit($id)
    {
        $activity = DailyActivity::findOrFail($id);
        
        // Ensure user owns this activity
        if ($activity->user_id !== auth()->id()) {
            abort(403);
        }

        return view('activities.edit', compact('activity'));
    }

    /**
     * Update the specified activity
     */
    public function update(Request $request, $id)
    {
        $activity = DailyActivity::findOrFail($id);
        
        // Ensure user owns this activity
        if ($activity->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'activity_type' => 'required|in:transportation,electricity,diet,waste,water',
            'transportation_mode' => 'nullable|string',
            'distance_km' => 'nullable|numeric|min:0',
            'electricity_kwh' => 'nullable|numeric|min:0',
            'diet_type' => 'nullable|string',
            'meals_count' => 'nullable|integer|min:0',
            'waste_kg' => 'nullable|numeric|min:0',
            'water_liters' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        // Recalculate CO2
        $co2 = $this->calculateCO2($validated);

        $activity->update([
            'date' => $validated['date'],
            'activity_type' => $validated['activity_type'],
            'transportation_mode' => $validated['transportation_mode'] ?? null,
            'distance_km' => $validated['distance_km'] ?? 0,
            'electricity_kwh' => $validated['electricity_kwh'] ?? 0,
            'diet_type' => $validated['diet_type'] ?? null,
            'meals_count' => $validated['meals_count'] ?? 0,
            'waste_kg' => $validated['waste_kg'] ?? 0,
            'water_liters' => $validated['water_liters'] ?? 0,
            'co2_generated' => $co2,
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('activities.index')
            ->with('success', 'Activity updated successfully!');
    }

    /**
     * Remove the specified activity
     */
    public function destroy($id)
    {
        $activity = DailyActivity::findOrFail($id);
        
        // Ensure user owns this activity
        if ($activity->user_id !== auth()->id()) {
            abort(403);
        }

        $activity->delete();

        return redirect()->route('activities.index')
            ->with('success', 'Activity deleted successfully!');
    }

    /**
     * Simplified CO2 calculation
     * TODO: Implement proper CarbonCalculationService
     */
    private function calculateCO2($data)
    {
        $co2 = 0;

        // Transportation (car: 0.2 kg CO2/km, bus: 0.1 kg CO2/km)
        if (isset($data['distance_km'])) {
            $factor = match($data['transportation_mode'] ?? 'car') {
                'car' => 0.2,
                'bus' => 0.1,
                'train' => 0.05,
                'bike' => 0,
                'walk' => 0,
                default => 0.2,
            };
            $co2 += $data['distance_km'] * $factor;
        }

        // Electricity (0.5 kg CO2/kWh average)
        if (isset($data['electricity_kwh'])) {
            $co2 += $data['electricity_kwh'] * 0.5;
        }

        // Diet (meat: 3 kg CO2/meal, vegetarian: 1.5 kg CO2/meal, vegan: 1 kg CO2/meal)
        if (isset($data['meals_count'])) {
            $factor = match($data['diet_type'] ?? 'meat') {
                'meat' => 3,
                'vegetarian' => 1.5,
                'vegan' => 1,
                default => 2,
            };
            $co2 += $data['meals_count'] * $factor;
        }

        // Waste (0.5 kg CO2/kg waste)
        if (isset($data['waste_kg'])) {
            $co2 += $data['waste_kg'] * 0.5;
        }

        // Water (0.001 kg CO2/liter)
        if (isset($data['water_liters'])) {
            $co2 += $data['water_liters'] * 0.001;
        }

        return round($co2, 2);
    }
}