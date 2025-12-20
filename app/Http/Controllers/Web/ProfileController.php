<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\UserStat;
use App\Models\Achievement;
use App\Models\DailyActivity;

class ProfileController extends Controller
{
    /**
     * Display user profile
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Get user stats
        $userStats = UserStat::where('user_id', $user->id)->first();
        
        // Get achievement count
        $achievementCount = Achievement::where('user_id', $user->id)->count();
        
        // Get total activities
        $totalActivities = DailyActivity::where('user_id', $user->id)->count();
        
        // Get account age in days
        $accountAge = now()->diffInDays($user->created_at);
        
        return view('profile.index', compact('user', 'userStats', 'achievementCount', 'totalActivities', 'accountAge'));
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profile')->with('success', 'Password updated successfully!');
    }

    /**
     * Upload avatar
     */
    public function uploadAvatar(Request $request)
{
    $request->validate([
        'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $user = auth()->user();

    // Delete old avatar if exists
    if ($user->profile_image && file_exists(public_path('storage/' . $user->profile_image))) {
        unlink(public_path('storage/' . $user->profile_image));
    }

    // Store new avatar
    if ($request->hasFile('avatar')) {
        $file = $request->file('avatar');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('storage/avatars'), $filename);
        
        $user->profile_image = 'avatars/' . $filename;
        $user->save();
    }

    return redirect()->route('profile')->with('success', 'Avatar uploaded successfully!');
}

    /**
     * Delete avatar
     */
    public function deleteAvatar()
{
    $user = auth()->user();

    // Delete avatar file
    if ($user->profile_image && file_exists(public_path('storage/' . $user->profile_image))) {
        unlink(public_path('storage/' . $user->profile_image));
    }

    $user->profile_image = null;
    $user->save();

    return redirect()->route('profile')->with('success', 'Avatar removed successfully!');
}
}