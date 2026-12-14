<?php

namespace App\Filament\Resources\SchoolSettings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchoolSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student_count')->label('Jumlah siswa'),
                TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->paginated(false);
    }
}