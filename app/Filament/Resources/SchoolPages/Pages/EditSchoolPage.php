<?php

namespace App\Filament\Resources\SchoolPages\Pages;

use App\Filament\Resources\SchoolPages\SchoolPageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSchoolPage extends EditRecord
{
    protected static string $resource = SchoolPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
