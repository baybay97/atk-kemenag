<?php

namespace App\Filament\Pegawai\Resources\Pengajuans\Tables;

use App\Models\Pengajuan;
use Filament\Tables\Table;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

// --- PERUBAHAN PENTING: KITA PAKAI ALAMAT YANG ANDA TEMUKAN ---
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Actions\Action;       // <-- Alamat baru
use Filament\Actions\ActionGroup;  // <-- Alamat baru
// --------------------------------------------------------------

use Filament\Actions\DeleteAction; // <-- Kita coba pakai ini juga
use Filament\Actions\EditAction;   // <-- Kita coba pakai ini juga

class PengajuansTable
{
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tanggal_pengajuan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                
                TextColumn::make('paguAnggaran.nama_kegiatan')
                    ->label('Kegiatan')
                    ->limit(40)
                    ->tooltip(fn (Pengajuan $record): string => $record->paguAnggaran->nama_kegiatan ?? '-'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Draft' => 'gray',
                        'Menunggu Verifikasi Keuangan' => 'warning',
                        'Disetujui Keuangan' => 'success',
                        'Selesai' => 'info',
                        'Ditolak' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([])
            ->actions([
                // --- 1. GROUP TOMBOL CETAK ---
                ActionGroup::make([
                        Action::make('pdf')
                            ->label('Unduh PDF')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->url(fn (Pengajuan $record) => route('cetak.pengajuan', $record))
                            ->openUrlInNewTab(),
                    ])
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->visible(fn (Pengajuan $record) => $record->status === 'Draft'),

                // --- 2. TOMBOL EDIT ---
                // Kita buat manual pakai Action biasa agar lebih aman
                Action::make('edit_manual')
                    ->label('Edit / Upload')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->url(fn (Pengajuan $record) => route('filament.pegawai.resources.pengajuans.edit', $record))
                    ->visible(fn (Pengajuan $record) => $record->status === 'Draft'),

                // --- 3. TOMBOL KIRIM ---
                Action::make('submit')
                    ->label('Kirim')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Kirim Pengajuan?')
                    ->modalDescription('Pastikan Form sudah ditandatangani Kasi dan di-upload.')
                    ->modalSubmitActionLabel('Ya, Kirim')
                    ->action(function (Pengajuan $record) {
                        $record->update(['status' => 'Menunggu Verifikasi Keuangan']);
                        
                        Notification::make()
                            ->title('Berhasil dikirim ke Keuangan')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (Pengajuan $record) => $record->status === 'Draft' && $record->file_ttd_kasi != null),

                // --- 4. TOMBOL HAPUS ---
                // Kita buat manual juga
                Action::make('delete_manual')
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn (Pengajuan $record) => $record->delete())
                    ->visible(fn (Pengajuan $record) => $record->status === 'Draft'),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}