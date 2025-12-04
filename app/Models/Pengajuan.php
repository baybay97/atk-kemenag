<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'pengajuan';
    
    // Izinkan semua kolom diisi
    protected $guarded = []; 

    /**
     * Pegawai yang mengajukan
     */
    public function pegawai()
    {
        return $this->belongsTo(User::class, 'id_pegawai_pembuat');
    }

    /**
     * Pagu anggaran yang dipilih
     */
    public function paguAnggaran()
    {
        return $this->belongsTo(PaguAnggaran::class, 'id_pagu_anggaran');
    }

    /**
     * Unit kerja pengaju
     * (di dalam unit kerja inilah terdapat: nama_kasi & nip_kasi)
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja');
    }

    /**
     * Detail barang ATK
     */
    public function details()
    {
        return $this->hasMany(DetailPengajuan::class, 'id_pengajuan');
    }
}
