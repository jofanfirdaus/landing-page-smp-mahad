<?php

namespace App\Filament\Resources\PpdbBrochures\Pages;

use App\Filament\Resources\PpdbBrochures\PpdbBrochureResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPpdbBrochure extends EditRecord
{
    protected static string $resource = PpdbBrochureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
