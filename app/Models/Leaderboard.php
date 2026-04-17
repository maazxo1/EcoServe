<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leaderboard extends Model
{
    use HasFactory;

    protected $table = 'leaderboard';

    protected $fillable = [
        'user_id',
        'rank',
        'total_co2_saved',
        'total_points',
        'streak_days',
        'achievements_count',
        'last_updated',
    ];

    protected $casts = [
        'rank' => 'integer',
        'total_co2_saved' => 'decimal:2',
        'total_points' => 'integer',
        'streak_days' => 'integer',
        'achievements_count' => 'integer',
        'last_updated' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOrderByRank($query)
    {
        return $query->orderBy('rank', 'asc');
    }

    public function scopeOrderByPoints($query)
    {
        return $query->orderBy('total_points', 'desc');
    }

    public function scopeOrderByCO2Saved($query)
    {
        return $query->orderBy('total_co2_saved', 'desc');
    }
}