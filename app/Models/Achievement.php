<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'badge_icon',
        'badge_type',
        'badge_color',
        'badge_gradient',
        'criteria_type',
        'criteria_value',
        'category',
        'points',
        'rarity'
    ];

    protected $casts = [
        'earned_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Users who have earned this achievement
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'achievement_user')
            ->withPivot('earned_at', 'points_earned', 'is_featured')
            ->withTimestamps();
    }

    /**
     * Get badge gradient based on type
     */
    public function getBadgeGradientAttribute()
    {
        return match($this->badge_type ?? 'default') {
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
        return $this->earned_at ? $this->earned_at->format('M d, Y') : null;
    }

    /**
     * Get time since earned
     */
    public function getTimeSinceAttribute()
    {
        return $this->earned_at ? $this->earned_at->diffForHumans() : 'Not earned yet';
    }
}