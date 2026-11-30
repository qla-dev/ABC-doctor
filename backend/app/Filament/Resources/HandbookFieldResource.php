<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HandbookFieldResource\Pages\ManageRecords;
use App\Models\HandbookField;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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
            Select::make('icon')->options(function () {
                $catalog = json_decode(file_get_contents(resource_path('handbook-catalog.json')), true, flags: JSON_THROW_ON_ERROR);
                return collect($catalog['fields'])->pluck('icon')->unique()->sort()
                    ->mapWithKeys(fn (string $icon) => [$icon => \Illuminate\Support\Str::headline($icon)])->all();
            })->searchable()->required()->default('Stethoscope'),
            TextInput::make('position')->integer()->minValue(0)->required()->default(0),
            Toggle::make('published')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('position')->columns([
            TextColumn::make('name')->searchable()->sortable(),
            TextColumn::make('icon')->formatStateUsing(fn (string $state) => \Illuminate\Support\Str::headline($state)),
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
