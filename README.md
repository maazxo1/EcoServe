<p align="center"><img src=".github/assets/logo.svg" width="96" alt="EcoServe logo"></p>
<h1 align="center">EcoServe</h1>
<p align="center">Log your day in under a minute and see what it cost in carbon.</p>

![A week of logged days](.github/assets/screens/activities.png)

"Reduce your footprint" is hard advice to follow when you have no idea what your footprint is. EcoServe asks five things about your day: how you travelled, how much electricity you used, what you ate, what you threw away and how much water you ran. It answers with one number in kilograms of CO2, and keeps a streak going so you come back tomorrow.

In the sample week above, leaving the car at home and eating less meat took the daily total from about 17 kg to under 6 kg.

## <img src=".github/assets/results.svg" width="22" align="center" alt=""> Where the numbers come from

There is no outside service. The factors are plain constants in [`CarbonCalculationService.php`](app/Services/CarbonCalculationService.php), so you can check them or argue with them.

| What you log | Counted as |
|---|---|
| Car, motorcycle, public transport | 0.21, 0.15 and 0.05 kg per km |
| Walking, cycling | 0 |
| Electricity | 0.5 kg per kWh |
| A day of meals: meat, fish, vegetarian, vegan | 7.2, 5.1, 3.8 and 2.9 kg |
| Waste | 0.45 kg per kg, with up to 30% off for what you recycle |
| Water | 0.0003 kg per litre |

They are averages, good for comparing your Monday with your Friday. They won't match a proper audit of your household.

## <img src=".github/assets/rules.svg" width="22" align="center" alt=""> Points, streaks and badges

There are 41 badges, from Common to Legendary. Your score is ten points per badge plus five per day of your current streak. The leaderboard shows the top 50, and ties go to whoever saved more CO2 against a baseline of 50 kg a day.

The suggestions page reads your recent days and picks tips to match. It works from simple rules, not a language model: lots of short car trips will get you a nudge about cycling.

## <img src=".github/assets/look.svg" width="22" align="center" alt=""> A look around

| Dashboard | Leaderboard |
|---|---|
| ![Dashboard](.github/assets/screens/dashboard.png) | ![Leaderboard](.github/assets/screens/leaderboard.png) |

## <img src=".github/assets/start.svg" width="22" align="center" alt=""> Run it locally

You need PHP 8.1 or newer, Composer and MySQL.

```bash
git clone https://github.com/maazxo1/EcoServe.git
cd EcoServe
cp .env.example .env            # then set DB_DATABASE, DB_USERNAME and DB_PASSWORD
composer install
php artisan key:generate

mysql -u root -p -e "CREATE DATABASE eco_footprint_tracker CHARACTER SET utf8mb4"
php artisan migrate
php artisan db:seed --class=AchievementSeeder
php artisan storage:link

php artisan serve               # http://localhost:8000
```

If something goes wrong, [SETUP_GUIDE.md](SETUP_GUIDE.md) walks through it slowly and [FIX_GUIDE.md](FIX_GUIDE.md) covers the usual errors.

## <img src=".github/assets/map.svg" width="22" align="center" alt=""> Finding your way around

It is a Laravel 10 app with Blade pages, Bootstrap and Chart.js. Controllers are in `app/Http/Controllers/Web`, and the interesting logic is in three services: carbon maths, achievements and the leaderboard. [PROJECT_STRUCTURE.md](PROJECT_STRUCTURE.md) has the longer tour.

Copyright 2025 [maazxo1](https://github.com/maazxo1). All rights reserved.
