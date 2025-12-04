<?php

namespace App\Filament\Resources\Ppks;

use App\Filament\Resources\Ppks\Pages\CreatePpk;
use App\Filament\Resources\Ppks\Pages\EditPpk;
use App\Filament\Resources\Ppks\Pages\ListPpks;
use App\Filament\Resources\Ppks\Schemas\PpkForm;
use App\Filament\Resources\Ppks\Tables\PpksTable;
use App\Models\Ppk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PpkResource extends Resource
{
    protected static ?string $model = Ppk::class;

    // GANTI IKON
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    // PERBAIKI INI DARI 'Nama_ppk' (jika typo)
    protected static ?string $recordTitleAttribute = 'nama_ppk';

    // TAMBAHKAN 3 BARIS INI
    protected static ?string $navigationLabel = 'Manajemen PPK';
    protected static ?string $pluralModelLabel = 'Manajemen PPK';
    protected static ?string $modelLabel = 'PPK';

    public static function form(Schema $schema): Schema
    {
        return PpkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PpksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPpks::route('/'),
            'create' => CreatePpk::route('/create'),
            'edit' => EditPpk::route('/{record}/edit'),
        ];
    }
}