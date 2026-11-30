<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HandbookFieldResource\Pages\ManageRecords;
use App\Models\HandbookField;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HandbookFieldResource extends Resource
{
    protected static ?string $model = HandbookField::class;

    protected static ?string $slug = 'fields';

    protected static ?string $modelLabel = 'Field';

    protected static string|\UnitEnum|null $navigationGroup = 'Handbook';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(150),
            TextInput::make('slug')->alphaDash()->required()->maxLength(100)->unique(ignoreRecord: true)
                ->disabled(fn (string $operation) => $operation === 'edit'),
            TextInput::make('position')->integer()->minValue(0)->required()->default(0),
            Toggle::make('published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('position')->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('topics_count')->label('Topics')->counts('topics'),
            TextColumn::make('position')->sortable(),
            IconColumn::make('published')->boolean(),
        ])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecords::route('/')];
    }
}
