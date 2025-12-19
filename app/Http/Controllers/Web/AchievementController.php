<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $achievements = Achievement::where('user_id', $request->user()->id)
            ->orderBy('unlocked_at', 'desc')
            ->get();

        return view('achievements.index', compact('achievements'));
    }
}