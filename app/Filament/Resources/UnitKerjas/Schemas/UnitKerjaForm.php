<?php

namespace App\Filament\Resources\UnitKerjas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UnitKerjaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('nama_unit')
                ->label('Nama Unit / Seksi')
                ->required()
                ->maxLength(255),

            TextInput::make('nama_kasi')
                ->label('Nama Pimpinan (Kasi / Kasubag)')
                ->required()
                ->maxLength(255),
                
            TextInput::make('nip_kasi')
                ->label('NIP Pimpinan')
                ->required()
                ->maxLength(50),
        ]);
    }
}