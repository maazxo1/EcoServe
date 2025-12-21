-- ============================================
-- Eco Footprint Tracker - Database Schema
-- ============================================

-- Create Database
CREATE DATABASE IF NOT EXISTS eco_footprint_tracker 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE eco_footprint_tracker;

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    total_footprint_score DECIMAL(10, 2) DEFAULT 0.00,
    profile_image VARCHAR(255) NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: daily_activities
-- ============================================
CREATE TABLE daily_activities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    activity_date DATE NOT NULL,
    travel_mode ENUM('car', 'bike', 'walk', 'public_transport', 'motorcycle') DEFAULT 'walk',
    travel_distance DECIMAL(8, 2) DEFAULT 0.00 COMMENT 'Distance in kilometers',
    electricity_usage DECIMAL(8, 2) DEFAULT 0.00 COMMENT 'Electricity in kWh',
    diet_type ENUM('vegan', 'vegetarian', 'pescatarian', 'meat_based') DEFAULT 'meat_based',
    meals_count INT DEFAULT 3,
    waste_generated DECIMAL(8, 2) DEFAULT 0.00 COMMENT 'Waste in kilograms',
    water_usage DECIMAL(8, 2) DEFAULT 0.00 COMMENT 'Water in liters',
    recycling_done BOOLEAN DEFAULT FALSE,
    carbon_footprint DECIMAL(10, 2) DEFAULT 0.00 COMMENT 'Total CO2 in kg',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, activity_date),
    INDEX idx_activity_date (activity_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: leaderboard
-- ============================================
CREATE TABLE leaderboard (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    daily_score DECIMAL(10, 2) DEFAULT 0.00,
    weekly_score DECIMAL(10, 2) DEFAULT 0.00,
    monthly_score DECIMAL(10, 2) DEFAULT 0.00,
    all_time_score DECIMAL(10, 2) DEFAULT 0.00,
    current_rank INT DEFAULT 0,
    previous_rank INT DEFAULT 0,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_daily_score (daily_score),
    INDEX idx_weekly_score (weekly_score),
    INDEX idx_monthly_score (monthly_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: ai_suggestions
-- ============================================
CREATE TABLE ai_suggestions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    category ENUM('travel', 'electricity', 'diet', 'waste', 'water') NOT NULL,
    suggestion_text TEXT NOT NULL,
    estimated_reduction DECIMAL(8, 2) DEFAULT 0.00 COMMENT 'Estimated CO2 reduction in kg',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    is_completed BOOLEAN DEFAULT FALSE,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_category (user_id, category),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: achievements
-- ============================================
CREATE TABLE achievements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    badge_name VARCHAR(255) NOT NULL,
    badge_description TEXT NULL,
    badge_icon VARCHAR(50) NULL,
    badge_type ENUM('bronze', 'silver', 'gold', 'platinum') DEFAULT 'bronze',
    earned_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_achievements (user_id),
    INDEX idx_badge_type (badge_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: user_stats
-- ============================================
CREATE TABLE user_stats (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    total_days_tracked INT DEFAULT 0,
    best_streak INT DEFAULT 0,
    current_streak INT DEFAULT 0,
    total_co2_saved DECIMAL(10, 2) DEFAULT 0.00 COMMENT 'Total CO2 saved in kg',
    trees_equivalent DECIMAL(10, 2) DEFAULT 0.00 COMMENT 'Equivalent trees planted',
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: password_reset_tokens
-- ============================================
CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: failed_jobs
-- ============================================
CREATE TABLE failed_jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(255) NOT NULL UNIQUE,
    connection TEXT NOT NULL,
    queue TEXT NOT NULL,
    payload LONGTEXT NOT NULL,
    exception LONGTEXT NOT NULL,
    failed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: personal_access_tokens (For API Authentication)
-- ============================================
CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    abilities TEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_tokenable (tokenable_type, tokenable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Insert Sample Data (Optional)
-- ============================================

-- Sample User (Password: password)
INSERT INTO users (name, email, password, created_at) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());

-- ============================================
-- Success Message
-- ============================================
SELECT 'Database schema created successfully!' AS Message;
