<?php

namespace App\Filament\Resources\UnitKerjas\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class UnitKerjasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_unit')
                    ->label('Nama Unit / Seksi')
                    ->searchable(), // Membuat kolom ini bisa dicari
            
                TextColumn::make('nama_kasi')
                    ->label('Nama Pimpinan (Kasi / Kasubag)')
                    ->searchable(),
                    
                TextColumn::make('nip_kasi')
                    ->label('NIP Pimpinan'),
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}