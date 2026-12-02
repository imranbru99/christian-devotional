<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DevotionResource\Pages;
use App\Models\Devotion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DevotionResource extends Resource
{
    protected static ?string $model = Devotion::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $navigationLabel = 'Devotions';

    protected static ?string $modelLabel = 'Christian Devotional';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('devotion_title')->label('Title')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sat_on')->label('Sat on'),
                Forms\Components\TextInput::make('reading_ref')->label('Reading')->required()->maxLength(180),
                Forms\Components\Toggle::make('wrote_prayer')->label('Prayer written'),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Select::make('season_tone')->label('Season')->options(['advent' => 'Advent', 'lent' => 'Lent', 'ordinary' => 'Ordinary', 'feast' => 'Feast'])->required(),
                Forms\Components\Textarea::make('prayer_text')->label('Prayer')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('devotion_title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sat_on')->label('Sat on')->date()->sortable(),
                Tables\Columns\TextColumn::make('reading_ref')->label('Reading')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('wrote_prayer')->label('Prayer written')->boolean(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('season_tone')->label('Season')->badge()->searchable(),
                Tables\Columns\TextColumn::make('prayer_text')->label('Prayer')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
