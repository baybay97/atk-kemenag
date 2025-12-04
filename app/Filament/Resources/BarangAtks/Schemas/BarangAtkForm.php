<?php

namespace App\Filament\Resources\BarangAtks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BarangAtkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('nama_barang')
                ->label('Nama Barang')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(), // Bikin field ini jadi lebar penuh
            TextInput::make('satuan')
                ->label('Satuan (Contoh: Rim, Box, Pcs)')
                ->required()
                ->maxLength(50),
            TextInput::make('harga_satuan')
                ->label('Harga Satuan (Hanya Angka)')
                ->required()
                ->numeric() // Hanya boleh angka
                ->prefix('Rp'), // Memberi awalan Rp
        ]);
    }
}