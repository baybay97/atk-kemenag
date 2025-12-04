<?php

namespace App\Filament\Resources\BarangAtks;

use App\Filament\Resources\BarangAtks\Pages\CreateBarangAtk;
use App\Filament\Resources\BarangAtks\Pages\EditBarangAtk;
use App\Filament\Resources\BarangAtks\Pages\ListBarangAtks;
use App\Filament\Resources\BarangAtks\Schemas\BarangAtkForm;
use App\Filament\Resources\BarangAtks\Tables\BarangAtksTable;
use App\Models\BarangAtk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BarangAtkResource extends Resource
{
    protected static ?string $model = BarangAtk::class;

    // Ganti ikon
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    // Perbaiki ini (dari 'Nama_barang' menjadi 'nama_barang')
    protected static ?string $recordTitleAttribute = 'nama_barang';

    // Tambahkan 3 baris ini untuk nama menu
    protected static ?string $navigationLabel = 'Manajemen Barang ATK';
    protected static ?string $pluralModelLabel = 'Manajemen Barang ATK';
    protected static ?string $modelLabel = 'Barang ATK';

    public static function form(Schema $schema): Schema
    {
        return BarangAtkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BarangAtksTable::configure($table);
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
            'index' => ListBarangAtks::route('/'),
            'create' => CreateBarangAtk::route('/create'),
            'edit' => EditBarangAtk::route('/{record}/edit'),
        ];
    }
}