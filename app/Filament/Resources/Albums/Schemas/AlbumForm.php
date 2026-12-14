<?php

namespace App\Filament\Resources\Albums\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul album')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) =>
                    $set('slug', Str::slug($state ?? ''))),

            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            DatePicker::make('event_date')
                ->label('Tanggal kegiatan')
                ->default(now()),

            RichEditor::make('description')
                ->label('Keterangan')
                ->columnSpanFull(),

            FileUpload::make('photos')
                ->label('Foto (foto pertama jadi sampul)')
                ->image()
                ->multiple()
                ->reorderable()
                ->disk('public')
                ->directory('albums')
                ->maxFiles(40)
                ->maxSize(2048)
                ->columnSpanFull(),

            Toggle::make('is_published')
                ->label('Tampilkan di web')
                ->default(true),
        ]);
    }
}