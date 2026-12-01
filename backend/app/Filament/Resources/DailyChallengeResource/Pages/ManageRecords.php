<?php

namespace App\Filament\Resources\DailyChallengeResource\Pages;

use App\Filament\Resources\DailyChallengeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords as ManageResourceRecords;

class ManageRecords extends ManageResourceRecords
{
    protected static string $resource = DailyChallengeResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
