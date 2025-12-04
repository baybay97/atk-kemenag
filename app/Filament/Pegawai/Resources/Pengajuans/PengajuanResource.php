<?php

namespace App\Filament\Pegawai\Resources\Pengajuans;

use App\Filament\Pegawai\Resources\Pengajuans\Pages\CreatePengajuan;
use App\Filament\Pegawai\Resources\Pengajuans\Pages\EditPengajuan;
use App\Filament\Pegawai\Resources\Pengajuans\Pages\ListPengajuans;
use App\Filament\Pegawai\Resources\Pengajuans\Schemas\PengajuanForm;
use App\Filament\Pegawai\Resources\Pengajuans\Tables\PengajuansTable;
// --- PERHATIKAN BARIS INI ---
use App\Models\Pengajuan; 
// ----------------------------
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PengajuanResource extends Resource
{
    protected static ?string $model = Pengajuan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $recordTitleAttribute = 'nomor_surat';

    protected static ?string $navigationLabel = 'Pengajuan Saya';
    protected static ?string $pluralModelLabel = 'Pengajuan';

    public static function form(Schema $schema): Schema
    {
        return PengajuanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PengajuansTable::table($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('id_pegawai_pembuat', Auth::id());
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
            'index' => ListPengajuans::route('/'),
            'create' => CreatePengajuan::route('/create'),
            'edit' => EditPengajuan::route('/{record}/edit'),
        ];
    }
}