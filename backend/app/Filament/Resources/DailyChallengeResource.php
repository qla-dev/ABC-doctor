<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DailyChallengeResource\Pages\ManageRecords;
use App\Models\DailyChallenge;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DailyChallengeResource extends Resource
{
    protected static ?string $model = DailyChallenge::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Handbook';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('day')->required()->unique(ignoreRecord: true)->disabledOn('edit'),
            Select::make('handbook_topic_id')->label('Lecture')->relationship('topic', 'title', fn ($query) => $query
                ->where('published', true)->whereHas('field', fn ($field) => $field->where('published', true)))
                ->searchable()->preload()->required(),
            Toggle::make('published'),
            Repeater::make('questions')->schema([
                Textarea::make('prompt')->required()->maxLength(600)->columnSpanFull(),
                TextInput::make('options.0')->label('Answer A')->required()->maxLength(300),
                TextInput::make('options.1')->label('Answer B')->required()->maxLength(300),
                TextInput::make('options.2')->label('Answer C')->required()->maxLength(300),
                TextInput::make('options.3')->label('Answer D')->required()->maxLength(300),
                Select::make('correct')->label('Correct answer')->options(['A', 'B', 'C', 'D'])->required(),
                Textarea::make('explanation')->maxLength(1500)->columnSpanFull(),
            ])->columns(2)->minItems(1)->maxItems(20)->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('day', 'desc')->columns([
            TextColumn::make('day')->date()->sortable(),
            TextColumn::make('topic.title')->label('Lecture')->searchable(),
            IconColumn::make('published')->boolean(),
        ])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecords::route('/')];
    }
}
