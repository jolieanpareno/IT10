<?php

namespace App\Filament\Resources;

use App\Models\Project;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            Select::make('user_id')->relationship('user', 'name')->searchable()->preload()->required(),
            Select::make('status')->options(['planned' => 'Planned', 'active' => 'Active', 'done' => 'Done'])->required(),
            DatePicker::make('due_date')->required(),
            TextInput::make('budget')->numeric()->minValue(0)->maxValue(999999999)->required(),
            Textarea::make('description')->required()->maxLength(2000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable()->searchable(),
            TextColumn::make('user.name')->sortable()->searchable(),
            TextColumn::make('status')->sortable()->badge(),
            TextColumn::make('due_date')->sortable()->date(),
            TextColumn::make('budget')->sortable()->numeric(decimalPlaces: 2),
            TextColumn::make('description')->sortable()->limit(35),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make()->hidden(fn (Project $record) => $record->tasks()->exists() || $record->milestones()->exists()),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageProjects::route('/')];
    }
}
