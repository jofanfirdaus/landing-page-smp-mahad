<?php

namespace App\Filament\Resources\PpdbBrochures;

use App\Filament\Resources\PpdbBrochures\Pages\CreatePpdbBrochure;
use App\Filament\Resources\PpdbBrochures\Pages\EditPpdbBrochure;
use App\Filament\Resources\PpdbBrochures\Pages\ListPpdbBrochures;
use App\Filament\Resources\PpdbBrochures\Schemas\PpdbBrochureForm;
use App\Filament\Resources\PpdbBrochures\Tables\PpdbBrochuresTable;
use App\Models\PpdbBrochure;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PpdbBrochureResource extends Resource
{
    protected static ?string $model = PpdbBrochure::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PpdbBrochureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PpdbBrochuresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPpdbBrochures::route('/'),
            'create' => CreatePpdbBrochure::route('/create'),
            'edit' => EditPpdbBrochure::route('/{record}/edit'),
        ];
    }
}
