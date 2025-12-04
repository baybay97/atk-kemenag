<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\UnitKerja;
use Illuminate\Support\Facades\Hash; // Import Hash

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('nama_lengkap')
                ->required()
                ->maxLength(255),
            
            TextInput::make('email') // Dulu kita salah pakai 'username', 'email' sudah benar
                ->label('Email (untuk login)')
                ->email()
                ->required()
                ->maxLength(255),

            // Dropdown untuk Unit Kerja
            Select::make('id_unit_kerja')
                ->label('Unit Kerja')
                ->options(UnitKerja::all()->pluck('nama_unit', 'id'))
                ->searchable()
                ->required(),

            // Dropdown untuk Role
            Select::make('role')
                ->label('Role Akun')
                ->options([
                    'pegawai' => 'Pegawai',
                    'keuangan' => 'Keuangan (Admin)',
                ])
                ->required(),
            
            // Input Password
            TextInput::make('password')
                ->label('Password')
                ->password() // Tipe password (sensor)
                ->required()
                ->maxLength(255)
                ->dehydrateStateUsing(fn (string $state): string => Hash::make($state)) // Enkripsi otomatis
                ->dehydrated(fn (?string $state): bool => filled($state)) // Hanya isi jika diisi
                ->required(fn (string $operation): bool => $operation === 'create'), // Wajib diisi saat Buat Baru
        ]);
    }
}