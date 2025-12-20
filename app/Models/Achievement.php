<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Achievement extends Model
{
    /**
     * The table associated with the model.
     */
    protected $table = 'achievements';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'badge_name',
        'badge_description',
        'badge_icon',
        'badge_type',
        'earned_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'earned_at' => 'datetime',
    ];

    /**
     * Get the user that owns the achievement.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get badge color based on type
     */
    public function getBadgeColorAttribute()
    {
        return match($this->badge_type) {
            'bronze' => 'warning',
            'silver' => 'secondary',
            'gold' => 'warning',
            'platinum' => 'primary',
            default => 'info'
        };
    }

    /**
     * Get badge gradient based on type
     */
    public function getBadgeGradientAttribute()
    {
        return match($this->badge_type) {
            'bronze' => 'linear-gradient(135deg, #CD7F32 0%, #8B4513 100%)',
            'silver' => 'linear-gradient(135deg, #C0C0C0 0%, #808080 100%)',
            'gold' => 'linear-gradient(135deg, #FFD700 0%, #FFA500 100%)',
            'platinum' => 'linear-gradient(135deg, #E5E4E2 0%, #BCC6CC 100%)',
            default => 'linear-gradient(135deg, #6c757d 0%, #495057 100%)'
        };
    }

    /**
     * Format earned date
     */
    public function getFormattedDateAttribute()
    {
        return $this->earned_at->format('M d, Y');
    }

    /**
     * Get time since earned
     */
    public function getTimeSinceAttribute()
    {
        return $this->earned_at->diffForHumans();
    }
}