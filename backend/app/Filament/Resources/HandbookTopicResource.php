<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HandbookTopicResource\Pages\ManageRecords;
use App\Models\HandbookTopic;
use Filament\Actions\EditAction;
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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HandbookTopicResource extends Resource
{
    protected static ?string $model = HandbookTopic::class;

    protected static ?string $slug = 'topics';

    protected static ?string $modelLabel = 'Topic';

    protected static string|\UnitEnum|null $navigationGroup = 'Handbook';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Topic')->schema([
                TextInput::make('title')->required()->maxLength(180),
                TextInput::make('slug')->alphaDash()->required()->maxLength(100)->unique(ignoreRecord: true)
                    ->disabled(fn (string $operation) => $operation === 'edit'),
                Select::make('handbook_field_id')->label('Field')->relationship('field', 'name')->searchable()->preload()->required(),
                Textarea::make('subtitle'),
                TextInput::make('read_time_minutes')->integer()->minValue(1)->maxValue(65535)->required()->default(5),
                TextInput::make('high_yield_rating')->integer()->minValue(1)->maxValue(5)->required()->default(3),
                TextInput::make('position')->integer()->minValue(0)->required()->default(0),
                Toggle::make('published'),
            ])->columns(2),
            Section::make('Overview')->schema([
                Textarea::make('content.overview')->rows(4)->required(),
                Textarea::make('content.definitions')->rows(3),
                Textarea::make('content.mechanisms')->rows(4),
            ]),
            Section::make('Clinical presentation')->schema([
                self::list('content.clinicalPresentation.symptoms', 'Symptoms'),
                self::list('content.clinicalPresentation.physicalSigns', 'Physical signs'),
                Textarea::make('content.clinicalPresentation.triadsOrPeculiarities')->label('Triads or peculiarities')->rows(3),
            ])->collapsed(),
            Section::make('Diagnosis')->schema([
                Textarea::make('content.diagnosis.criteria')->rows(3),
                self::list('content.diagnosis.firstLineLabs', 'First-line tests'),
                Textarea::make('content.diagnosis.imagingGoldStandard')->label('Imaging and gold standard')->rows(3),
            ])->collapsed(),
            Section::make('Treatment')->schema([
                self::list('content.treatment.acuteManagement', 'Acute management'),
                self::list('content.treatment.longTermManagement', 'Long-term management'),
                self::list('content.treatment.contraindications', 'Contraindications'),
            ])->collapsed(),
            Section::make('Study notes')->schema([
                self::list('content.clinicalPearls', 'Clinical pearls'),
                self::list('content.keyPoints', 'Key points'),
                Select::make('content.relatedTopicIds')->label('Related topics')->multiple()->searchable()
                    ->options(fn () => HandbookTopic::orderBy('title')->pluck('title', 'slug')->all()),
            ])->collapsed(),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table->defaultSort('position')->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('field.name')->label('Field')->sortable(),
            TextColumn::make('position')->sortable(),
            IconColumn::make('published')->boolean(),
        ])->filters([
            SelectFilter::make('field')->relationship('field', 'name')->searchable()->preload(),
        ])->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecords::route('/')];
    }

    private static function list(string $name, string $label): Repeater
    {
        return Repeater::make($name)->label($label)->simple(Textarea::make('item')->rows(2)->required())->defaultItems(0);
    }
}
