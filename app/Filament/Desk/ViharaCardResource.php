<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ViharaCardResource\Pages;
use App\Models\ViharaCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ViharaCardResource extends Resource
{
    protected static ?string $model = ViharaCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationLabel = 'Temples';

    protected static ?string $modelLabel = 'Temple Finder Buddhist';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('center_name')->label('Center')->required()->maxLength(180),
                Forms\Components\Select::make('tradition')->label('Tradition')->options(['theravada' => 'Theravada', 'zen' => 'Zen', 'pure_land' => 'Pure Land', 'tibetan' => 'Tibetan', 'nichiren' => 'Nichiren'])->required(),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\DatePicker::make('checked_on')->label('Checked'),
                Forms\Components\TextInput::make('schedule')->label('Schedule')->required()->maxLength(180),
                Forms\Components\Toggle::make('visited')->label('Visited'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('center_name')->label('Center')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->badge()->searchable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('checked_on')->label('Checked')->date()->sortable(),
                Tables\Columns\TextColumn::make('schedule')->label('Schedule')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('visited')->label('Visited')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
