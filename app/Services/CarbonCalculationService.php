<?php

namespace App\Services;

class CarbonCalculationService
{
    /**
     * Carbon emission factors (kg CO2 per unit)
     */
    protected $factors = [
        'travel' => [
            'car' => 0.21,              // kg CO2 per km
            'motorcycle' => 0.15,       // kg CO2 per km
            'public_transport' => 0.05, // kg CO2 per km
            'bike' => 0,                // kg CO2 per km
            'walk' => 0,                // kg CO2 per km
        ],
        'electricity' => 0.5,           // kg CO2 per kWh
        'diet' => [
            'meat_based' => 7.2,        // kg CO2 per day
            'pescatarian' => 5.1,       // kg CO2 per day
            'vegetarian' => 3.8,        // kg CO2 per day
            'vegan' => 2.9,             // kg CO2 per day
        ],
        'waste' => 0.45,                // kg CO2 per kg of waste
        'water' => 0.0003,              // kg CO2 per liter
    ];

    /**
     * Calculate carbon footprint from travel
     */
    public function calculateTravelFootprint($travelMode, $distance)
    {
        if (!$distance || $distance <= 0) {
            return 0;
        }

        $factor = $this->factors['travel'][$travelMode] ?? 0;
        return round($factor * $distance, 2);
    }

    /**
     * Calculate carbon footprint from electricity usage
     */
    public function calculateElectricityFootprint($electricityUsage)
    {
        if (!$electricityUsage || $electricityUsage <= 0) {
            return 0;
        }

        return round($this->factors['electricity'] * $electricityUsage, 2);
    }

    /**
     * Calculate carbon footprint from diet
     */
    public function calculateDietFootprint($dietType, $mealsCount = 3)
    {
        $dailyFactor = $this->factors['diet'][$dietType] ?? $this->factors['diet']['meat_based'];
        
        // Adjust based on number of meals
        $adjustedFactor = ($dailyFactor / 3) * $mealsCount;
        
        return round($adjustedFactor, 2);
    }

    /**
     * Calculate carbon footprint from waste
     */
    public function calculateWasteFootprint($wasteGenerated, $recyclingDone = false)
    {
        if (!$wasteGenerated || $wasteGenerated <= 0) {
            return 0;
        }

        $footprint = $this->factors['waste'] * $wasteGenerated;
        
        // Reduce by 30% if recycling is done
        if ($recyclingDone) {
            $footprint *= 0.7;
        }

        return round($footprint, 2);
    }

    /**
     * Calculate carbon footprint from water usage
     */
    public function calculateWaterFootprint($waterUsage)
    {
        if (!$waterUsage || $waterUsage <= 0) {
            return 0;
        }

        return round($this->factors['water'] * $waterUsage, 2);
    }

    /**
     * Calculate total carbon footprint
     */
    public function calculateTotalFootprint($activityData)
    {
        $travelFootprint = $this->calculateTravelFootprint(
            $activityData['travel_mode'] ?? 'walk',
            $activityData['travel_distance'] ?? 0
        );

        $electricityFootprint = $this->calculateElectricityFootprint(
            $activityData['electricity_usage'] ?? 0
        );

        $dietFootprint = $this->calculateDietFootprint(
            $activityData['diet_type'] ?? 'meat_based',
            $activityData['meals_count'] ?? 3
        );

        $wasteFootprint = $this->calculateWasteFootprint(
            $activityData['waste_generated'] ?? 0,
            $activityData['recycling_done'] ?? false
        );

        $waterFootprint = $this->calculateWaterFootprint(
            $activityData['water_usage'] ?? 0
        );

        $totalFootprint = $travelFootprint + $electricityFootprint + $dietFootprint + 
                         $wasteFootprint + $waterFootprint;

        return round($totalFootprint, 2);
    }

    /**
     * Get carbon breakdown by category
     */
    public function getFootprintBreakdown($activityData)
    {
        return [
            'travel' => $this->calculateTravelFootprint(
                $activityData['travel_mode'] ?? 'walk',
                $activityData['travel_distance'] ?? 0
            ),
            'electricity' => $this->calculateElectricityFootprint(
                $activityData['electricity_usage'] ?? 0
            ),
            'diet' => $this->calculateDietFootprint(
                $activityData['diet_type'] ?? 'meat_based',
                $activityData['meals_count'] ?? 3
            ),
            'waste' => $this->calculateWasteFootprint(
                $activityData['waste_generated'] ?? 0,
                $activityData['recycling_done'] ?? false
            ),
            'water' => $this->calculateWaterFootprint(
                $activityData['water_usage'] ?? 0
            ),
        ];
    }

    /**
     * Calculate trees equivalent
     * Average tree absorbs ~22kg CO2 per year
     */
    public function calculateTreesEquivalent($co2Amount)
    {
        return round($co2Amount / 22, 2);
    }

    /**
     * Get carbon saving tips based on activity
     */
    public function getSavingTips($activityData)
    {
        $tips = [];
        $breakdown = $this->getFootprintBreakdown($activityData);

        // Travel tips
        if ($breakdown['travel'] > 5) {
            $tips[] = [
                'category' => 'travel',
                'tip' => 'Consider using public transport or carpooling to reduce emissions',
                'potential_saving' => round($breakdown['travel'] * 0.7, 2)
            ];
        }

        // Electricity tips
        if ($breakdown['electricity'] > 10) {
            $tips[] = [
                'category' => 'electricity',
                'tip' => 'Switch to LED bulbs and unplug unused devices',
                'potential_saving' => round($breakdown['electricity'] * 0.3, 2)
            ];
        }

        // Diet tips
        if (isset($activityData['diet_type']) && $activityData['diet_type'] === 'meat_based') {
            $tips[] = [
                'category' => 'diet',
                'tip' => 'Try a meat-free day once a week',
                'potential_saving' => round($breakdown['diet'] * 0.4, 2)
            ];
        }

        // Waste tips
        if (!($activityData['recycling_done'] ?? false) && $breakdown['waste'] > 0) {
            $tips[] = [
                'category' => 'waste',
                'tip' => 'Start recycling to reduce your waste footprint by 30%',
                'potential_saving' => round($breakdown['waste'] * 0.3, 2)
            ];
        }

        return $tips;
    }
}