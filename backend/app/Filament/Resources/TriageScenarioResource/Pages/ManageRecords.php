<?php

namespace App\Filament\Resources\TriageScenarioResource\Pages;

use App\Filament\Resources\TriageScenarioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords as ManageResourceRecords;

class ManageRecords extends ManageResourceRecords
{
    protected static string $resource = TriageScenarioResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
