<?php

namespace App\Filament\Resources\Pengajuans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PengajuanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id_unit_kerja')
                    ->required()
                    ->numeric(),
                TextInput::make('id_pegawai_pembuat')
                    ->required()
                    ->numeric(),
                TextInput::make('id_pagu_anggaran')
                    ->required()
                    ->numeric(),
                TextInput::make('nomor_surat')
                    ->default(null),
                DatePicker::make('tanggal_pengajuan')
                    ->required(),
                Select::make('status')
                    ->options([
            'Draft' => 'Draft',
            'Menunggu Verifikasi Keuangan' => 'Menunggu verifikasi keuangan',
            'Disetujui Keuangan' => 'Disetujui keuangan',
            'Selesai' => 'Selesai',
            'Ditolak' => 'Ditolak',
        ])
                    ->default('Draft')
                    ->required(),
                TextInput::make('file_ttd_kasi')
                    ->default(null),
                Textarea::make('catatan_keuangan')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}
