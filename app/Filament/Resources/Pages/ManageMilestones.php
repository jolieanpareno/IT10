<?php

namespace App\Filament\Resources\Pages;

use App\Filament\Resources\MilestoneResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMilestones extends ManageRecords
{
    protected static string $resource = MilestoneResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
