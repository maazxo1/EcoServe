# Setting up EcoServe

The slow version of the steps in the [README](README.md).

## 1. What to install

- PHP 8.1 or newer with the `pdo_mysql`, `mbstring` and `openssl` extensions
- Composer 2
- MySQL 8

XAMPP on Windows brings PHP and MySQL together. Pages load Bootstrap, Chart.js and the icons from a CDN, so there is no frontend build.

## 2. Create the database

From a terminal:

```bash
mysql -u root -p -e "CREATE DATABASE eco_footprint_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

Or in phpMyAdmin: choose **New**, name it `eco_footprint_tracker`, pick `utf8mb4_unicode_ci` and press **Create**.

## 3. Point the app at it

```bash
cp .env.example .env
```

Open `.env` and set these three:

```env
DB_DATABASE=eco_footprint_tracker
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

## 4. Install and prepare

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AchievementSeeder
php artisan storage:link
```

The seeder adds the 41 badges. Without it the achievements page is empty.

## 5. Start it

```bash
php artisan serve
```

Open http://localhost:8000, register, and log your first day.

If a step fails, see [FIX_GUIDE.md](FIX_GUIDE.md).
