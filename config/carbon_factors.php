<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Carbon Emission Factors
    |--------------------------------------------------------------------------
    |
    | These values represent the carbon dioxide (CO2) emissions per unit
    | for different activities. Values are in kg CO2.
    |
    */
    
    'travel' => [
        'car' => 0.21,              // kg CO2 per km
        'motorcycle' => 0.15,       // kg CO2 per km
        'public_transport' => 0.05, // kg CO2 per km
        'bike' => 0,                // kg CO2 per km
        'walk' => 0,                // kg CO2 per km
    ],
    
    'electricity' => 0.5,           // kg CO2 per kWh
    
    'diet' => [
        'meat_based' => 7.0,        // kg CO2 per day
        'pescatarian' => 4.5,       // kg CO2 per day
        'vegetarian' => 3.5,        // kg CO2 per day
        'vegan' => 2.5,             // kg CO2 per day
    ],
    
    'waste' => 0.5,                 // kg CO2 per kg waste
    
    'water' => 0.0003,              // kg CO2 per liter
    
    /*
    |--------------------------------------------------------------------------
    | Recycling Benefits
    |--------------------------------------------------------------------------
    */
    
    'recycling_reduction' => 0.3,   // 30% reduction if recycling is done
    
    /*
    |--------------------------------------------------------------------------
    | Average Person Baseline
    |--------------------------------------------------------------------------
    */
    
    'average_daily_footprint' => 15.0,  // kg CO2 per day (global average)
    'average_monthly_footprint' => 450.0, // kg CO2 per month
    
    /*
    |--------------------------------------------------------------------------
    | Trees Equivalent Calculation
    |--------------------------------------------------------------------------
    */
    
    'tree_co2_absorption' => 21.77,  // kg CO2 absorbed by one tree per year
    
];
