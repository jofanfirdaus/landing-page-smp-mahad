<?php

namespace App\Filament\Resources\SchoolPages\Pages;

use App\Filament\Resources\SchoolPages\SchoolPageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSchoolPages extends ListRecords
{
    protected static string $resource = SchoolPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
