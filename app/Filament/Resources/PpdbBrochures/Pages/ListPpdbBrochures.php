<?php

namespace App\Filament\Resources\PpdbBrochures\Pages;

use App\Filament\Resources\PpdbBrochures\PpdbBrochureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpdbBrochures extends ListRecords
{
    protected static string $resource = PpdbBrochureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
