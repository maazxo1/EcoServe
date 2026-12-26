# Project structure

EcoServe is a standard Laravel 10 app. These are the parts worth opening first.

```
app/
  Http/Controllers/Web/    one controller per page
  Models/                  User, DailyActivity, UserStat, Leaderboard, Achievement, AiSuggestion
  Services/
    CarbonCalculationService.php    turns a day into kilograms of CO2
    AchievementService.php          decides which badges have been earned
    LeaderboardService.php          points, streaks and ranking
database/
  migrations/              tables
  seeders/                 the 41 badges
resources/views/           Blade pages, one folder per section
routes/web.php             every page and form
public/                    entry point, styles and scripts
```

## What happens when you save a day

1. `ActivityController` checks the form and asks `CarbonCalculationService` for the total.
2. The day is saved with its CO2 figure, so later changes to the factors don't rewrite history.
3. `LeaderboardService` updates your points and rank.
4. `AchievementService` looks for newly earned badges.
