<?php

namespace App\Filament\Resources\Slides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('media')
                ->label('Gambar atau video')
                ->helperText('Gambar: JPG/PNG/WebP, ideal 1920×800 px. Video: MP4/WebM, sebaiknya di bawah 20 MB dan tanpa suara.')
                ->disk('public')
                ->directory('slides')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm'])
                ->maxSize(51200)
                ->required()
                ->columnSpanFull(),

            TextInput::make('title')
                ->label('Judul (opsional)')
                ->maxLength(120),

            Textarea::make('subtitle')
                ->label('Keterangan (opsional)')
                ->rows(2)
                ->maxLength(250),

            TextInput::make('button_label')
                ->label('Tulisan tombol (opsional)')
                ->placeholder('Selengkapnya')
                ->maxLength(40),

            TextInput::make('button_url')
                ->label('Tujuan tombol (opsional)')
                ->placeholder('/ppdb atau https://...')
                ->maxLength(255),

            TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('Tampilkan')
                ->default(true),
        ]);
    }
}