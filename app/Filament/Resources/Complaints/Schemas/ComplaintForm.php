<?php

namespace App\Filament\Resources\Complaints\Schemas;

use App\Models\Complaint;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ComplaintForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama pelapor')->placeholder('Anonim')->disabledOn('edit'),
            TextInput::make('contact')->label('Kontak')->disabledOn('edit'),

            Select::make('category')
                ->label('Kategori')
                ->options(Complaint::CATEGORIES)
                ->required()
                ->disabledOn('edit'),

            TextInput::make('subject')->label('Judul')->required()->disabledOn('edit'),

            Textarea::make('message')
                ->label('Isi pengaduan')
                ->required()
                ->rows(6)
                ->disabledOn('edit')
                ->columnSpanFull(),

            Select::make('status')
                ->label('Status')
                ->options(Complaint::STATUSES)
                ->default('baru')
                ->required(),

            Textarea::make('reply')
                ->label('Tanggapan untuk pelapor')
                ->helperText('Tampil di halaman cek tiket yang dilihat pelapor.')
                ->rows(5)
                ->columnSpanFull(),
        ]);
    }
}