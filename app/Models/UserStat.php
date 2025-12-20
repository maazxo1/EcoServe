<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStat extends Model
{
    use HasFactory;

    protected $table = 'user_stats';
    
    // Disable Laravel's automatic timestamp management
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'total_days_tracked',
        'best_streak',
        'current_streak',
        'total_co2_saved',
        'trees_equivalent',
    ];

    protected $casts = [
        'total_days_tracked' => 'integer',
        'best_streak' => 'integer',
        'current_streak' => 'integer',
        'total_co2_saved' => 'decimal:2',
        'trees_equivalent' => 'decimal:2',
    ];

    // Manually update updated_at when saving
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
}