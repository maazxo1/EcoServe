<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\DailyActivity;
use App\Models\UserStat;
use App\Models\Achievement;
use App\Models\AiSuggestion;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get or create user stats
        $userStats = UserStat::firstOrCreate(
            ['user_id' => $user->id],
            [
                'total_days_tracked' => 0,
                'best_streak' => 0,
                'current_streak' => 0,
                'total_co2_saved' => 0.00,
                'trees_equivalent' => 0.00
            ]
        );

        // Get today's activities
        $todayActivities = DailyActivity::where('user_id', $user->id)
            ->whereDate('activity_date', Carbon::today())
            ->get();

        // Get this week's carbon footprint
        $weekStart = Carbon::now()->startOfWeek();
        $weeklyFootprint = DailyActivity::where('user_id', $user->id)
            ->whereBetween('activity_date', [$weekStart, Carbon::now()])
            ->sum('carbon_footprint');

        // Get this month's carbon footprint
        $monthStart = Carbon::now()->startOfMonth();
        $monthlyFootprint = DailyActivity::where('user_id', $user->id)
            ->whereBetween('activity_date', [$monthStart, Carbon::now()])
            ->sum('carbon_footprint');

        // Get user achievements count
        $achievementsCount = Achievement::where('user_id', $user->id)->count();

        // Get recent achievements (last 3)
        $recentAchievements = Achievement::where('user_id', $user->id)
            ->orderBy('earned_at', 'desc')
            ->limit(3)
            ->get();

        // Get pending AI suggestions (top 3)
        $pendingSuggestions = AiSuggestion::where('user_id', $user->id)
            ->where('is_completed', false)
            ->orderBy('priority', 'desc')
            ->limit(3)
            ->get();

        // Get last 7 days activity data for chart
        $last7Days = [];
        $last7DaysData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $last7Days[] = $date->format('M d');
            
            $dayFootprint = DailyActivity::where('user_id', $user->id)
                ->whereDate('activity_date', $date)
                ->sum('carbon_footprint');
            
            $last7DaysData[] = round($dayFootprint, 2);
        }

        // Get activity breakdown by category (for pie chart)
        $activityBreakdown = [
            'travel' => DailyActivity::where('user_id', $user->id)
                ->whereNotNull('travel_mode')
                ->sum('carbon_footprint'),
            'electricity' => DailyActivity::where('user_id', $user->id)
                ->whereNotNull('electricity_usage')
                ->sum('carbon_footprint') * 0.3, // Rough estimate
            'diet' => DailyActivity::where('user_id', $user->id)
                ->whereNotNull('diet_type')
                ->sum('carbon_footprint') * 0.25, // Rough estimate
            'waste' => DailyActivity::where('user_id', $user->id)
                ->whereNotNull('waste_generated')
                ->sum('carbon_footprint') * 0.15, // Rough estimate
        ];

        // Calculate total CO2 saved (comparison with average)
        $totalActivities = DailyActivity::where('user_id', $user->id)->count();
        $averageCO2PerDay = 50; // Average person's CO2 per day in kg
        $userAverageCO2 = $totalActivities > 0 
            ? DailyActivity::where('user_id', $user->id)->avg('carbon_footprint')
            : 0;
        $co2Saved = max(0, ($averageCO2PerDay - $userAverageCO2) * $totalActivities);

        // Update user stats
        $userStats->total_co2_saved = $co2Saved;
        $userStats->trees_equivalent = round($co2Saved / 20, 2); // 1 tree absorbs ~20kg CO2/year
        $userStats->save();

        // Get user's current rank from leaderboard
        $userRank = DB::table('leaderboard')
            ->where('user_id', $user->id)
            ->value('current_rank') ?? 0;

        return view('dashboard.index', compact(
            'user',
            'userStats',
            'todayActivities',
            'weeklyFootprint',
            'monthlyFootprint',
            'achievementsCount',
            'recentAchievements',
            'pendingSuggestions',
            'last7Days',
            'last7DaysData',
            'activityBreakdown',
            'co2Saved',
            'userRank'
        ));
    }
}