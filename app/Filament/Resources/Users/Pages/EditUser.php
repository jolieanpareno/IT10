<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function () {
                    if (auth()->id() === $this->record->id) {
                        throw ValidationException::withMessages([
                            'user' => 'You cannot delete your own administrator account.',
                        ]);
                    }
                }),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->id() === $this->record->id && ! ($data['is_admin'] ?? false)) {
            throw ValidationException::withMessages([
                'is_admin' => 'You cannot remove your own administrator access.',
            ]);
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
