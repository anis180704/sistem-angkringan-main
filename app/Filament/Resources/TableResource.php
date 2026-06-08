<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TableResource\Pages;
use App\Models\Table;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table as FilamentTable;

class TableResource extends Resource
{
    protected static ?string $model = Table::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-queue-list';
    protected static ?string $navigationLabel = 'Meja';
    protected static ?string $label = 'Meja';
    protected static ?string $pluralLabel = 'Meja';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->schema([]);
    }

    public static function table(FilamentTable $table): FilamentTable
    {
        return $table
            ->columns([])
            ->filters([])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTables::route('/'),
            'create' => Pages\CreateTable::route('/create'),
            'edit' => Pages\EditTable::route('/{record}/edit'),
        ];
    }
}
