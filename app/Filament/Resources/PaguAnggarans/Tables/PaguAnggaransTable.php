<?php

namespace App\Filament\Resources\PaguAnggarans\Tables;

// IMPORT SEMUA KELAS TABEL
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class PaguAnggaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->searchable()
                    ->wrap(), // Agar teks panjang bisa turun

                // Kita tampilkan nama unit kerja & ppk
                // 'unitKerja.nama_unit' memanggil relasi 'unitKerja'
                TextColumn::make('unitKerja.nama_unit')
                    ->label('Unit Kerja')
                    ->searchable()
                    ->sortable(),
                
                // 'ppk.nama_ppk' memanggil relasi 'ppk'
                TextColumn::make('ppk.nama_ppk')
                    ->label('PPK')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kode_akun')
                    ->label('Kode Akun')
                    ->searchable(),
                
                TextColumn::make('total_pagu')
                    ->label('Total Pagu')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('pagu_terpakai')
                    ->label('Pagu Terpakai')
                    ->money('IDR')
                    ->sortable()
                    ->color('danger'), // Beri warna merah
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