<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                Select::make('event_id')->relationship('event', 'name')->searchable()->preload()->required(),
                Select::make('user_id')->relationship('user', 'name')->searchable()->preload()->required(),
                Select::make('status')->options(['Planned' => 'Planned', 'Active' => 'Active', 'Done' => 'Done'])->required(),
                DatePicker::make('due_date')->required(),
                Toggle::make('completed')->required(),
                Textarea::make('description')->required()->columnSpanFull(),
            ]);
    }
}
