<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

Artisan::command('admin:grant {email?}', function () {
    $email = trim($this->argument('email') ?? $this->ask('Email used when creating the account') ?? '');
    $user = User::where('email', $email)->first();
    if (! $user) {
        $this->error('No matching account. Check the email or create an account with php artisan make:filament-user.');

        return 1;
    }
    $user->is_admin = true;
    $user->save();
    $this->info('Admin access granted.');
})->purpose('Grant panel access to an existing user');
