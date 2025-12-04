<?php

namespace App\Filament\Resources\Pengajuans;

use BackedEnum;
use Filament\Tables;
use Filament\Forms\Set;
use App\Models\BarangAtk;
use App\Models\Pengajuan;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;

// --- IMPORT KOMPONEN FORM ---
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;

// --- IMPORT ACTION TABEL ---
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\Placeholder;
use App\Filament\Resources\Pengajuans\Pages;

class PengajuanResource extends Resource
{
    protected static ?string $model = Pengajuan::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $navigationLabel = 'Verifikasi Pengajuan';
    protected static ?string $modelLabel = 'Pengajuan Masuk';

    protected static ?string $defaultSort = 'created_at';
    protected static ?string $defaultSortDirection = 'desc';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                // BAGIAN 1: DATA UTAMA (Hanya Baca)
                Section::make('Data Pengajuan')->schema([
                    // Placeholder hanya menampilkan teks, tidak simpan ke DB
                    Placeholder::make('pemohon_label')
                        ->label('Pemohon')
                        ->content(fn (Pengajuan $record): string => $record->pegawai->nama_lengkap ?? '-'),
                    
                    Placeholder::make('unit_label')
                        ->label('Unit Kerja')
                        ->content(fn (Pengajuan $record): string => $record->unitKerja->nama_unit ?? '-'),
                    
                    DatePicker::make('tanggal_pengajuan')
                        ->disabled(), // Tanggal aman karena kolomnya ada
                    
                    Placeholder::make('kegiatan_label')
                        ->label('Kegiatan')
                        ->content(fn (Pengajuan $record): string => $record->paguAnggaran->nama_kegiatan ?? '-')
                        ->columnSpanFull(),
                ])->columns(2),

                // BAGIAN 2: EDIT BARANG (Admin Boleh Edit)
                Section::make('Daftar Barang (Bisa Diedit)')->schema([
                    Repeater::make('details')
                        ->relationship()
                        ->schema([
                            Select::make('id_barang_atk')
                                ->label('Nama Barang')
                                ->options(BarangAtk::all()->pluck('nama_barang', 'id'))
                                ->searchable()
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, $set) {
                                    $barang = BarangAtk::find($state);
                                    if ($barang) {
                                        $set('harga_satuan_saat_pengajuan', $barang->harga_satuan);
                                    }
                                })
                                ->columnSpan(4),

                            TextInput::make('jumlah_diminta')
                                ->label('Jumlah')
                                ->numeric()
                                ->required()
                                ->columnSpan(2),

                            TextInput::make('harga_satuan_saat_pengajuan')
                                ->label('Harga @')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->columnSpan(3),
                        ])
                        ->columns(10)
                        ->addActionLabel('Tambah Barang (Admin)')
                ]),

                // BAGIAN 3: VERIFIKASI
                Section::make('Verifikasi Berkas')->schema([
                    FileUpload::make('file_ttd_kasi')
                        ->label('Scan Surat Pengajuan')
                        ->directory('uploads-pengajuan')
                        ->downloadable()
                        ->openable()
                        ->disabled(), 
                    
                    Select::make('status')
                        ->options([
                            'Draft' => 'Draft',
                            'Menunggu Verifikasi Keuangan' => 'Menunggu Verifikasi',
                            'Disetujui Keuangan' => 'Disetujui',
                            'Selesai' => 'Selesai',
                            'Ditolak' => 'Ditolak',
                        ])
                        ->required(),
                    
                    Textarea::make('catatan_keuangan')
                        ->label('Catatan Admin')
                        ->columnSpanFull(),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_pengajuan')->date('d M Y')->sortable(),
                
                // Tampilkan Nama Pemohon & Unit (bukan ID)
                TextColumn::make('pegawai.nama_lengkap')->label('Pemohon')->searchable(),
                TextColumn::make('unitKerja.nama_unit')->label('Unit Kerja')->sortable(),
                
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu Verifikasi Keuangan' => 'warning',
                        'Disetujui Keuangan' => 'success',
                        'Selesai' => 'info',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Menunggu Verifikasi Keuangan' => 'Menunggu Verifikasi',
                        'Disetujui Keuangan' => 'Disetujui',
                        'Selesai' => 'Selesai',
                    ]),
            ])
            ->actions([

                Action::make('cetak')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (Pengajuan $record) => route('cetak.pengajuan.admin', $record->id))
                    ->openUrlInNewTab(),

                // 1. Tombol Edit
                EditAction::make()->label('Periksa & Edit'),

                // 2. Tombol SETUJUI
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Pengajuan $record) {
                        $record->update(['status' => 'Disetujui Keuangan']);
                        Notification::make()->title('Pengajuan Disetujui')->success()->send();
                    })
                    ->visible(fn (Pengajuan $record) => $record->status === 'Menunggu Verifikasi Keuangan'),

                // 3. Tombol TOLAK
                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->form([
                        Textarea::make('alasan')->label('Alasan Penolakan')->required()
                    ])
                    ->action(function (Pengajuan $record, array $data) {
                        $record->update([
                            'status' => 'Ditolak',
                            'catatan_keuangan' => $data['alasan']
                        ]);
                        Notification::make()->title('Pengajuan Ditolak')->danger()->send();
                    })
                    ->visible(fn (Pengajuan $record) => $record->status === 'Menunggu Verifikasi Keuangan'),

                // 4. Tombol SELESAI (Potong Pagu)
                Action::make('complete')
                    ->label('Selesai & Potong Pagu')
                    ->icon('heroicon-o-check-badge')
                    ->color('info')
                    ->requiresConfirmation()
                    ->action(function (Pengajuan $record) {
                        $totalBiaya = 0;
                        foreach ($record->details as $detail) {
                            $totalBiaya += ($detail->jumlah_diminta * $detail->harga_satuan_saat_pengajuan);
                        }

                        $pagu = $record->paguAnggaran;
                        if ($pagu) {
                            $pagu->pagu_terpakai += $totalBiaya;
                            $pagu->save();
                        }

                        $record->update(['status' => 'Selesai']);
                        
                        Notification::make()
                            ->title('Selesai. Pagu terpotong Rp ' . number_format($totalBiaya, 0, ',', '.'))
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Pengajuan $record) => $record->status === 'Disetujui Keuangan'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPengajuans::route('/'),
            'create' => Pages\CreatePengajuan::route('/create'),
            'edit' => Pages\EditPengajuan::route('/{record}/edit'),
        ];
    }
}