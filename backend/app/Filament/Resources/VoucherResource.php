<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VoucherResource\Pages\ManageRecords;
use App\Models\Voucher;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VoucherResource extends Resource
{
    protected static ?string $model = Voucher::class;

    protected static string|\UnitEnum|null $navigationGroup = 'General';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-gift';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('kind')->label('Reward')->options(Voucher::KINDS)->required()->live(),
            Select::make('plan')->options(['basic' => 'Basic', 'pro' => 'Pro'])
                ->visible(fn (Get $get) => $get('kind') === 'plan')->required(),
            TextInput::make('amount')->integer()->minValue(1)->maxValue(2147483647)
                ->visible(fn (Get $get) => in_array($get('kind'), ['minutes', 'messages'], true))->required(),
            DateTimePicker::make('expires_at')->label('Redeem before')->minDate(now()),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('id', 'desc')->columns([
            TextColumn::make('id')->label('Voucher'),
            TextColumn::make('reward')->state(fn (Voucher $record) => $record->rewardLabel()),
            TextColumn::make('status')->state(fn (Voucher $record) => $record->status())->badge()
                ->color(fn (string $state) => match ($state) {
                    'Available' => 'success',
                    'Redeemed' => 'info',
                    default => 'gray',
                }),
            TextColumn::make('expires_at')->label('Redeem before')->dateTime()->placeholder('No expiration'),
            TextColumn::make('redeemed_at')->dateTime(),
        ])->recordActions([
            Action::make('pdf')->label('Open PDF')->icon('heroicon-o-document-arrow-down')
                ->url(fn (Voucher $record) => route('vouchers.pdf', $record))->openUrlInNewTab(),
            Action::make('revoke')->color('danger')->requiresConfirmation()
                ->visible(fn (Voucher $record) => $record->status() === 'Available')
                ->action(fn (Voucher $record) => Voucher::whereKey($record->id)
                    ->whereNull('redeemed_at')->whereNull('revoked_at')->update(['revoked_at' => now()])),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecords::route('/')];
    }
}
