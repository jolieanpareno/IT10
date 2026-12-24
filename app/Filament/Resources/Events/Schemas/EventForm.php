<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(255),
                Select::make('organizer_id')->relationship('organizer', 'name')->searchable()->preload()->required(),
                Select::make('status')->options(['Planned' => 'Planned', 'Active' => 'Active', 'Done' => 'Done'])->required(),
                DatePicker::make('event_date')->required(),
                TextInput::make('budget')->numeric()->required()->prefix('$'),
                Textarea::make('description')->required()->columnSpanFull(),
            ]);
    }
}
