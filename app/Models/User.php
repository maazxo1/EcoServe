<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'total_footprint_score',
        'profile_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'total_footprint_score' => 'decimal:2',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function dailyActivities()
    {
        return $this->hasMany(DailyActivity::class);
    }

    public function leaderboard()
    {
        return $this->hasOne(Leaderboard::class);
    }

    public function aiSuggestions()
    {
        return $this->hasMany(AiSuggestion::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }

    public function stats()
    {
        return $this->hasOne(UserStat::class);
    }

    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }
        return asset('images/default-avatar.png');
    }

    public function updateFootprintScore()
    {
        $totalScore = $this->dailyActivities()->sum('carbon_footprint');
        $this->total_footprint_score = $totalScore;
        $this->save();
        return $totalScore;
    }

    public function hasLoggedToday()
    {
        return $this->dailyActivities()
            ->whereDate('activity_date', today())
            ->exists();
    }
}