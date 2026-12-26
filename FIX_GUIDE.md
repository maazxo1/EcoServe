# When something goes wrong

**"The bootstrap/cache directory must be present and writable"**
Create the folder and run the command again: `mkdir -p bootstrap/cache`. On Linux or macOS, also run `chmod -R 775 storage bootstrap/cache`.

**"Method Application::configure does not exist"**
`bootstrap/app.php` is using Laravel 11 syntax. This project is on Laravel 10, so restore the version in this repository.

**"No application encryption key has been specified"**
Run `php artisan key:generate`. If you haven't made a `.env` yet, copy `.env.example` first.

**"SQLSTATE: Access denied" or "Unknown database"**
Check the `DB_` lines in `.env`, make sure MySQL is running and the database exists, then run `php artisan config:clear`.

**"FUNCTION FIELD does not exist"**
The app is connected to something other than MySQL. Suggestions are sorted with a MySQL function, so SQLite and PostgreSQL won't work as they are.

**The achievements page is empty**
Run `php artisan db:seed --class=AchievementSeeder`.

**Profile pictures don't show**
Run `php artisan storage:link`.

**Changes to `.env` seem to be ignored**
Run `php artisan config:clear && php artisan cache:clear`.
