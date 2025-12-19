<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Achievement Badges Configuration
    |--------------------------------------------------------------------------
    */
    
    'badges' => [
        
        // Beginner Badges
        [
            'name' => 'First Step',
            'description' => 'Log your first activity',
            'icon' => '🌱',
            'type' => 'bronze',
            'criteria' => [
                'type' => 'activities_count',
                'value' => 1
            ]
        ],
        [
            'name' => 'Week Warrior',
            'description' => 'Maintain a 7-day streak',
            'icon' => '📅',
            'type' => 'bronze',
            'criteria' => [
                'type' => 'streak',
                'value' => 7
            ]
        ],
        [
            'name' => 'Recycler',
            'description' => 'Recycle 5 times',
            'icon' => '♻️',
            'type' => 'bronze',
            'criteria' => [
                'type' => 'recycling_count',
                'value' => 5
            ]
        ],
        
        // Intermediate Badges
        [
            'name' => 'Eco Commuter',
            'description' => 'Use bike or walk for 30 days',
            'icon' => '🚴',
            'type' => 'silver',
            'criteria' => [
                'type' => 'eco_travel_days',
                'value' => 30
            ]
        ],
        [
            'name' => 'Energy Saver',
            'description' => 'Reduce electricity by 20%',
            'icon' => '💡',
            'type' => 'silver',
            'criteria' => [
                'type' => 'electricity_reduction',
                'value' => 20
            ]
        ],
        [
            'name' => 'Plant-Based Pro',
            'description' => '15 days of vegan/vegetarian diet',
            'icon' => '🥗',
            'type' => 'silver',
            'criteria' => [
                'type' => 'plant_based_days',
                'value' => 15
            ]
        ],
        [
            'name' => 'Month Master',
            'description' => 'Maintain a 30-day streak',
            'icon' => '📆',
            'type' => 'silver',
            'criteria' => [
                'type' => 'streak',
                'value' => 30
            ]
        ],
        
        // Advanced Badges
        [
            'name' => 'Carbon Neutral',
            'description' => 'Achieve net zero for a month',
            'icon' => '🏆',
            'type' => 'gold',
            'criteria' => [
                'type' => 'monthly_average',
                'value' => 5.0
            ]
        ],
        [
            'name' => 'Leaderboard King',
            'description' => 'Reach top 10 for a month',
            'icon' => '👑',
            'type' => 'gold',
            'criteria' => [
                'type' => 'top_rank',
                'value' => 10
            ]
        ],
        [
            'name' => 'Planet Hero',
            'description' => 'Save 500 kg CO2 total',
            'icon' => '🌍',
            'type' => 'gold',
            'criteria' => [
                'type' => 'total_co2_saved',
                'value' => 500
            ]
        ],
        [
            'name' => 'Century Club',
            'description' => 'Log activities for 100 days',
            'icon' => '💯',
            'type' => 'gold',
            'criteria' => [
                'type' => 'activities_count',
                'value' => 100
            ]
        ],
        
        // Platinum Badges
        [
            'name' => 'Eco Legend',
            'description' => 'Maintain a 100-day streak',
            'icon' => '⭐',
            'type' => 'platinum',
            'criteria' => [
                'type' => 'streak',
                'value' => 100
            ]
        ],
        [
            'name' => 'Climate Champion',
            'description' => 'Save 1000 kg CO2 total',
            'icon' => '🏅',
            'type' => 'platinum',
            'criteria' => [
                'type' => 'total_co2_saved',
                'value' => 1000
            ]
        ],
        
    ],
    
];
