<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// INI KODE LENGKAP YANG BENAR
// Kita implementasikan FilamentUser DAN HasName
class User extends Authenticatable implements 
    FilamentUser, 
    \Filament\Models\Contracts\HasName 
{
    use Notifiable;

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'nama_lengkap', 
        'email', 
        'password', 
        'role', 
        'id_unit_kerja',
    ];

    /**
     * Kolom yang disembunyikan.
     */
    protected $hidden = [
        'password', 
        'remember_token',
    ];

    /**
     * Tipe data kolom.
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Relasi ke Unit Kerja (biar tahu unitnya).
     */
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'id_unit_kerja');
    }

    /**
     * Fungsi Filament: Siapa yang boleh login ke admin panel.
     */
    /**
     * Tentukan siapa yang bisa mengakses Panel mana.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Jika ID panel adalah 'admin' (panel Keuangan)
        if ($panel->getId() === 'admin') {
            return $this->role === 'keuangan';
        }

        // Jika ID panel adalah 'pegawai' (panel Pegawai)
        if ($panel->getId() === 'pegawai') {
            return $this->role === 'pegawai';
        }

        // Jika ada panel lain, tolak
        return false;
    }

    /**
     * Fungsi Filament: Kolom mana yang dipakai untuk nama user.
     * (Ini adalah perbaikan error kita)
     */
    public function getFilamentName(): string
    {
        return $this->nama_lengkap;
    }
}