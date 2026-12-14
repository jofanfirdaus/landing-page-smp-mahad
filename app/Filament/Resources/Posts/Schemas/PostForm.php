<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul')
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) =>
                    $set('slug', Str::slug($state ?? ''))),

            TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            FileUpload::make('cover')
                ->label('Gambar sampul')
                ->image()
                ->disk('public')
                ->directory('posts')
                ->maxSize(2048),

            Textarea::make('excerpt')
                ->label('Ringkasan')
                ->rows(3)
                ->maxLength(300),

            RichEditor::make('content')
                ->label('Isi berita')
                ->required()
                ->columnSpanFull(),

            Select::make('status')
                ->options(['draft' => 'Draft', 'published' => 'Terbit'])
                ->default('draft')
                ->required(),

            DateTimePicker::make('published_at')
                ->label('Tanggal terbit')
                ->default(now()),
        ]);
    }
}