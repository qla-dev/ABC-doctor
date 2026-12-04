<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TriageScenarioResource\Pages\ManageRecords;
use App\Models\TriageScenario;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TriageScenarioResource extends Resource
{
    protected static ?string $model = TriageScenario::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Handbook';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Scenario')->schema([
                TextInput::make('title')->required()->maxLength(180),
                TextInput::make('slug')->alphaDash()->required()->maxLength(100)->unique(ignoreRecord: true)
                    ->disabled(fn (string $operation) => $operation === 'edit'),
                Select::make('icon')->options([
                    'HeartPulse' => 'Heart pulse', 'Wind' => 'Wind', 'Activity' => 'Activity', 'Brain' => 'Brain',
                    'Thermometer' => 'Thermometer', 'Compass' => 'Compass', 'Moon' => 'Moon',
                    'ShieldAlert' => 'Shield alert', 'Droplets' => 'Droplets', 'Flame' => 'Flame',
                ])->default('Activity')->required(),
                TextInput::make('position')->integer()->minValue(0)->required()->default(0),
                Textarea::make('description')->required()->columnSpanFull(),
                Textarea::make('typical_cases')->required()->columnSpanFull(),
                Toggle::make('published'),
            ])->columns(2),
            Section::make('Red flags')->schema([
                Repeater::make('red_flags')->hiddenLabel()->defaultItems(0)->schema([
                    self::itemId(),
                    Textarea::make('question')->required(),
                    Textarea::make('warning')->required(),
                ]),
            ]),
            Section::make('Assessment questions')->schema([
                Repeater::make('basic_questions')->hiddenLabel()->defaultItems(0)->schema([
                    self::itemId(),
                    Textarea::make('question')->required(),
                    Repeater::make('options')->minItems(2)->defaultItems(2)->schema([
                        TextInput::make('text')->required(),
                        TextInput::make('urgencyWeight')->label('Urgency weight')->integer()->minValue(0)->required()->default(0),
                    ])->columns(2),
                ]),
            ])->collapsed(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('position')->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('position')->sortable(),
            IconColumn::make('published')->boolean(),
        ])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecords::route('/')];
    }

    private static function itemId(): Hidden
    {
        return Hidden::make('id')->default(fn (): string => (string) Str::uuid())->required();
    }
}
