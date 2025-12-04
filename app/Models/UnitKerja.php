<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    // Menentukan nama tabel secara manual (best practice)
    protected $table = 'unit_kerja';

    // Izinkan kolom-kolom ini untuk diisi secara massal
    protected $fillable = [
        'nama_unit',
        'nama_kasi',
        'nip_kasi',
    ];
}