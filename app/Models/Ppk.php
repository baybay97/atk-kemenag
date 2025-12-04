<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ppk extends Model
{
    use HasFactory;
    protected $table = 'ppk';

    // TAMBAHKAN INI
    protected $fillable = [
        'nama_ppk',
        'nip_ppk',
    ];
}