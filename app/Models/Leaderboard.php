<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leaderboard extends Model
{
    use HasFactory;

    protected $table = 'leaderboard';
    
    // Disable automatic timestamps
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'daily_score',
        'weekly_score',
        'monthly_score',
        'all_time_score',
        'current_rank',
        'previous_rank',
    ];

    protected $casts = [
        'daily_score' => 'decimal:2',
        'weekly_score' => 'decimal:2',
        'monthly_score' => 'decimal:2',
        'all_time_score' => 'decimal:2',
        'current_rank' => 'integer',
        'previous_rank' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($model) {
            $model->updated_at = now();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOrderByDaily($query)
    {
        return $query->orderBy('daily_score', 'desc');
    }

    public function scopeOrderByWeekly($query)
    {
        return $query->orderBy('weekly_score', 'desc');
    }

    public function scopeOrderByMonthly($query)
    {
        return $query->orderBy('monthly_score', 'desc');
    }
}