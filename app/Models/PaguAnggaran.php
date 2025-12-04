<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaguAnggaran extends Model
{
    use HasFactory;

    // 1. Beri tahu nama tabelnya (bukan 'pagu_anggarans')
    protected $table = 'pagu_anggaran';

    // 2. Izinkan semua kolom diisi (cara cepat)
    protected $guarded = [];

    /**
     * Relasi ke Unit Kerja
     * 'id_unit_kerja' adalah foreign key di tabel ini
     */
    public function unitKerja()
    {
        // Model ini 'milik' (belongsTo) UnitKerja
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja');
    }

    /**
     * Relasi ke PPK
     * 'id_ppk' adalah foreign key di tabel ini
     */
    public function ppk()
    {
        // Model ini 'milik' (belongsTo) Ppk
        return $this->belongsTo(Ppk::class, 'id_ppk');
    }
}