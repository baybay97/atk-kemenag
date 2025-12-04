<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengajuan extends Model
{
    use HasFactory;

    protected $table = 'detail_pengajuan';

    // PENTING: Izinkan semua kolom diisi
    protected $guarded = []; 

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'id_pengajuan');
    }

    public function barangAtk()
    {
        return $this->belongsTo(BarangAtk::class, 'id_barang_atk');
    }
}