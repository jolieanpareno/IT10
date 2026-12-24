<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Validation\ValidationException;

#[Fillable(['name', 'email', 'password', 'is_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::updating(function (User $user) {
            if (
                auth()->check()
                && auth()->id() === $user->id
                && $user->isDirty('is_admin')
                && ! $user->is_admin
            ) {
                throw ValidationException::withMessages([
                    'is_admin' => 'You cannot remove your own administrator access.',
                ]);
            }
        });

        static::deleting(function (User $user) {
            if (auth()->check() && auth()->id() === $user->id) {
                throw ValidationException::withMessages([
                    'user' => 'You cannot delete your own administrator account.',
                ]);
            }

            if ($user->events()->exists() || $user->tasks()->exists()) {
                throw ValidationException::withMessages([
                    'user' => 'This user cannot be deleted because events or tasks are assigned to them.',
                ]);
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_admin;
    }
}
