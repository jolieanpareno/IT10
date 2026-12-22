<?php

namespace App\Filament\Resources;

use App\Models\Task;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            Select::make('project_id')->relationship('project', 'name')->searchable()->preload()->required(),
            Select::make('user_id')->relationship('user', 'name')->searchable()->preload()->required(),
            Select::make('status')->options(['planned' => 'Planned', 'active' => 'Active', 'done' => 'Done'])->required(),
            DatePicker::make('due_date')->required(),
            Toggle::make('completed'),
            Textarea::make('description')->required()->maxLength(2000)->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->sortable()->searchable(),
            TextColumn::make('project.name')->sortable()->searchable(),
            TextColumn::make('user.name')->sortable()->searchable(),
            TextColumn::make('status')->sortable()->badge(),
            TextColumn::make('due_date')->sortable()->date(),
            IconColumn::make('completed')->sortable()->boolean(),
            TextColumn::make('description')->sortable()->limit(35),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageTasks::route('/')];
    }
}
