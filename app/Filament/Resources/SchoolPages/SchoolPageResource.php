<?php

namespace App\Filament\Resources\SchoolPages;

use App\Filament\Resources\SchoolPages\Pages\CreateSchoolPage;
use App\Filament\Resources\SchoolPages\Pages\EditSchoolPage;
use App\Filament\Resources\SchoolPages\Pages\ListSchoolPages;
use App\Filament\Resources\SchoolPages\Schemas\SchoolPageForm;
use App\Filament\Resources\SchoolPages\Tables\SchoolPagesTable;
use App\Models\SchoolPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SchoolPageResource extends Resource
{
    protected static ?string $model = SchoolPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return SchoolPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolPagesTable::configure($table);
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
            'index' => ListSchoolPages::route('/'),
            'create' => CreateSchoolPage::route('/create'),
            'edit' => EditSchoolPage::route('/{record}/edit'),
        ];
    }
}
