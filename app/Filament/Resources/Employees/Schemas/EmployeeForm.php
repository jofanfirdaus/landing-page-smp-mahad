<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Nama')
                ->required()
                ->maxLength(255),

            TextInput::make('position')
                ->label('Jabatan / Mata pelajaran')
                ->required()
                ->maxLength(255),

            Select::make('category')
                ->label('Kategori')
                ->options(['guru' => 'Guru', 'karyawan' => 'Karyawan'])
                ->default('guru')
                ->required(),

            FileUpload::make('photo')
                ->label('Foto')
                ->image()
                ->disk('public')
                ->directory('employees')
                ->maxSize(2048),

            TextInput::make('sort_order')
                ->label('Urutan tampil')
                ->numeric()
                ->default(0),

            Toggle::make('is_active')
                ->label('Tampilkan di web')
                ->default(true),
        ]);
    }
}