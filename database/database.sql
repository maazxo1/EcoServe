-- ==========================================
-- ECO-SERVE FOOTPRINT TRACKER
-- Complete Database Schema
-- ==========================================

-- 1. USERS TABLE
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. PASSWORD RESET TOKENS TABLE
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. FAILED JOBS TABLE
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. PERSONAL ACCESS TOKENS TABLE (Sanctum)
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. DAILY ACTIVITIES TABLE
CREATE TABLE `daily_activities` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `transport_mode` varchar(100) NOT NULL,
  `distance_km` decimal(8,2) DEFAULT NULL,
  `electricity_kwh` decimal(8,2) DEFAULT NULL,
  `water_liters` decimal(8,2) DEFAULT NULL,
  `waste_kg` decimal(8,2) DEFAULT NULL,
  `recycled_kg` decimal(8,2) DEFAULT NULL,
  `meals_type` varchar(100) DEFAULT NULL,
  `meals_count` int(11) DEFAULT NULL,
  `total_co2` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `daily_activities_user_id_foreign` (`user_id`),
  KEY `daily_activities_date_index` (`date`),
  KEY `daily_activities_user_date` (`user_id`, `date`),
  CONSTRAINT `daily_activities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. USER STATS TABLE
CREATE TABLE `user_stats` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total_footprint` decimal(12,2) DEFAULT 0.00,
  `average_daily` decimal(10,2) DEFAULT 0.00,
  `days_tracked` int(11) DEFAULT 0,
  `current_streak` int(11) DEFAULT 0,
  `best_streak` int(11) DEFAULT 0,
  `total_points` int(11) DEFAULT 0,
  `achievements_count` int(11) DEFAULT 0,
  `last_activity_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_stats_user_id_unique` (`user_id`),
  KEY `user_stats_user_id_foreign` (`user_id`),
  CONSTRAINT `user_stats_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. LEADERBOARD TABLE
CREATE TABLE `leaderboard` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rank` int(11) DEFAULT 0,
  `total_co2_saved` decimal(12,2) DEFAULT 0.00,
  `total_points` int(11) DEFAULT 0,
  `streak_days` int(11) DEFAULT 0,
  `achievements_count` int(11) DEFAULT 0,
  `last_updated` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `leaderboard_user_id_unique` (`user_id`),
  KEY `leaderboard_user_id_foreign` (`user_id`),
  KEY `leaderboard_rank_index` (`rank`),
  KEY `leaderboard_total_points` (`total_points` DESC),
  CONSTRAINT `leaderboard_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. ACHIEVEMENTS TABLE (Master List)
CREATE TABLE `achievements` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `badge_icon` varchar(50) DEFAULT '🏆',
  `badge_type` varchar(50) DEFAULT 'bronze',
  `badge_color` varchar(50) DEFAULT '#CD7F32',
  `badge_gradient` varchar(255) DEFAULT 'linear-gradient(135deg, #CD7F32 0%, #8B4513 100%)',
  `criteria_type` varchar(100) NOT NULL,
  `criteria_value` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `points` int(11) DEFAULT 10,
  `rarity` varchar(20) DEFAULT 'Common',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `achievements_category_index` (`category`),
  KEY `achievements_criteria_type_index` (`criteria_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. ACHIEVEMENT_USER TABLE (Pivot - User's Earned Achievements)
CREATE TABLE `achievement_user` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `achievement_id` bigint(20) UNSIGNED NOT NULL,
  `earned_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `points_earned` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `achievement_user_unique` (`user_id`, `achievement_id`),
  KEY `achievement_user_user_id_foreign` (`user_id`),
  KEY `achievement_user_achievement_id_foreign` (`achievement_id`),
  KEY `achievement_user_earned_at` (`earned_at`),
  CONSTRAINT `achievement_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `achievement_user_achievement_id_foreign` FOREIGN KEY (`achievement_id`) REFERENCES `achievements` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. AI SUGGESTIONS TABLE
CREATE TABLE `ai_suggestions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `suggestion_text` text NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `priority` varchar(20) DEFAULT 'medium',
  `is_read` tinyint(1) DEFAULT 0,
  `is_applied` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ai_suggestions_user_id_foreign` (`user_id`),
  KEY `ai_suggestions_is_read_index` (`is_read`),
  CONSTRAINT `ai_suggestions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. MIGRATIONS TABLE
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- END OF SCHEMA
-- ==========================================
