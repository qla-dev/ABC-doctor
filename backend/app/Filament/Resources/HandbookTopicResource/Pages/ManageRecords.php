<?php

namespace App\Filament\Resources\HandbookTopicResource\Pages;

use App\Filament\Resources\HandbookTopicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords as ManageResourceRecords;

class ManageRecords extends ManageResourceRecords
{
    protected static string $resource = HandbookTopicResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
