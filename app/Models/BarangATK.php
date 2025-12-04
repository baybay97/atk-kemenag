<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangAtk extends Model
{
    use HasFactory;

    // 1. Beri tahu nama tabelnya (bukan 'barang_atks')
    protected $table = 'barang_atk';

    // 2. Izinkan kolom-kolom ini untuk diisi
    protected $fillable = [
        'nama_barang',
        'satuan',
        'harga_satuan',
    ];
}