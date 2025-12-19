# Eco Footprint Tracker

A web application to track daily habits (travel, electricity, diet) and calculate environmental impact with gamified leaderboard and AI suggestions.

## 🚀 Tech Stack

- **Frontend:** HTML5, CSS3, JavaScript, Chart.js
- **Backend:** Laravel 10.x (PHP 8.1+)
- **Database:** MySQL 8.0+
- **Authentication:** Laravel Sanctum

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- PHP >= 8.1
- Composer
- MySQL >= 8.0
- Node.js & NPM (for Chart.js)
- Git

## 🛠️ Installation Steps

### 1. Install Laravel Dependencies

```bash
# Navigate to project directory
cd eco-footprint-tracker

# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 2. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 3. Configure Database

Edit `.env` file with your MySQL credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eco_footprint_tracker
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
```

### 4. Create Database

**Option A: Using Command Line**
```bash
mysql -u root -p
CREATE DATABASE eco_footprint_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

**Option B: Using phpMyAdmin**
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click "New" in the left sidebar
3. Database name: `eco_footprint_tracker`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### 5. Run Migrations

```bash
# Run all migrations to create tables
php artisan migrate

# (Optional) Seed database with sample data
php artisan db:seed
```

### 6. Create Storage Link

```bash
php artisan storage:link
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit: http://localhost:8000

## 📁 Project Structure

```
eco-footprint-tracker/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ActivityController.php
│   │   │   ├── LeaderboardController.php
│   │   │   ├── SuggestionController.php
│   │   │   └── AchievementController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── DailyActivity.php
│   │   ├── Leaderboard.php
│   │   ├── AiSuggestion.php
│   │   ├── Achievement.php
│   │   └── UserStat.php
│   └── Services/
│       ├── CarbonCalculationService.php
│       ├── AISuggestionService.php
│       └── LeaderboardService.php
├── config/
│   ├── carbon_factors.php
│   └── achievements.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   ├── js/
│   └── images/
├── resources/
│   └── views/
│       ├── auth/
│       ├── activities/
│       ├── leaderboard/
│       ├── suggestions/
│       └── layouts/
├── routes/
│   ├── web.php
│   └── api.php
├── .env.example
├── composer.json
└── README.md
```

## 🗄️ Database Tables

The application uses the following tables:

1. **users** - User authentication and profile
2. **daily_activities** - Daily habit tracking
3. **leaderboard** - User rankings and scores
4. **ai_suggestions** - Personalized eco-suggestions
5. **achievements** - Badges and rewards
6. **user_stats** - User statistics and streaks

## 🎯 Features

### Core Features
- ✅ User Authentication (Register/Login)
- ✅ Daily Activity Tracking (Travel, Electricity, Diet, Waste)
- ✅ Carbon Footprint Calculation
- ✅ Interactive Dashboard with Charts
- ✅ Gamified Leaderboard (Daily/Weekly/Monthly)
- ✅ AI-Powered Suggestions
- ✅ Achievement System with Badges
- ✅ Streak Tracking
- ✅ Personal Statistics

## 🔧 Configuration

### Carbon Emission Factors

Edit `config/carbon_factors.php` to customize emission calculations:

```php
'travel' => [
    'car' => 0.21,          // kg CO2 per km
    'motorcycle' => 0.15,
    'public_transport' => 0.05,
    'bike' => 0,
    'walk' => 0
],
```

### Achievement Badges

Edit `config/achievements.php` to add/modify badges and criteria.

## 🚀 Development

### Run in Development Mode

```bash
# Start Laravel server
php artisan serve

# Watch for CSS/JS changes (if using Laravel Mix)
npm run dev
```

### Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## 📊 API Endpoints

### Authentication
- POST `/api/register` - User registration
- POST `/api/login` - User login
- POST `/api/logout` - User logout

### Activities
- GET `/api/activities` - Get all activities
- POST `/api/activities` - Create new activity
- GET `/api/activities/{id}` - Get specific activity
- PUT `/api/activities/{id}` - Update activity
- DELETE `/api/activities/{id}` - Delete activity

### Leaderboard
- GET `/api/leaderboard/daily` - Daily rankings
- GET `/api/leaderboard/weekly` - Weekly rankings
- GET `/api/leaderboard/monthly` - Monthly rankings

### Suggestions
- GET `/api/suggestions` - Get user suggestions
- POST `/api/suggestions/{id}/complete` - Mark suggestion complete

### Achievements
- GET `/api/achievements` - Get user achievements
- GET `/api/achievements/available` - Get available badges

## 🧪 Testing

```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=ActivityTest
```

## 🔐 Security

- Passwords hashed with bcrypt
- CSRF protection enabled
- API authentication via Laravel Sanctum
- Input validation on all forms
- SQL injection protection via Eloquent ORM

## 📝 License

This project is open-source and available under the MIT License.

## 👥 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Support

For issues and questions, please open an issue on GitHub.

---

**Made with 💚 for the Planet**
