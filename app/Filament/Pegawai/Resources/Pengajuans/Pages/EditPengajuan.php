<?php

namespace App\Filament\Pegawai\Resources\Pengajuans\Pages;

use App\Filament\Pegawai\Resources\Pengajuans\PengajuanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditPengajuan extends EditRecord
{
    protected static string $resource = PengajuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // --- TOMBOL KIRIM (Tambahan Baru) ---
            Actions\Action::make('submit')
                ->label('Kirim ke Keuangan')
                ->icon('heroicon-o-paper-airplane')
                ->color('info') // Biru
                ->requiresConfirmation()
                ->modalHeading('Kirim Pengajuan?')
                ->modalDescription('Pastikan Anda sudah menyimpan file upload sebelum mengirim.')
                ->modalSubmitActionLabel('Ya, Kirim')
                ->action(function () {
                    // Update status
                    $this->record->update(['status' => 'Menunggu Verifikasi Keuangan']);
                    
                    Notification::make()
                        ->title('Berhasil dikirim ke Keuangan')
                        ->success()
                        ->send();

                    // Kembali ke halaman list
                    $this->redirect($this->getResource()::getUrl('index'));
                })
                // Syarat muncul: Status Draft DAN File TTD sudah ada di database
                ->visible(fn () => $this->record->status === 'Draft' && $this->record->file_ttd_kasi != null),

            // Tombol Hapus Bawaan
            Actions\DeleteAction::make(),
        ];
    }
    
    // Opsional: Redirect ke halaman list setelah save
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}