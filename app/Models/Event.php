<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class Event extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleting(function (Event $event) {
            if ($event->tasks()->exists() || $event->milestones()->exists()) {
                throw ValidationException::withMessages([
                    'event' => 'This event cannot be deleted because it has dependent tasks or milestones.',
                ]);
            }
        });
    }

    protected $fillable = [
        'name',
        'organizer_id',
        'status',
        'event_date',
        'budget',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'budget' => 'decimal:2',
        ];
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function milestones()
    {
        return $this->hasMany(Milestone::class);
    }
}
