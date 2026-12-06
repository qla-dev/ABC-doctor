<?php

namespace App\Filament\Resources\VoucherResource\Pages;

use App\Filament\Resources\VoucherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords as ManageResourceRecords;

class ManageRecords extends ManageResourceRecords
{
    protected static string $resource = VoucherResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('New voucher')];
    }
}
