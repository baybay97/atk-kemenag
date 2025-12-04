<?php

namespace App\Filament\Resources\Ppks\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PpkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('nama_ppk')
                ->label('Nama Lengkap PPK')
                ->required()
                ->maxLength(255),
            TextInput::make('nip_ppk')
                ->label('NIP PPK')
                ->required()
                ->maxLength(50),
        ]);
    }
}