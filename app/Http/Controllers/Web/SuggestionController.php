<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AiSuggestion;
use App\Models\DailyActivity;
use Carbon\Carbon;

class SuggestionController extends Controller
{
    /**
     * Display suggestions index
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get pending suggestions
        $pendingSuggestions = AiSuggestion::where('user_id', $user->id)
            ->where('is_applied', 0)
            ->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderBy('created_at', 'desc')
            ->get();

        // Get applied suggestions
        $completedSuggestions = AiSuggestion::where('user_id', $user->id)
            ->where('is_applied', 1)
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        // Calculate stats
        $totalSuggestions = AiSuggestion::where('user_id', $user->id)->count();
        $completedCount = AiSuggestion::where('user_id', $user->id)
            ->where('is_applied', 1)
            ->count();
        $potentialReduction = 0; // Removed estimated_reduction column

        // Auto-generate suggestions if user has none
        if ($totalSuggestions == 0) {
            $this->generateInitialSuggestions($user->id);
            return redirect()->route('suggestions');
        }

        return view('suggestions.index', compact(
            'pendingSuggestions',
            'completedSuggestions',
            'totalSuggestions',
            'completedCount',
            'potentialReduction'
        ));
    }

    /**
     * Mark suggestion as completed
     */
    public function complete(Request $request, $id)
    {
        $suggestion = AiSuggestion::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $suggestion->is_applied = 1;
        $suggestion->save();

        return redirect()->back()
            ->with('success', 'Great job! Suggestion marked as completed! 🎉');
    }

    /**
     * Generate new suggestions based on user activities
     */
    public function generate(Request $request)
    {
        $user = $request->user();
        
        $newSuggestions = $this->generateSuggestionsFromActivities($user->id);

        if ($newSuggestions > 0) {
            return redirect()->back()
                ->with('success', "{$newSuggestions} new suggestions generated based on your activities!");
        }

        return redirect()->back()
            ->with('info', 'Log more activities to get personalized suggestions!');
    }

    /**
     * Generate initial suggestions for new users
     */
    private function generateInitialSuggestions($userId)
    {
        $suggestions = [
            [
                'category' => 'travel',
                'suggestion_text' => 'Try walking or cycling for trips under 2 km instead of driving.',
                'estimated_reduction' => 5.50,
                'priority' => 'high',
            ],
            [
                'category' => 'travel',
                'suggestion_text' => 'Use public transportation instead of driving alone to reduce emissions.',
                'estimated_reduction' => 8.20,
                'priority' => 'high',
            ],
            [
                'category' => 'electricity',
                'suggestion_text' => 'Turn off lights and appliances when not in use to save energy.',
                'estimated_reduction' => 3.50,
                'priority' => 'medium',
            ],
            [
                'category' => 'electricity',
                'suggestion_text' => 'Switch to LED bulbs - they use 75% less energy than traditional bulbs.',
                'estimated_reduction' => 4.00,
                'priority' => 'medium',
            ],
            [
                'category' => 'diet',
                'suggestion_text' => 'Try Meatless Mondays - skip meat once a week to reduce carbon footprint.',
                'estimated_reduction' => 6.50,
                'priority' => 'high',
            ],
            [
                'category' => 'diet',
                'suggestion_text' => 'Buy local and seasonal produce to reduce transportation emissions.',
                'estimated_reduction' => 2.80,
                'priority' => 'medium',
            ],
            [
                'category' => 'waste',
                'suggestion_text' => 'Start composting food waste to reduce landfill methane emissions.',
                'estimated_reduction' => 3.20,
                'priority' => 'medium',
            ],
            [
                'category' => 'waste',
                'suggestion_text' => 'Use reusable bags, bottles, and containers instead of single-use items.',
                'estimated_reduction' => 2.50,
                'priority' => 'low',
            ],
            [
                'category' => 'water',
                'suggestion_text' => 'Take shorter showers (5 minutes or less) to conserve water and energy.',
                'estimated_reduction' => 1.80,
                'priority' => 'low',
            ],
            [
                'category' => 'water',
                'suggestion_text' => 'Fix leaky faucets - a dripping tap wastes up to 15 liters per day.',
                'estimated_reduction' => 1.50,
                'priority' => 'medium',
            ],
        ];

        foreach ($suggestions as $suggestion) {
            AiSuggestion::create([
                'user_id' => $userId,
                'category' => $suggestion['category'],
                'suggestion_text' => $suggestion['suggestion_text'],
                'priority' => $suggestion['priority'],
                'is_applied' => 0,
            ]);
        }
    }

    /**
     * Generate suggestions based on user's recent activities
     */
    private function generateSuggestionsFromActivities($userId)
    {
        $activities = DailyActivity::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->take(7)
            ->get();

        if ($activities->isEmpty()) {
            return 0;
        }

        $newSuggestions = 0;

        // Analyze travel patterns
        $avgTravelDistance = $activities->avg('distance_km');
        $carUsage = $activities->where('transport_mode', 'car')->count();

        if ($carUsage > 3 && $avgTravelDistance < 5) {
            if (!$this->suggestionExists($userId, 'Consider biking or walking for short trips')) {
                AiSuggestion::create([
                    'user_id' => $userId,
                    'category' => 'travel',
                    'suggestion_text' => 'You drive often for short trips. Consider biking or walking for trips under 5km.',
                    'priority' => 'high',
                    'is_applied' => 0,
                ]);
                $newSuggestions++;
            }
        }

        // Analyze electricity usage
        $avgElectricity = $activities->avg('electricity_kwh');
        if ($avgElectricity > 25) {
            if (!$this->suggestionExists($userId, 'Your electricity usage is high')) {
                AiSuggestion::create([
                    'user_id' => $userId,
                    'category' => 'electricity',
                    'suggestion_text' => 'Your electricity usage is high. Consider using energy-efficient appliances.',
                    'priority' => 'high',
                    'is_applied' => 0,
                ]);
                $newSuggestions++;
            }
        }

        // Analyze diet
        $meatBasedDays = $activities->where('meals_type', 'meat_based')->count();
        if ($meatBasedDays > 5) {
            if (!$this->suggestionExists($userId, 'reduce meat consumption')) {
                AiSuggestion::create([
                    'user_id' => $userId,
                    'category' => 'diet',
                    'suggestion_text' => 'Try reducing meat consumption to 3-4 days per week for lower emissions.',
                    'priority' => 'high',
                    'is_applied' => 0,
                ]);
                $newSuggestions++;
            }
        }

        // Analyze waste
        $avgWaste = $activities->avg('waste_kg');
        $recyclingDays = $activities->where('recycled_kg', '>', 0)->count();

        if ($recyclingDays < 3) {
            if (!$this->suggestionExists($userId, 'Start recycling')) {
                AiSuggestion::create([
                    'user_id' => $userId,
                    'category' => 'waste',
                    'suggestion_text' => 'Start recycling regularly - you only recycled ' . $recyclingDays . ' out of 7 days.',
                    'priority' => 'medium',
                    'is_applied' => 0,
                ]);
                $newSuggestions++;
            }
        }

        // Analyze water usage
        $avgWater = $activities->avg('water_liters');
        if ($avgWater > 100) {
            if (!$this->suggestionExists($userId, 'water usage is above average')) {
                AiSuggestion::create([
                    'user_id' => $userId,
                    'category' => 'water',
                    'suggestion_text' => 'Your water usage is above average. Try shorter showers and fix any leaks.',
                    'priority' => 'medium',
                    'is_applied' => 0,
                ]);
                $newSuggestions++;
            }
        }

        return $newSuggestions;
    }

    /**
     * Check if similar suggestion already exists
     */
    private function suggestionExists($userId, $keyword)
    {
        return AiSuggestion::where('user_id', $userId)
            ->where('suggestion_text', 'LIKE', "%{$keyword}%")
            ->where('is_applied', 0)
            ->exists();
    }
}