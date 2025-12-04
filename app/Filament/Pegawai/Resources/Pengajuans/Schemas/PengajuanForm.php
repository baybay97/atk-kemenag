<?php

namespace App\Filament\Pegawai\Resources\Pengajuans\Schemas;

use App\Models\BarangAtk;
use App\Models\PaguAnggaran;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class PengajuanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            // BAGIAN 1: Informasi Dasar
            Section::make('Informasi Pengajuan')->schema([
                // Hidden Fields (Otomatis diisi sistem)
                Hidden::make('id_unit_kerja')->default(fn () => Auth::user()->id_unit_kerja),
                Hidden::make('id_pegawai_pembuat')->default(fn () => Auth::id()),
                Hidden::make('status')->default('Draft'),

                DatePicker::make('tanggal_pengajuan')
                    ->label('Tanggal Pengajuan')
                    ->default(now())
                    ->required()
                    ->readOnly(), // Tidak boleh diubah mundur

                // Pilih Pagu (Hanya menampilkan Pagu milik Unit Kerja si Pegawai)
                Select::make('id_pagu_anggaran')
                    ->label('Sumber Anggaran (Kegiatan)')
                    ->options(function () {
                        $unitId = Auth::user()->id_unit_kerja;
                        return PaguAnggaran::where('id_unit_kerja', $unitId)
                            ->pluck('nama_kegiatan', 'id');
                    })
                    ->searchable()
                    ->required()
                    ->columnSpanFull(),
            ]),

            // BAGIAN 2: Daftar Barang (Repeater)
            Section::make('Daftar Barang ATK')->schema([
                Repeater::make('details') // Relasi ke detail_pengajuan
                    ->relationship()
                    ->schema([
                        // Pilih Barang
                        Select::make('id_barang_atk')
                            ->label('Nama Barang')
                            ->options(BarangAtk::all()->pluck('nama_barang', 'id'))
                            ->searchable()
                            ->required()
                            ->reactive() // Agar saat dipilih, harga update otomatis
                            ->afterStateUpdated(function ($state, $set) {
                                $barang = BarangAtk::find($state);
                                if ($barang) {
                                    $set('harga_satuan_saat_pengajuan', $barang->harga_satuan);
                                    $set('satuan_display', $barang->satuan);
                                }
                            })
                            ->columnSpan(4),

                        // Jumlah
                        TextInput::make('jumlah_diminta')
                            ->label('Jumlah')
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->required()
                            ->columnSpan(2),

                        // Satuan (Hanya tampilan)
                        TextInput::make('satuan_display')
                            ->label('Satuan')
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpan(2),

                        // Harga (Readonly)
                        TextInput::make('harga_satuan_saat_pengajuan')
                            ->label('Harga @')
                            ->numeric()
                            ->readOnly()
                            ->prefix('Rp')
                            ->columnSpan(4),
                    ])
                    ->columns(12)
                    ->addActionLabel('Tambah Barang Lagi')
            ]),

            // BAGIAN 3: Upload (Nanti dipakai setelah cetak)
            Section::make('Upload Berkas')->schema([
                FileUpload::make('file_ttd_kasi')
                    ->label('Upload Scan Form (Setelah TTD Kasi)')
                    ->directory('uploads-pengajuan')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                    ->visible(fn ($record) => $record != null), // Hanya muncul saat Edit
            ]),
        ]);
    }
}