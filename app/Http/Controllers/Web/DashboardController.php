<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyActivity;
use App\Models\UserStat;
use App\Models\Achievement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Get user stats
        $userStats = UserStat::where('user_id', $user->id)->first();
        
        // Get today's activities
        $todayActivities = DailyActivity::where('user_id', $user->id)
            ->whereDate('date', Carbon::today())
            ->get();
        
        // Get this week's carbon footprint
        $weekStart = Carbon::now()->startOfWeek();
        $weeklyFootprint = DailyActivity::where('user_id', $user->id)
            ->whereBetween('date', [$weekStart, Carbon::now()])
            ->sum('co2_generated');
        
        // Get this month's carbon footprint
        $monthStart = Carbon::now()->startOfMonth();
        $monthlyFootprint = DailyActivity::where('user_id', $user->id)
            ->whereBetween('date', [$monthStart, Carbon::now()])
            ->sum('co2_generated');
        
        // Get user achievements count
        $achievementsCount = Achievement::where('user_id', $user->id)->count();
        
        // Get last 7 days data for chart
        $last7Days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $footprint = DailyActivity::where('user_id', $user->id)
                ->whereDate('date', $date)
                ->sum('co2_generated');
            
            $last7Days[] = [
                'date' => $date->format('M d'),
                'footprint' => round($footprint, 2)
            ];
        }
        
        return view('dashboard.index', compact(
            'userStats',
            'todayActivities',
            'weeklyFootprint',
            'monthlyFootprint',
            'achievementsCount',
            'last7Days'
        ));
    }
}