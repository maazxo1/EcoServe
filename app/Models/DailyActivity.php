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
        'date',
        'transport_mode',
        'distance_km',
        'electricity_kwh',
        'water_liters',
        'waste_kg',
        'recycled_kg',
        'meals_type',
        'meals_count',
        'total_co2',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'distance_km' => 'decimal:2',
        'electricity_kwh' => 'decimal:2',
        'water_liters' => 'decimal:2',
        'waste_kg' => 'decimal:2',
        'recycled_kg' => 'decimal:2',
        'meals_count' => 'integer',
        'total_co2' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereYear('date', now()->year)
                     ->whereMonth('date', now()->month);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeByTransportMode($query, $mode)
    {
        return $query->where('transport_mode', $mode);
    }

    public function scopeByMealsType($query, $type)
    {
        return $query->where('meals_type', $type);
    }

    public function getFormattedDateAttribute()
    {
        return $this->date->format('M d, Y');
    }

    public function getTransportModeIconAttribute()
    {
        return match($this->transport_mode) {
            'car' => 'car-front-fill',
            'bike' => 'bicycle',
            'walk' => 'person-walking',
            'public_transport' => 'bus-front-fill',
            'motorcycle' => 'scooter',
            default => 'geo-alt-fill',
        };
    }

    public function getMealsTypeIconAttribute()
    {
        return match($this->meals_type) {
            'vegan' => 'tree-fill',
            'vegetarian' => 'egg-fried',
            'pescatarian' => 'water',
            'meat_based' => 'egg-fill',
            default => 'egg',
        };
    }

    public function getCarbonColorAttribute()
    {
        if ($this->total_co2 < 5) {
            return 'success';
        } elseif ($this->total_co2 < 15) {
            return 'warning';
        } else {
            return 'danger';
        }
    }
}