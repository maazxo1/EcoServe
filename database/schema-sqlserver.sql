-- ============================================
-- Eco Footprint Tracker - SQL Server Schema
-- ============================================

USE eco_footprint_tracker;
GO

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE users (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    name NVARCHAR(255) NOT NULL,
    email NVARCHAR(255) NOT NULL UNIQUE,
    email_verified_at DATETIME NULL,
    password NVARCHAR(255) NOT NULL,
    total_footprint_score DECIMAL(10, 2) DEFAULT 0.00,
    profile_image NVARCHAR(255) NULL,
    remember_token NVARCHAR(100) NULL,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);
GO

-- ============================================
-- Table: daily_activities
-- ============================================
CREATE TABLE daily_activities (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_id BIGINT NOT NULL,
    activity_date DATE NOT NULL,
    travel_mode NVARCHAR(50) DEFAULT 'walk' CHECK (travel_mode IN ('car', 'bike', 'walk', 'public_transport', 'motorcycle')),
    travel_distance DECIMAL(8, 2) DEFAULT 0.00,
    electricity_usage DECIMAL(8, 2) DEFAULT 0.00,
    diet_type NVARCHAR(50) DEFAULT 'meat_based' CHECK (diet_type IN ('vegan', 'vegetarian', 'pescatarian', 'meat_based')),
    meals_count INT DEFAULT 3,
    waste_generated DECIMAL(8, 2) DEFAULT 0.00,
    water_usage DECIMAL(8, 2) DEFAULT 0.00,
    recycling_done BIT DEFAULT 0,
    carbon_footprint DECIMAL(10, 2) DEFAULT 0.00,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

CREATE INDEX idx_user_date ON daily_activities(user_id, activity_date);
CREATE INDEX idx_activity_date ON daily_activities(activity_date);
GO

-- ============================================
-- Table: leaderboard
-- ============================================
CREATE TABLE leaderboard (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_id BIGINT NOT NULL UNIQUE,
    daily_score DECIMAL(10, 2) DEFAULT 0.00,
    weekly_score DECIMAL(10, 2) DEFAULT 0.00,
    monthly_score DECIMAL(10, 2) DEFAULT 0.00,
    all_time_score DECIMAL(10, 2) DEFAULT 0.00,
    current_rank INT DEFAULT 0,
    previous_rank INT DEFAULT 0,
    updated_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

CREATE INDEX idx_daily_score ON leaderboard(daily_score);
CREATE INDEX idx_weekly_score ON leaderboard(weekly_score);
CREATE INDEX idx_monthly_score ON leaderboard(monthly_score);
GO

-- ============================================
-- Table: ai_suggestions
-- ============================================
CREATE TABLE ai_suggestions (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_id BIGINT NOT NULL,
    category NVARCHAR(50) NOT NULL CHECK (category IN ('travel', 'electricity', 'diet', 'waste', 'water')),
    suggestion_text NVARCHAR(MAX) NOT NULL,
    estimated_reduction DECIMAL(8, 2) DEFAULT 0.00,
    priority NVARCHAR(20) DEFAULT 'medium' CHECK (priority IN ('low', 'medium', 'high')),
    is_completed BIT DEFAULT 0,
    completed_at DATETIME NULL,
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

CREATE INDEX idx_user_category ON ai_suggestions(user_id, category);
CREATE INDEX idx_priority ON ai_suggestions(priority);
GO

-- ============================================
-- Table: achievements
-- ============================================
CREATE TABLE achievements (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_id BIGINT NOT NULL,
    badge_name NVARCHAR(255) NOT NULL,
    badge_description NVARCHAR(MAX) NULL,
    badge_icon NVARCHAR(50) NULL,
    badge_type NVARCHAR(20) DEFAULT 'bronze' CHECK (badge_type IN ('bronze', 'silver', 'gold', 'platinum')),
    earned_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

CREATE INDEX idx_user_achievements ON achievements(user_id);
CREATE INDEX idx_badge_type ON achievements(badge_type);
GO

-- ============================================
-- Table: user_stats
-- ============================================
CREATE TABLE user_stats (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    user_id BIGINT NOT NULL UNIQUE,
    total_days_tracked INT DEFAULT 0,
    best_streak INT DEFAULT 0,
    current_streak INT DEFAULT 0,
    total_co2_saved DECIMAL(10, 2) DEFAULT 0.00,
    trees_equivalent DECIMAL(10, 2) DEFAULT 0.00,
    updated_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
GO

-- ============================================
-- Table: password_reset_tokens
-- ============================================
CREATE TABLE password_reset_tokens (
    email NVARCHAR(255) PRIMARY KEY,
    token NVARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT GETDATE()
);
GO

-- ============================================
-- Table: failed_jobs
-- ============================================
CREATE TABLE failed_jobs (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    uuid NVARCHAR(255) NOT NULL UNIQUE,
    connection NVARCHAR(MAX) NOT NULL,
    queue NVARCHAR(MAX) NOT NULL,
    payload NVARCHAR(MAX) NOT NULL,
    exception NVARCHAR(MAX) NOT NULL,
    failed_at DATETIME DEFAULT GETDATE()
);
GO

-- ============================================
-- Table: personal_access_tokens
-- ============================================
CREATE TABLE personal_access_tokens (
    id BIGINT IDENTITY(1,1) PRIMARY KEY,
    tokenable_type NVARCHAR(255) NOT NULL,
    tokenable_id BIGINT NOT NULL,
    name NVARCHAR(255) NOT NULL,
    token NVARCHAR(64) NOT NULL UNIQUE,
    abilities NVARCHAR(MAX) NULL,
    last_used_at DATETIME NULL,
    expires_at DATETIME NULL,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);
GO

CREATE INDEX idx_tokenable ON personal_access_tokens(tokenable_type, tokenable_id);
GO

-- ============================================
-- Success Message
-- ============================================
PRINT 'Database schema created successfully for SQL Server!';
GO
