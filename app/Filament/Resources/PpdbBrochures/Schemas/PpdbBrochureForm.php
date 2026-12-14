<?php

namespace App\Filament\Resources\PpdbBrochures\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PpdbBrochureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul brosur')
                ->placeholder('Brosur PPDB 2027/2028')
                ->required()
                ->maxLength(150),

            Textarea::make('description')
                ->label('Keterangan singkat (opsional)')
                ->rows(2)
                ->maxLength(300),

            FileUpload::make('file')
                ->label('File brosur (gambar atau PDF)')
                ->disk('public')
                ->directory('brosur')
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(10240)
                ->required()
                ->downloadable()
                ->openable()
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Urutan tampil')
                ->numeric()
                ->default(0),

            Toggle::make('is_published')
                ->label('Tampilkan di web')
                ->default(true),
        ]);
    }
}