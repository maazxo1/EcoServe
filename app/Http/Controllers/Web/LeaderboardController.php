<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leaderboard;
use App\Models\User;
use Carbon\Carbon;

class LeaderboardController extends Controller
{
    public function index()
    {
        // Get daily leaderboard
        $dailyLeaderboard = Leaderboard::with('user')
            ->where('period_type', 'daily')
            ->where('period_date', Carbon::today())
            ->orderBy('rank')
            ->take(10)
            ->get();

        return view('leaderboard.index', compact('dailyLeaderboard'));
    }
}