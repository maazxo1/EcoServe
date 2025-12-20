<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyActivity extends Model
{
    use HasFactory;

    protected $table = 'daily_activities';

    protected $fillable = [
        'user_id',
        'activity_date',
        'travel_mode',
        'travel_distance',
        'electricity_usage',
        'diet_type',
        'meals_count',
        'waste_generated',
        'water_usage',
        'recycling_done',
        'carbon_footprint',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'travel_distance' => 'decimal:2',
        'electricity_usage' => 'decimal:2',
        'meals_count' => 'integer',
        'waste_generated' => 'decimal:2',
        'water_usage' => 'decimal:2',
        'recycling_done' => 'boolean',
        'carbon_footprint' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('activity_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('activity_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereYear('activity_date', now()->year)
                     ->whereMonth('activity_date', now()->month);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('activity_date', [$startDate, $endDate]);
    }

    public function scopeByTravelMode($query, $mode)
    {
        return $query->where('travel_mode', $mode);
    }

    public function scopeByDietType($query, $type)
    {
        return $query->where('diet_type', $type);
    }

    public function getFormattedDateAttribute()
    {
        return $this->activity_date->format('M d, Y');
    }

    public function getTravelModeIconAttribute()
    {
        return match($this->travel_mode) {
            'car' => 'car-front-fill',
            'bike' => 'bicycle',
            'walk' => 'person-walking',
            'public_transport' => 'bus-front-fill',
            'motorcycle' => 'scooter',
            default => 'geo-alt-fill',
        };
    }

    public function getDietTypeIconAttribute()
    {
        return match($this->diet_type) {
            'vegan' => 'tree-fill',
            'vegetarian' => 'egg-fried',
            'pescatarian' => 'water',
            'meat_based' => 'egg-fill',
            default => 'egg',
        };
    }

    public function getCarbonColorAttribute()
    {
        if ($this->carbon_footprint < 5) {
            return 'success';
        } elseif ($this->carbon_footprint < 15) {
            return 'warning';
        } else {
            return 'danger';
        }
    }
}