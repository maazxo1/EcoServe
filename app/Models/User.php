<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Get the user's statistics
     */
    public function userStat()
    {
        return $this->hasOne(UserStat::class);
    }

    /**
     * Get all daily activities for this user
     */
    public function dailyActivities()
    {
        return $this->hasMany(DailyActivity::class);
    }

    /**
     * Get the leaderboard entry for this user
     */
    public function leaderboard()
    {
        return $this->hasOne(Leaderboard::class);
    }

    /**
     * Get all AI suggestions for this user
     */
    public function aiSuggestions()
    {
        return $this->hasMany(AiSuggestion::class);
    }

    /**
     * Get all achievements earned by this user
     * FIXED: Explicitly specify the pivot table name
     */
    public function achievements()
    {
        return $this->belongsToMany(
            Achievement::class,
            'achievement_user',  // Specify the correct table name
            'user_id',
            'achievement_id'
        )
        ->withPivot('earned_at', 'points_earned', 'is_featured')
        ->withTimestamps();
    }
}