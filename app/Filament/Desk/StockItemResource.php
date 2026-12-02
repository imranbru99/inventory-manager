<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StockItemResource\Pages;
use App\Models\StockItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StockItemResource extends Resource
{
    protected static ?string $model = StockItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Stock';

    protected static ?string $modelLabel = 'Inventory Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('item')->label('Item')->required()->maxLength(180),
                Forms\Components\TextInput::make('on_hand')->label('On hand')->numeric(),
                Forms\Components\TextInput::make('reorder_at')->label('Reorder at')->numeric(),
                Forms\Components\TextInput::make('bin')->label('Bin')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_hand')->label('On hand')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reorder_at')->label('Reorder at')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bin')->label('Bin')->searchable()->sortable(),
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
