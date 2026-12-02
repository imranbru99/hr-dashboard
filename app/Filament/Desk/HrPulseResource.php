<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HrPulseResource\Pages;
use App\Models\HrPulse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HrPulseResource extends Resource
{
    protected static ?string $model = HrPulse::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationLabel = 'HR';

    protected static ?string $modelLabel = 'HR Dashboard';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\TextInput::make('headcount')->label('Headcount')->numeric(),
                Forms\Components\TextInput::make('open_roles')->label('Open roles')->numeric(),
                Forms\Components\TextInput::make('out_week')->label('Out this week')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('headcount')->label('Headcount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('open_roles')->label('Open roles')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('out_week')->label('Out this week')->searchable()->sortable(),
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
