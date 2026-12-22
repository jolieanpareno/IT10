# Project Tracker

Laravel 13 and Filament 5.12 with SQLite. Forms and tables are PHP resources. Filament renders its own package views.

## Local startup

Dependencies and migrations are already installed in this workspace. Create your first account interactively and grant access using the same email.

```sh
php artisan make:filament-user
php artisan admin:grant your-email@example.com
php artisan serve
```

Open http://127.0.0.1:8000/admin. Only admins can sign in. Create a project with a user as owner, then add tasks with assignees and milestones with due dates. Remove or reassign linked records before deleting a project or user.

## Fresh checkout

Run Composer install, copy .env.example to .env, create an empty database/database.sqlite file, then run php artisan key:generate and php artisan migrate before local startup.
