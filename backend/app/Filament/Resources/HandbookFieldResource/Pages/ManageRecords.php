<?php

namespace App\Filament\Resources\HandbookFieldResource\Pages;

use App\Filament\Resources\HandbookFieldResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords as ManageResourceRecords;

class ManageRecords extends ManageResourceRecords
{
    protected static string $resource = HandbookFieldResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
