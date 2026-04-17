<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStat extends Model
{
    use HasFactory;

    protected $table = 'user_stats';

    protected $fillable = [
        'user_id',
        'total_footprint',
        'average_daily',
        'days_tracked',
        'current_streak',
        'best_streak',
        'total_points',
        'achievements_count',
        'last_activity_date',
    ];

    protected $casts = [
        'total_footprint' => 'decimal:2',
        'average_daily' => 'decimal:2',
        'days_tracked' => 'integer',
        'current_streak' => 'integer',
        'best_streak' => 'integer',
        'total_points' => 'integer',
        'achievements_count' => 'integer',
        'last_activity_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}