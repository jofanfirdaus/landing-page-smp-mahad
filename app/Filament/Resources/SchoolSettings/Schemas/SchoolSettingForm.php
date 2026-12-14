<?php

namespace App\Filament\Resources\SchoolSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SchoolSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('student_count')
                ->label('Jumlah siswa')
                ->helperText('Jumlah guru dan karyawan dihitung otomatis dari menu Employees.')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->required(),

            TextInput::make('principal_name')
                ->label('Nama kepala sekolah')
                ->helperText('Tulis lengkap beserta gelar.')
                ->maxLength(150),

            FileUpload::make('principal_photo')
                ->label('Foto kepala sekolah')
                ->helperText('Foto berdiri/setengah badan (portrait). Maksimal 2 MB.')
                ->image()
                ->imageEditor()
                ->disk('public')
                ->directory('settings')
                ->maxSize(2048),

            RichEditor::make('principal_greeting')
                ->label('Teks sambutan')
                ->columnSpanFull(),

            Textarea::make('address')
                ->label('Alamat')
                ->rows(2)
                ->columnSpanFull(),

            TextInput::make('phone')
                ->label('Telepon')
                ->tel()
                ->placeholder('(024) 3541642'),

            TextInput::make('whatsapp')
                ->label('WhatsApp')
                ->tel()
                ->placeholder('0812xxxxxxxx')
                ->helperText('Boleh diawali 0, otomatis diubah ke format internasional.'),

            TextInput::make('email')
                ->label('Email')
                ->email()
                ->placeholder('nama@sekolah.sch.id'),

            Textarea::make('maps_embed_url')
                ->label('Peta Google Maps')
                ->helperText('Di Google Maps: cari lokasi sekolah → Bagikan → Sematkan peta → Salin HTML, lalu tempel seluruhnya di sini.')
                ->rows(3)
                ->columnSpanFull(),

            TextInput::make('instagram_url')
                ->label('Link Instagram')
                ->url()
                ->placeholder('https://instagram.com/akun'),

            TextInput::make('youtube_url')
                ->label('Link YouTube')
                ->url()
                ->placeholder('https://youtube.com/@akun'),

            TextInput::make('facebook_url')
                ->label('Link Facebook')
                ->url()
                ->placeholder('https://facebook.com/akun'),
        ]);
    }
}