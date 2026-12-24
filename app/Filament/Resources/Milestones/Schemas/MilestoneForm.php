<?php

namespace App\Filament\Resources\Milestones\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MilestoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                Select::make('event_id')->relationship('event', 'name')->searchable()->preload()->required(),
                DatePicker::make('due_date')->required(),
                Toggle::make('completed')->required(),
                Textarea::make('description')->required()->columnSpanFull(),
            ]);
    }
}
