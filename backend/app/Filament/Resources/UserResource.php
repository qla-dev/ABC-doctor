<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages\ManageRecords;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'General';

    protected static ?string $model = User::class;

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->is_admin;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([TextInput::make('name')->required(), TextInput::make('email')->email()->required()->unique(ignoreRecord: true), TextInput::make('password')->password()->minLength(12)->required(fn (string $operation) => $operation === 'create')->dehydrated(fn ($state) => filled($state)), Toggle::make('is_admin')->label('Administrator')])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('messages_balance')->label('Poruke')->sortable(),
            TextColumn::make('voice_minutes_balance')->label('Minute')->sortable(),
            TextColumn::make('updated_at')->dateTime()->sortable(),
        ])->recordActions([
            Action::make('addCredits')->label('Dopuni kredit')->icon('heroicon-o-plus-circle')
                ->visible(fn () => static::canAccess())
                ->modalHeading(fn (User $record) => 'Dopuni kredit za '.$record->email)
                ->modalSubmitActionLabel('Dodaj kredit')
                ->schema([
                    Select::make('kind')->label('Vrsta kredita')
                        ->options(['messages' => 'Poruke', 'minutes' => 'Glasovne minute'])->required(),
                    TextInput::make('amount')->label('Količina')->integer()->minValue(1)->maxValue(2147483647)->required(),
                ])
                ->action(function (User $record, array $data): void {
                    abort_unless(static::canAccess(), 403);
                    $column = match ($data['kind']) {
                        'messages' => 'messages_balance',
                        'minutes' => 'voice_minutes_balance',
                    };
                    $amount = (int) $data['amount'];
                    $added = User::whereKey($record->id)->where($column, '<=', 4294967295 - $amount)
                        ->increment($column, $amount);
                    if (! $added) {
                        Notification::make()->danger()->title('Dopuna nije izvršena. Provjeri stanje računa.')->send();

                        return;
                    }
                    Log::info('Admin credit top-up', [
                        'admin_id' => auth()->id(), 'user_id' => $record->id, 'kind' => $data['kind'], 'amount' => $amount,
                    ]);
                    Notification::make()->success()->title('Kredit je dodan.')->send();
                }),
            EditAction::make(),
            Action::make('revokeSessions')->label('Revoke mobile sessions')->requiresConfirmation()
                ->action(fn ($record) => $record->tokens()->delete()),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecords::route('/')];
    }
}
