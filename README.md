# Campus Event Management System

A simple Laravel 13 and Filament 5 admin application for managing campus events, organizers, tasks, and milestones.

## Technologies

- Laravel 13
- Filament 5
- SQLite
- Tailwind CSS and Vite

## Installation

```bash
composer install
npm install
php artisan key:generate
```

Configure SQLite in `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

Create the SQLite file if needed:

```bash
type nul > database\database.sqlite
```

## Database Setup

```bash
php artisan migrate
php artisan db:seed --class=SampleDataSeeder
```

## Administrator Account

Create an administrator account:

```bash
php artisan make:filament-user
```

A demo administrator is included in the local database:

- Email: `admin@example.test`
- Password: `CampusAdmin123!`

Grant administrator access to an existing user:

```bash
php artisan admin:grant
```

## Running the Application

```bash
npm run dev
php artisan serve
```

Open `http://localhost:8000/admin`.

## Automated Tests

Tests use an isolated in-memory SQLite database:

```bash
php artisan test --do-not-cache-result
```
