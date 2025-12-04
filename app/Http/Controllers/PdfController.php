<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CETAK UNTUK PEGAWAI (TTD: Pegawai + Kasi)
    |--------------------------------------------------------------------------
    */
    public function cetakPengajuan($id)
    {
        $pengajuan = Pengajuan::with([
            'details.barangAtk',
            'unitKerja',
            'paguAnggaran',
            'pegawai',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.form-pengajuan', [
            'pengajuan' => $pengajuan,
            'mode' => 'pegawai'
        ]);
        

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Form-Pengajuan-' . $id . '.pdf');
    }



    /*
    |--------------------------------------------------------------------------
    | CETAK UNTUK ADMIN (Keuangan) — TTD: PPK SAJA
    |--------------------------------------------------------------------------
    */
    public function cetakPengajuanAdmin($id)
    {
        // Hanya role keuangan yang boleh mengakses
        if (auth()->user()->role !== 'keuangan') {
            abort(403, 'Anda tidak memiliki akses');
        }

        $pengajuan = Pengajuan::with([
            'details.barangAtk',
            'unitKerja',
            'paguAnggaran.ppk',
            'pegawai'
        ])->findOrFail($id);

        $pdf = Pdf::loadView('pdf.form-pengajuan', [
            'pengajuan' => $pengajuan,
            'mode' => 'admin'
        ]);
        

        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Form-PPK-' . $id . '.pdf');
    }
}
