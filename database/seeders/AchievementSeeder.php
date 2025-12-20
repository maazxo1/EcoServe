<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AchievementSeeder extends Seeder
{
    public function run()
    {
        $achievements = [
            // 🔥 STREAK MASTER CATEGORY
            [
                'name' => 'Getting Started',
                'description' => 'Log your first activity!',
                'badge_type' => 'bronze',
                'badge_icon' => '🌟',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'first_activity',
                'criteria_value' => 1,
                'category' => 'streak',
                'points' => 10,
                'rarity' => 'Common'
            ],
            [
                'name' => '3-Day Streak',
                'description' => 'Track activities for 3 consecutive days',
                'badge_type' => 'bronze',
                'badge_icon' => '🔥',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 3,
                'category' => 'streak',
                'points' => 15,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Week Warrior',
                'description' => 'Maintain a 7-day streak',
                'badge_type' => 'silver',
                'badge_icon' => '🔥',
                'badge_color' => 'secondary',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 7,
                'category' => 'streak',
                'points' => 25,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Two Weeks Strong',
                'description' => 'Keep going for 14 days straight!',
                'badge_type' => 'silver',
                'badge_icon' => '🔥',
                'badge_color' => 'secondary',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 14,
                'category' => 'streak',
                'points' => 40,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Month Master',
                'description' => 'Unstoppable! 30-day streak achieved',
                'badge_type' => 'gold',
                'badge_icon' => '🏆',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 30,
                'category' => 'streak',
                'points' => 75,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Dedication King',
                'description' => '60 days of commitment!',
                'badge_type' => 'gold',
                'badge_icon' => '👑',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 60,
                'category' => 'streak',
                'points' => 150,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Century Club',
                'description' => 'Legendary 100-day streak!',
                'badge_type' => 'platinum',
                'badge_icon' => '💎',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 100,
                'category' => 'streak',
                'points' => 250,
                'rarity' => 'Legendary'
            ],
            [
                'name' => 'Year-Long Legend',
                'description' => 'Incredible! 365-day streak!',
                'badge_type' => 'platinum',
                'badge_icon' => '🌟',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'streak_days',
                'criteria_value' => 365,
                'category' => 'streak',
                'points' => 500,
                'rarity' => 'Legendary'
            ],

            // 📊 ACTIVITY LOGGER CATEGORY
            [
                'name' => 'Just Started',
                'description' => 'Log 10 activities',
                'badge_type' => 'bronze',
                'badge_icon' => '📝',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 10,
                'category' => 'activities',
                'points' => 15,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Quarter Century',
                'description' => 'Log 25 activities',
                'badge_type' => 'bronze',
                'badge_icon' => '📊',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 25,
                'category' => 'activities',
                'points' => 25,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Half Century',
                'description' => 'Track 50 activities!',
                'badge_type' => 'silver',
                'badge_icon' => '📈',
                'badge_color' => 'secondary',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 50,
                'category' => 'activities',
                'points' => 50,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Centurion',
                'description' => '100 activities logged!',
                'badge_type' => 'gold',
                'badge_icon' => '💯',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 100,
                'category' => 'activities',
                'points' => 100,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Data Collector',
                'description' => '250 activities tracked!',
                'badge_type' => 'gold',
                'badge_icon' => '📚',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 250,
                'category' => 'activities',
                'points' => 200,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Tracking Master',
                'description' => 'Wow! 500 activities!',
                'badge_type' => 'platinum',
                'badge_icon' => '🎯',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 500,
                'category' => 'activities',
                'points' => 300,
                'rarity' => 'Legendary'
            ],
            [
                'name' => 'Ultimate Logger',
                'description' => 'Legendary! 1000 activities!',
                'badge_type' => 'platinum',
                'badge_icon' => '🏅',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'total_activities',
                'criteria_value' => 1000,
                'category' => 'activities',
                'points' => 500,
                'rarity' => 'Legendary'
            ],

            // 🌍 PLANET SAVER (Trees Saved)
            [
                'name' => 'First Tree',
                'description' => 'Save your first tree equivalent!',
                'badge_type' => 'bronze',
                'badge_icon' => '🌱',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'trees_saved',
                'criteria_value' => 1,
                'category' => 'environment',
                'points' => 10,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Little Forest',
                'description' => 'Save 10 trees worth of CO2!',
                'badge_type' => 'silver',
                'badge_icon' => '🌳',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'trees_saved',
                'criteria_value' => 10,
                'category' => 'environment',
                'points' => 50,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Forest Guardian',
                'description' => 'Save 50 trees equivalent!',
                'badge_type' => 'gold',
                'badge_icon' => '🌲',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'trees_saved',
                'criteria_value' => 50,
                'category' => 'environment',
                'points' => 100,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Rainforest Hero',
                'description' => 'Save 100 trees worth!',
                'badge_type' => 'platinum',
                'badge_icon' => '🏞️',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'trees_saved',
                'criteria_value' => 100,
                'category' => 'environment',
                'points' => 250,
                'rarity' => 'Legendary'
            ],

            // 🥇 LEADERBOARD LEGENDS
            [
                'name' => 'Top 10',
                'description' => 'Reach the top 10 on the leaderboard!',
                'badge_type' => 'bronze',
                'badge_icon' => '🏅',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'leaderboard_rank',
                'criteria_value' => 10,
                'category' => 'competitive',
                'points' => 30,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Top 5',
                'description' => 'Break into the top 5!',
                'badge_type' => 'silver',
                'badge_icon' => '🏆',
                'badge_color' => 'secondary',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'leaderboard_rank',
                'criteria_value' => 5,
                'category' => 'competitive',
                'points' => 50,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Podium Finisher',
                'description' => 'Reach the top 3!',
                'badge_type' => 'gold',
                'badge_icon' => '🥉',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'leaderboard_rank',
                'criteria_value' => 3,
                'category' => 'competitive',
                'points' => 75,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Champion',
                'description' => 'Reach #1 on the leaderboard!',
                'badge_type' => 'platinum',
                'badge_icon' => '👑',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'reach_rank_1',
                'criteria_value' => 1,
                'category' => 'competitive',
                'points' => 150,
                'rarity' => 'Legendary'
            ],

            // 🚴 TRANSPORT HERO
            [
                'name' => 'Eco Commuter',
                'description' => 'Use bike or walk 10 times!',
                'badge_type' => 'bronze',
                'badge_icon' => '🚴',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'eco_transport_count',
                'criteria_value' => 10,
                'category' => 'transport',
                'points' => 20,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Pedal Power',
                'description' => 'Choose eco transport 25 times!',
                'badge_type' => 'silver',
                'badge_icon' => '🚲',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'eco_transport_count',
                'criteria_value' => 25,
                'category' => 'transport',
                'points' => 40,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Green Wheels',
                'description' => 'Eco transport 50 times!',
                'badge_type' => 'gold',
                'badge_icon' => '🌿',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'eco_transport_count',
                'criteria_value' => 50,
                'category' => 'transport',
                'points' => 75,
                'rarity' => 'Epic'
            ],

            // 🥗 DIET CHAMPION
            [
                'name' => 'Plant Curious',
                'description' => 'Try 10 vegan meals!',
                'badge_type' => 'bronze',
                'badge_icon' => '🥗',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'vegan_meals',
                'criteria_value' => 10,
                'category' => 'diet',
                'points' => 20,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Plant-Based Pro',
                'description' => 'Enjoy 50 vegan meals!',
                'badge_type' => 'silver',
                'badge_icon' => '🌱',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'vegan_meals',
                'criteria_value' => 50,
                'category' => 'diet',
                'points' => 50,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Vegan Warrior',
                'description' => '100 vegan meals strong!',
                'badge_type' => 'gold',
                'badge_icon' => '🌿',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'vegan_meals',
                'criteria_value' => 100,
                'category' => 'diet',
                'points' => 100,
                'rarity' => 'Epic'
            ],

            // ♻️ RECYCLING PRO
            [
                'name' => 'First Recycle',
                'description' => 'Recycle for the first time!',
                'badge_type' => 'bronze',
                'badge_icon' => '♻️',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'recycling_count',
                'criteria_value' => 1,
                'category' => 'waste',
                'points' => 10,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Recycling Rookie',
                'description' => 'Recycle 10 times!',
                'badge_type' => 'bronze',
                'badge_icon' => '♻️',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'recycling_count',
                'criteria_value' => 10,
                'category' => 'waste',
                'points' => 20,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Recycling Expert',
                'description' => 'Recycle 50 times!',
                'badge_type' => 'silver',
                'badge_icon' => '♻️',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'recycling_count',
                'criteria_value' => 50,
                'category' => 'waste',
                'points' => 50,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Zero Waste Hero',
                'description' => 'Recycle 100 times!',
                'badge_type' => 'gold',
                'badge_icon' => '🌍',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'recycling_count',
                'criteria_value' => 100,
                'category' => 'waste',
                'points' => 100,
                'rarity' => 'Epic'
            ],

            // ⚡ ENERGY SAVER
            [
                'name' => 'Energy Conscious',
                'description' => 'Use less than 15 kWh in a day!',
                'badge_type' => 'bronze',
                'badge_icon' => '💡',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'low_electricity_days',
                'criteria_value' => 15,
                'category' => 'energy',
                'points' => 15,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Power Saver',
                'description' => 'Use less than 10 kWh in a day!',
                'badge_type' => 'silver',
                'badge_icon' => '⚡',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'low_electricity_days',
                'criteria_value' => 10,
                'category' => 'energy',
                'points' => 30,
                'rarity' => 'Rare'
            ],

            // 💧 WATER GUARDIAN
            [
                'name' => 'Water Wise',
                'description' => 'Use less than 75L water in a day!',
                'badge_type' => 'bronze',
                'badge_icon' => '💧',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #CD7F32, #8B5A28)',
                'criteria_type' => 'low_water_days',
                'criteria_value' => 75,
                'category' => 'water',
                'points' => 15,
                'rarity' => 'Common'
            ],
            [
                'name' => 'Water Saver',
                'description' => 'Use less than 50L water in a day!',
                'badge_type' => 'silver',
                'badge_icon' => '💦',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'low_water_days',
                'criteria_value' => 50,
                'category' => 'water',
                'points' => 30,
                'rarity' => 'Rare'
            ],

            // 🎯 PERFECT ECO DAY
            [
                'name' => 'Perfect Eco Day',
                'description' => 'Achieve an ultra-low carbon day!',
                'badge_type' => 'gold',
                'badge_icon' => '🌟',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #FFD700, #FFA500)',
                'criteria_type' => 'perfect_eco_day',
                'criteria_value' => 1,
                'category' => 'special',
                'points' => 50,
                'rarity' => 'Epic'
            ],
            [
                'name' => 'Eco Perfectionist',
                'description' => 'Achieve 10 perfect eco days!',
                'badge_type' => 'platinum',
                'badge_icon' => '✨',
                'badge_color' => 'success',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'perfect_eco_day',
                'criteria_value' => 10,
                'category' => 'special',
                'points' => 200,
                'rarity' => 'Legendary'
            ],

            // 🌟 SPECIAL ACHIEVEMENTS
            [
                'name' => 'Weekend Warrior',
                'description' => 'Log 10 weekend activities!',
                'badge_type' => 'silver',
                'badge_icon' => '🎉',
                'badge_color' => 'info',
                'badge_gradient' => 'linear-gradient(135deg, #C0C0C0, #808080)',
                'criteria_type' => 'weekend_activities',
                'criteria_value' => 10,
                'category' => 'special',
                'points' => 25,
                'rarity' => 'Rare'
            ],
            [
                'name' => 'Full Month',
                'description' => 'Log activity every day for a full month!',
                'badge_type' => 'platinum',
                'badge_icon' => '📅',
                'badge_color' => 'warning',
                'badge_gradient' => 'linear-gradient(135deg, #E5E4E2, #B8B8B8)',
                'criteria_type' => 'full_month',
                'criteria_value' => 30,
                'category' => 'special',
                'points' => 150,
                'rarity' => 'Legendary'
            ],
        ];

        foreach ($achievements as $achievement) {
            DB::table('achievements')->insert([
                'name' => $achievement['name'],
                'description' => $achievement['description'],
                'badge_type' => $achievement['badge_type'],
                'badge_icon' => $achievement['badge_icon'],
                'badge_color' => $achievement['badge_color'],
                'badge_gradient' => $achievement['badge_gradient'],
                'criteria_type' => $achievement['criteria_type'],
                'criteria_value' => $achievement['criteria_value'],
                'category' => $achievement['category'],
                'points' => $achievement['points'],
                'rarity' => $achievement['rarity'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}