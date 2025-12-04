<?php

namespace App\Filament\Resources\PaguAnggarans\Schemas;

// 1. IMPORT SEMUA KOMPONEN FORM
use App\Models\Ppk;
use App\Models\UnitKerja;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;

class PaguAnggaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            // Kita pakai Grid agar rapi
            Grid::make(2)->schema([
                // Input Dropdown untuk Unit Kerja
                Select::make('id_unit_kerja')
                    ->label('Unit Kerja')
                    ->options(UnitKerja::all()->pluck('nama_unit', 'id')) // Ambil data dari tabel unit_kerja
                    ->searchable()
                    ->required(),

                // Input Dropdown untuk PPK
                Select::make('id_ppk')
                    ->label('Pejabat Pembuat Komitmen (PPK)')
                    ->options(Ppk::all()->pluck('nama_ppk', 'id')) // Ambil data dari tabel ppk
                    ->searchable()
                    ->required(),
            ]),

            TextInput::make('nama_kegiatan')
                ->label('Nama Kegiatan (Sesuai Form)')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(), // Lebar penuh

            // --- Field RKAKL ---
            Grid::make(4)->schema([ // Grid 4 kolom
                TextInput::make('kode_kegiatan')
                    ->label('Kode Kegiatan')
                    ->maxLength(255),
                
                TextInput::make('kode_output_kegiatan')
                    ->label('Kode Output Kegiatan')
                    ->maxLength(255),

                TextInput::make('kode_komponen_utama')
                    ->label('Kode Komponen Utama')
                    ->maxLength(255),

                TextInput::make('kode_akun')
                    ->label('Kode Akun (Contoh: 521811)')
                    ->maxLength(255),
            ]),

            // --- Field Pagu ---
            Grid::make(2)->schema([
                TextInput::make('tahun_anggaran')
                    ->label('Tahun Anggaran (Contoh: 2025)')
                    ->numeric()
                    ->required(),

                TextInput::make('total_pagu')
                    ->label('Total Pagu (Hanya Angka)')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
            ]),
        ]);
    }
}