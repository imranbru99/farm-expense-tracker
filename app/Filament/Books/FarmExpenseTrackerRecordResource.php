<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmExpenseTrackerRecordResource\Pages;
use App\Models\FarmExpenseTrackerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmExpenseTrackerRecordResource extends Resource
{
    protected static ?string $model = FarmExpenseTrackerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Farm Expense Tracker';

    protected static ?string $modelLabel = 'Farm Expense Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('field_code')->label('Field')->required()->maxLength(180),
                Forms\Components\TextInput::make('crop_name')->label('Crop or herd')->required()->maxLength(180),
                Forms\Components\Toggle::make('irrigated')->label('Irrigated'),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field_code')->label('Field')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('crop_name')->label('Crop or herd')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('irrigated')->label('Irrigated')->boolean(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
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
