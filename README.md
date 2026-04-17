<div align="center">

# 🌿 Eco Footprint Tracker

**Track your daily habits. Measure your carbon impact. Compete to save the planet.**

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-All%20Rights%20Reserved-red?style=for-the-badge)]()

[Features](#-features) • [Tech Stack](#-tech-stack) • [Getting Started](#-getting-started) • [Screenshots](#-screenshots) • [Architecture](#-architecture) • [Contributing](#-contributing)

</div>

---

## Overview

Eco Footprint Tracker is a full-stack web application that empowers individuals to take meaningful action on climate change — one day at a time. Log your daily activities across five environmental categories, visualize your carbon footprint through interactive charts, earn achievement badges, and compete on a live leaderboard with other eco-conscious users.

No external API required. All carbon calculations run on scientifically-grounded emission factors built directly into the app.

---

## Features

### Activity Tracking
Log and manage daily activities across five environmental categories:

| Category | What You Track |
|---|---|
| **Transport** | Mode (walk, bike, public, motorcycle, car) + distance in km |
| **Electricity** | Daily kWh consumption |
| **Diet** | Meal type (vegan, vegetarian, pescatarian, meat-based) + meal count |
| **Waste** | Waste generated (kg) and amount recycled (kg) |
| **Water** | Daily water consumption in liters |

### Carbon Footprint Engine
- Real-time CO2 calculation on every activity save
- Emission factors sourced from established environmental research
- Visualize your footprint: kg CO2 → trees equivalent
- Dashboard charts: 7-day history line chart + category breakdown doughnut

### Gamification System
- **40 achievements** across 10 categories (Streaks, Logging, Planet Saver, Leaderboard, Transport, Diet, Recycling, Energy, Water, Special)
- Four rarity tiers: Common → Rare → Epic → Legendary
- Points system: achievements + streak bonuses feed into leaderboard rank
- **Streak tracking**: current streak & personal best
- Achievement progress bars with percentage to unlock

### Smart Suggestions
Activity-aware eco-suggestions generated from your recent patterns:
- High car usage on short trips → recommends cycling
- High electricity consumption → energy efficiency tips
- Heavy meat diet → plant-based alternatives
- Low recycling → waste reduction guidance
- Defaults to 10 onboarding suggestions for new users

### Leaderboard
- Top 50 global rankings by total points
- Secondary sort by CO2 saved
- Your personal rank always visible
- One-click leaderboard refresh

### User Profiles
- Avatar upload and management
- Password change
- Personal stats: total footprint, average daily, days tracked, best streak, total points

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | Laravel 10.x, PHP 8.1+ |
| **Database** | MySQL 8.0+ (7 tables, Eloquent ORM) |
| **Frontend** | Blade templates, Bootstrap 5.3, Chart.js 4.4 |
| **Icons** | Bootstrap Icons 1.11, FontAwesome 6.5 |
| **Build** | Vite, Node.js, NPM |
| **Auth** | Laravel Session Auth + Sanctum |
| **HTTP Client** | Axios 1.1 |

---

## Getting Started

### Prerequisites

- PHP >= 8.1
- Composer >= 2.x
- MySQL >= 8.0
- Node.js >= 18.x & NPM
- Git

### Installation

**1. Clone the repository**
```bash
git clone https://github.com/maazxo1/eco-serve.git
cd eco-serve
```

**2. Install PHP dependencies**
```bash
composer install
```

**3. Install JavaScript dependencies**
```bash
npm install
```

**4. Set up environment**
```bash
cp .env.example .env
php artisan key:generate
```

**5. Configure your database**

Edit `.env` with your MySQL credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eco_footprint_tracker
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

**6. Create the database**
```sql
CREATE DATABASE eco_footprint_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**7. Run migrations and seed achievements**
```bash
php artisan migrate
php artisan db:seed --class=AchievementSeeder
```

**8. Create storage symlink**
```bash
php artisan storage:link
```

**9. Build frontend assets**
```bash
npm run build
# or for development with hot reload:
npm run dev
```

**10. Start the development server**
```bash
php artisan serve
```

Visit **http://localhost:8000** — register an account and start tracking.

---

## Screenshots

> Screenshots coming soon. Register and explore the app locally.

**Dashboard** — 7-day carbon history chart, today's footprint summary, recent achievements, pending suggestions, and your leaderboard rank.

**Activities** — Full CRUD for daily activity entries with paginated history and total footprint counter.

**Achievements** — Grid of 40 badges with unlock progress bars, rarity indicators, and points breakdown.

**Leaderboard** — Top 50 users ranked by total points with CO2 saved, streak days, and achievement counts.

---

## Architecture

### Project Structure

```
eco-serve/
├── app/
│   ├── Http/Controllers/Web/
│   │   ├── ActivityController.php     # Full CRUD, CO2 calc, stat updates
│   │   ├── AchievementController.php  # Badge display + unlock trigger
│   │   ├── AuthController.php         # Register, login, logout
│   │   ├── DashboardController.php    # Chart data, summary stats
│   │   ├── HomeController.php         # Public landing page
│   │   ├── LeaderboardController.php  # Rankings + refresh
│   │   ├── ProfileController.php      # Avatar, name, password
│   │   └── SuggestionController.php   # Generate, list, complete
│   ├── Models/
│   │   ├── User.php
│   │   ├── DailyActivity.php          # Scopes, icon/color accessors
│   │   ├── Achievement.php            # Badge gradient, time-since accessors
│   │   ├── AiSuggestion.php           # Priority color, category icon
│   │   ├── Leaderboard.php            # Rank ordering scopes
│   │   └── UserStat.php
│   └── Services/
│       ├── CarbonCalculationService.php   # CO2 emission logic
│       ├── AchievementService.php         # Unlock checks, progress, points
│       └── LeaderboardService.php         # Rank recalculation
├── config/
│   ├── carbon_factors.php             # Emission factors (kg CO2)
│   └── achievements.php               # Badge definitions
├── database/
│   ├── migrations/                    # 7 migration files
│   └── seeders/
│       └── AchievementSeeder.php      # 40 pre-built achievements
├── resources/views/
│   ├── layouts/app.blade.php          # Master layout
│   ├── home.blade.php
│   ├── auth/                          # login, register
│   ├── activities/                    # index, create, edit
│   ├── dashboard/
│   ├── leaderboard/
│   ├── suggestions/
│   ├── achievements/
│   └── profile/
├── routes/
│   └── web.php                        # 28 routes (auth-protected)
└── public/
    ├── css/style.css
    └── js/app.js
```

### Database Schema

```
users ──────────┬──< daily_activities
                ├──1 user_stats
                ├──1 leaderboard
                ├──< ai_suggestions
                └──<> achievements (pivot: achievement_user)
```

### Carbon Emission Factors

| Category | Value |
|---|---|
| Car | 0.21 kg CO2 / km |
| Motorcycle | 0.15 kg CO2 / km |
| Public Transport | 0.05 kg CO2 / km |
| Bike / Walk | 0 kg CO2 / km |
| Electricity | 0.50 kg CO2 / kWh |
| Meat-based meal | 7.20 kg CO2 / day |
| Pescatarian meal | 5.10 kg CO2 / day |
| Vegetarian meal | 3.80 kg CO2 / day |
| Vegan meal | 2.90 kg CO2 / day |
| Waste | 0.45 kg CO2 / kg waste |
| Water | 0.0003 kg CO2 / liter |

---

## Available Routes

| Method | URI | Description |
|---|---|---|
| GET | `/` | Landing page |
| GET | `/register` | Register form |
| POST | `/register` | Create account |
| GET | `/login` | Login form |
| POST | `/login` | Authenticate |
| POST | `/logout` | Sign out |
| GET | `/dashboard` | Main dashboard |
| GET | `/activities` | Activity list |
| GET | `/activities/create` | New activity form |
| POST | `/activities` | Save activity |
| GET | `/activities/{id}/edit` | Edit form |
| PUT | `/activities/{id}` | Update activity |
| DELETE | `/activities/{id}` | Delete activity |
| GET | `/leaderboard` | Global rankings |
| POST | `/leaderboard/refresh` | Recalculate ranks |
| GET | `/suggestions` | View suggestions |
| POST | `/suggestions/generate` | Generate new suggestions |
| POST | `/suggestions/{id}/complete` | Mark suggestion done |
| GET | `/achievements` | Achievement grid |
| GET | `/profile` | User profile |
| PUT | `/profile` | Update profile |
| PUT | `/profile/password` | Change password |
| POST | `/profile/avatar` | Upload avatar |
| DELETE | `/profile/avatar` | Remove avatar |

---

## Development

### Useful Commands

```bash
# Clear all caches
php artisan config:clear && php artisan cache:clear && php artisan view:clear

# Re-cache for production
php artisan optimize

# Re-run migrations from scratch (WARNING: destroys all data)
php artisan migrate:fresh --seed

# Re-seed achievements only
php artisan db:seed --class=AchievementSeeder

# Run tests
php artisan test
```

### Environment Notes

- Set `APP_DEBUG=false` and `APP_ENV=production` before deploying
- Run `php artisan optimize` on every production deploy
- Ensure `storage/` and `bootstrap/cache/` are writable by the web server

---

## Security

- All passwords hashed with **bcrypt**
- **CSRF protection** on every state-changing form
- All protected routes gated by `auth` middleware
- Input validation on all form submissions
- SQL injection protection via **Eloquent ORM**
- Avatar uploads validated for MIME type and file size

---

## Contributing

Contributions are welcome with permission. Please open an issue first to discuss what you'd like to change.

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m "Add your feature"`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a Pull Request

Please ensure your code follows PSR-12 coding standards and includes relevant tests.

---

## License

Copyright © 2025 [maazxo1](https://github.com/maazxo1). All rights reserved.

Unauthorized copying, distribution, or modification of this project, via any medium, is strictly prohibited without explicit written permission from the author.

---

<div align="center">
Made with care for the planet 🌍
</div>
