# 🚀 Quick Setup Guide

Follow these steps to set up the Eco Footprint Tracker project.

---

## 📋 Step 1: Prerequisites

Make sure you have installed:
- ✅ PHP 8.1 or higher
- ✅ Composer
- ✅ MySQL 8.0 or higher
- ✅ Node.js & NPM

---

## 🗄️ Step 2: Create Database

### Option A: Using Command Line

```bash
# Open MySQL
mysql -u root -p

# Create database
CREATE DATABASE eco_footprint_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Exit MySQL
EXIT;
```

### Option B: Using phpMyAdmin

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" in left sidebar
3. Database name: `eco_footprint_tracker`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Option C: Using MySQL Workbench

1. Open MySQL Workbench
2. Connect to your local MySQL instance
3. Click "Create a new schema" icon
4. Schema name: `eco_footprint_tracker`
5. Charset: `utf8mb4`
6. Click "Apply"

---

## ⚙️ Step 3: Configure Environment

```bash
# Navigate to project folder
cd eco-footprint-tracker

# Copy environment file
cp .env.example .env
```

Edit `.env` file and update database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eco_footprint_tracker
DB_USERNAME=root
DB_PASSWORD=your_mysql_password
```

---

## 📦 Step 4: Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install

# Generate application key
php artisan key:generate
```

---

## 🗃️ Step 5: Run Migrations

```bash
# Create all database tables
php artisan migrate

# (Optional) Seed database with sample data
php artisan db:seed
```

---

## 🔗 Step 6: Create Storage Link

```bash
php artisan storage:link
```

---

## 🚀 Step 7: Start Development Server

```bash
# Start Laravel server
php artisan serve
```

Open your browser and visit: **http://localhost:8000**

---

## ✅ Verification Steps

### Check if database is created:
```bash
mysql -u root -p -e "SHOW DATABASES LIKE 'eco_footprint_tracker';"
```

### Check if tables are created:
```bash
mysql -u root -p eco_footprint_tracker -e "SHOW TABLES;"
```

You should see these tables:
- users
- daily_activities
- leaderboard
- ai_suggestions
- achievements
- user_stats
- password_reset_tokens
- failed_jobs
- personal_access_tokens

---

## 🐛 Troubleshooting

### Error: "Access denied for user"
- Check MySQL username and password in `.env`
- Make sure MySQL service is running

### Error: "Database not found"
- Make sure you created the database
- Check database name in `.env`

### Error: "Class not found"
- Run: `composer dump-autoload`
- Clear cache: `php artisan config:clear`

### Error: "No application encryption key"
- Run: `php artisan key:generate`

---

## 📱 Access Points

- **Frontend**: http://localhost:8000
- **API**: http://localhost:8000/api
- **phpMyAdmin**: http://localhost/phpmyadmin

---

## 🎯 Next Steps

1. Register a new account
2. Log your first activity
3. View your dashboard
4. Check leaderboard
5. Get AI suggestions

---

## 📧 Need Help?

If you encounter any issues, check:
1. Laravel log files: `storage/logs/laravel.log`
2. PHP version: `php -v`
3. MySQL status: `mysql --version`

---

**Happy Coding! 🌱💚**
