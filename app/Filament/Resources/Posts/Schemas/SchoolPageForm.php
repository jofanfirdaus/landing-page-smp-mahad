<?php

namespace App\Filament\Resources\SchoolPages\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SchoolPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul halaman')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) =>
                    $set('slug', Str::slug($state ?? ''))),

            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            TextInput::make('sort_order')
                ->label('Urutan di menu')
                ->numeric()
                ->default(0),

            Toggle::make('is_published')
                ->label('Tampilkan di web')
                ->default(true),

            RichEditor::make('content')
                ->label('Isi halaman')
                ->columnSpanFull(),
        ]);
    }
}