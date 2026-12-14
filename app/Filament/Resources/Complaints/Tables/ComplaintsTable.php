<?php

namespace App\Filament\Resources\Complaints\Tables;

use App\Models\Complaint;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ComplaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_code')->label('Tiket')->searchable()->copyable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Complaint::CATEGORIES[$state] ?? $state),
                TextColumn::make('subject')->label('Judul')->limit(40)->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Complaint::STATUSES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'selesai' => 'success',
                        'diproses' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')->label('Masuk')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('replied_at')->label('Ditanggapi')->dateTime('d M Y')->placeholder('Belum'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(Complaint::STATUSES),
                SelectFilter::make('category')->label('Kategori')->options(Complaint::CATEGORIES),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}