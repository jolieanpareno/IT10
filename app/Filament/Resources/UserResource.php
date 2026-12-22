<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            TextInput::make('email')->required()->maxLength(255)->email()->unique(ignoreRecord: true),
            TextInput::make('password')->password()->minLength(12)->maxLength(72)->required(fn (string $operation): bool => $operation === 'create')->dehydrated(fn ($state) => filled($state)),
            Toggle::make('is_admin')->disabled(fn ($record) => $record?->is(auth()->user()) ?? false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable()->searchable(),
            TextColumn::make('email')->sortable()->searchable(),
            IconColumn::make('is_admin')->sortable()->boolean(),
            TextColumn::make('created_at')->sortable()->dateTime(),
            TextColumn::make('updated_at')->sortable()->dateTime(),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user()) || $record->projects()->exists() || $record->tasks()->exists()),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageUsers::route('/')];
    }
}
