<?php

namespace App\Filament\Resources\PaguAnggarans;

use App\Filament\Resources\PaguAnggarans\Pages\CreatePaguAnggaran;
use App\Filament\Resources\PaguAnggarans\Pages\EditPaguAnggaran;
use App\Filament\Resources\PaguAnggarans\Pages\ListPaguAnggarans;
use App\Filament\Resources\PaguAnggarans\Schemas\PaguAnggaranForm;
use App\Filament\Resources\PaguAnggarans\Tables\PaguAnggaransTable;
use App\Models\PaguAnggaran;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaguAnggaranResource extends Resource
{
    protected static ?string $model = PaguAnggaran::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    protected static ?string $recordTitleAttribute = 'nama_kegiatan';

    // Mengatur nama menu
    protected static ?string $navigationLabel = 'Manajemen Pagu Anggaran';
    protected static ?string $pluralModelLabel = 'Manajemen Pagu Anggaran';
    protected static ?string $modelLabel = 'Pagu Anggaran';

    public static function form(Schema $schema): Schema
    {
        return PaguAnggaranForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaguAnggaransTable::configure($table);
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
            'index' => ListPaguAnggarans::route('/'),
            'create' => CreatePaguAnggaran::route('/create'),
            'edit' => EditPaguAnggaran::route('/{record}/edit'),
        ];
    }
}